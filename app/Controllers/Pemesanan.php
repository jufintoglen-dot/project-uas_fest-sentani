<?php

namespace App\Controllers;

use App\Models\DetailPemesananModel;
use App\Models\JenisTiketModel;
use App\Models\PemesananModel;
use App\Models\TiketTerbitModel;

/**
 * Loket penjualan tiket: pemesanan, penerbitan tiket, dan cetak e-tiket.
 */
class Pemesanan extends BaseController
{
    private const MAKS_TIKET_PER_PESANAN = 20;

    public function index()
    {
        return view('pemesanan/index', ['daftar' => (new PemesananModel())->riwayat()]);
    }

    public function create()
    {
        return view('pemesanan/form', ['pilihan' => (new JenisTiketModel())->bisaDijual(), 'maks' => self::MAKS_TIKET_PER_PESANAN]);
    }

    public function store()
    {
        $rules = [
            'nama_pengunjung' => ['label' => 'Nama pengunjung', 'rules' => 'required|min_length[3]|max_length[100]'],
            'no_hp'           => ['label' => 'Nomor HP', 'rules' => ['required', 'regex_match[/^[0-9+][0-9 \-]{7,18}$/]']],
            'asal_daerah'     => ['label' => 'Asal daerah', 'rules' => 'permit_empty|max_length[80]'],
            'metode'          => ['label' => 'Metode bayar', 'rules' => 'required|in_list[tunai,qris,transfer]'],
            'jumlah_bayar'    => ['label' => 'Uang diterima', 'rules' => 'permit_empty|is_natural|less_than_equal_to[1000000000]'],
            'jenis_tiket_id'  => ['label' => 'Jenis tiket', 'rules' => 'required'],
            'jenis_tiket_id.*' => ['label' => 'Jenis tiket', 'rules' => 'required|is_natural_no_zero'],
            'jumlah.*'        => ['label' => 'Jumlah tiket', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[' . self::MAKS_TIKET_PER_PESANAN . ']'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Gabungkan baris jenis tiket yang sama
        $ids  = (array) $this->request->getPost('jenis_tiket_id');
        $jml  = (array) $this->request->getPost('jumlah');
        $isi  = [];
        foreach ($ids as $i => $id) {
            $id        = (int) $id;
            $isi[$id]  = ($isi[$id] ?? 0) + (int) ($jml[$i] ?? 0);
        }
        if (array_sum($isi) > self::MAKS_TIKET_PER_PESANAN) {
            return redirect()->back()->withInput()->with('error', 'Satu pemesanan maksimal ' . self::MAKS_TIKET_PER_PESANAN . ' tiket.');
        }

        // Periksa setiap jenis tiket dan hitung total di server dari harga pada basis data
        $jenis  = new JenisTiketModel();
        $baris  = [];
        $total  = 0.0;
        $galat  = [];
        foreach ($isi as $id => $n) {
            $jt = $jenis->select('jenis_tiket.*, acara.kode_acara, acara.nama_acara, acara.status AS status_acara, acara.tanggal')
                ->join('acara', 'acara.id = jenis_tiket.acara_id')
                ->where('jenis_tiket.id', $id)->first();
            if (! $jt) {
                $galat[] = 'Jenis tiket tidak ditemukan.';
                continue;
            }
            $nama = "{$jt['kode_acara']} {$jt['nama_tiket']}";
            if ($jt['status_acara'] !== 'dibuka') {
                $galat[] = "Tiket {$nama} tidak dapat dijual karena acara belum dibuka atau sudah selesai.";
                continue;
            }
            if ($jt['tanggal'] < date('Y-m-d')) {
                $galat[] = "Tiket {$nama} tidak dapat dijual karena acara sudah lewat.";
                continue;
            }
            $sisa = (int) $jt['kuota'] - (int) $jt['terjual'];
            if ($n > $sisa) {
                $galat[] = "Kuota tiket {$nama} tidak mencukupi (sisa {$sisa}, diminta {$n}).";
                continue;
            }
            $sub     = (float) $jt['harga'] * $n;
            $total  += $sub;
            $baris[] = ['jt' => $jt, 'jumlah' => $n, 'harga' => (float) $jt['harga'], 'subtotal' => $sub];
        }
        if ($galat) {
            return redirect()->back()->withInput()->with('errors', $galat);
        }

        // Pembayaran: non-tunai dianggap lunas sesuai total; tunai harus mencukupi
        $metode = (string) $this->request->getPost('metode');
        $bayar  = $metode === 'tunai' ? (float) $this->request->getPost('jumlah_bayar') : $total;
        if ($bayar < $total) {
            return redirect()->back()->withInput()->with('error', 'Uang yang diterima kurang dari total ' . rupiah($total) . '.');
        }
        $kembalian = $bayar - $total;

        // Simpan seluruhnya dalam satu transaksi basis data
        $db = db_connect();
        $db->transBegin();
        try {
            $pemesanan = new PemesananModel();
            $detail    = new DetailPemesananModel();
            $tiket     = new TiketTerbitModel();

            $kode = 'PSN-' . date('Ymd') . '-' . str_pad((string) $pemesanan->nomorUrutHariIni(), 3, '0', STR_PAD_LEFT);
            $pemesanan->insert([
                'kode_pesanan'    => $kode,
                'user_id'         => (int) session('user.id'),
                'nama_pengunjung' => trim((string) $this->request->getPost('nama_pengunjung')),
                'no_hp'           => trim((string) $this->request->getPost('no_hp')),
                'asal_daerah'     => trim((string) $this->request->getPost('asal_daerah')) ?: null,
                'total'           => $total,
                'jumlah_bayar'    => $bayar,
                'kembalian'       => $kembalian,
                'metode'          => $metode,
            ]);
            $pemesananId = (int) $pemesanan->getInsertID();

            foreach ($baris as $b) {
                // Penambahan terjual bersyarat: tidak boleh melewati kuota walau ada transaksi bersamaan
                $db->query(
                    'UPDATE jenis_tiket SET terjual = terjual + ?, updated_at = ? WHERE id = ? AND terjual + ? <= kuota',
                    [$b['jumlah'], date('Y-m-d H:i:s'), $b['jt']['id'], $b['jumlah']]
                );
                if ($db->affectedRows() !== 1) {
                    throw new \RuntimeException("Kuota tiket {$b['jt']['kode_acara']} {$b['jt']['nama_tiket']} habis saat diproses.");
                }
                $detail->insert([
                    'pemesanan_id'   => $pemesananId,
                    'jenis_tiket_id' => (int) $b['jt']['id'],
                    'jumlah'         => $b['jumlah'],
                    'harga_satuan'   => $b['harga'],
                    'subtotal'       => $b['subtotal'],
                ]);
                for ($i = 0; $i < $b['jumlah']; $i++) {
                    $tiket->insert([
                        'pemesanan_id'   => $pemesananId,
                        'jenis_tiket_id' => (int) $b['jt']['id'],
                        'kode_tiket'     => $tiket->buatKode(),
                    ]);
                }
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Pemesanan gagal: ' . $e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Pemesanan dibatalkan: ' . $e->getMessage());
        }

        return redirect()->to('/pemesanan/tiket/' . $pemesananId)->with('success', 'Pemesanan berhasil. Tiket diterbitkan.');
    }

    public function tiket(int $id)
    {
        $pesan = (new PemesananModel())->denganPetugas($id);
        if (! $pesan) {
            return redirect()->to('/pemesanan')->with('error', 'Pemesanan tidak ditemukan.');
        }

        return view('pemesanan/tiket', [
            'pesan'  => $pesan,
            'detail' => (new DetailPemesananModel())->untukPemesanan($id),
            'tiket'  => (new TiketTerbitModel())->untukPemesanan($id),
        ]);
    }
}
