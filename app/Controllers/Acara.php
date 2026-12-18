<?php

namespace App\Controllers;

use App\Models\AcaraModel;
use App\Models\JenisTiketModel;
use App\Models\KategoriAcaraModel;
use App\Models\LokasiModel;

class Acara extends BaseController
{
    private AcaraModel $model;

    public function __construct()
    {
        $this->model = new AcaraModel();
    }

    private function aturan(?int $id = null): array
    {
        $unik = 'is_unique[acara.kode_acara' . ($id ? ",id,{$id}" : '') . ']';
        $jam  = 'regex_match[/^([01][0-9]|2[0-3]):[0-5][0-9]$/]';

        return [
            'kode_acara'  => ['label' => 'Kode acara', 'rules' => "required|regex_match[/^[A-Z0-9\-]{3,30}$/]|{$unik}"],
            'nama_acara'  => ['label' => 'Nama acara', 'rules' => 'required|min_length[5]|max_length[150]'],
            'kategori_id' => ['label' => 'Kategori', 'rules' => 'required|is_not_unique[kategori_acara.id]'],
            'lokasi_id'   => ['label' => 'Lokasi', 'rules' => 'required|is_not_unique[lokasi.id]'],
            'tanggal'     => ['label' => 'Tanggal', 'rules' => 'required|valid_date[Y-m-d]'],
            'jam_mulai'   => ['label' => 'Jam mulai', 'rules' => "required|{$jam}"],
            'jam_selesai' => ['label' => 'Jam selesai', 'rules' => "required|{$jam}"],
            'deskripsi'   => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[2000]'],
            'status'      => ['label' => 'Status', 'rules' => 'required|in_list[draf,dibuka,selesai]'],
        ];
    }

    /** Data isian; kode acara dinormalisasi menjadi huruf besar sebelum divalidasi. */
    private function input(): array
    {
        $d               = $this->request->getPost(['kode_acara', 'nama_acara', 'kategori_id', 'lokasi_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'deskripsi', 'status']);
        $d['kode_acara'] = strtoupper(trim((string) $d['kode_acara']));

        return $d;
    }

    /** Aturan bisnis yang melengkapi validasi bentuk isian. Mengembalikan pesan galat atau null. */
    private function cekAturanBisnis(array $d, ?array $lama = null): ?string
    {
        if ($d['jam_selesai'] <= $d['jam_mulai']) {
            return 'Jam selesai harus lebih akhir daripada jam mulai.';
        }
        // Acara baru, atau acara yang tanggalnya diubah, tidak boleh bertanggal di masa lalu
        $tanggalBerubah = ! $lama || $lama['tanggal'] !== $d['tanggal'];
        if ($tanggalBerubah && $d['status'] !== 'selesai' && $d['tanggal'] < date('Y-m-d')) {
            return 'Tanggal acara tidak boleh di masa lalu, kecuali berstatus selesai.';
        }
        if ($lama) {
            $kuota = (new JenisTiketModel())->totalKuota((int) $lama['id']);
            $lok   = (new LokasiModel())->find((int) $d['lokasi_id']);
            if ($lok && $kuota > (int) $lok['kapasitas']) {
                return "Total kuota tiket ({$kuota}) melebihi kapasitas lokasi yang dipilih ({$lok['kapasitas']}).";
            }
            if ($d['status'] === 'dibuka' && $kuota === 0) {
                return 'Acara tidak dapat dibuka karena belum memiliki jenis tiket.';
            }
        } elseif ($d['status'] === 'dibuka') {
            return 'Acara baru disimpan sebagai draf terlebih dahulu. Tambahkan jenis tiket, lalu ubah statusnya menjadi dibuka.';
        }

        return null;
    }

    private function dataForm(): array
    {
        return [
            'kategori' => (new KategoriAcaraModel())->orderBy('nama_kategori')->findAll(),
            'lokasi'   => (new LokasiModel())->orderBy('nama_lokasi')->findAll(),
        ];
    }

    public function index()
    {
        $kata   = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');

        return view('acara/index', [
            'daftar' => $this->model->daftar($kata ?: null, $status ?: null),
            'kata'   => $kata,
            'status' => $status,
        ]);
    }

    public function detail(int $id)
    {
        $acara = $this->model->detail($id);
        if (! $acara) {
            return redirect()->to('/acara')->with('error', 'Acara tidak ditemukan.');
        }

        return view('acara/detail', ['acara' => $acara, 'tiket' => (new JenisTiketModel())->untukAcara($id)]);
    }

    public function create()
    {
        return view('acara/form', $this->dataForm() + ['judul' => 'Tambah Acara', 'aksi' => site_url('acara/store'), 'row' => [], 'baru' => true]);
    }

    public function store()
    {
        if (! $this->validateData($this->input(), $this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->input();
        if ($pesan = $this->cekAturanBisnis($data)) {
            return redirect()->back()->withInput()->with('error', $pesan);
        }
        $this->model->insert($data);
        $id = $this->model->getInsertID();

        return redirect()->to('/acara/detail/' . $id)->with('success', 'Acara berhasil ditambahkan. Silakan tambahkan jenis tiket.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/acara')->with('error', 'Acara tidak ditemukan.');
        }

        return view('acara/form', $this->dataForm() + ['judul' => 'Ubah Acara', 'aksi' => site_url('acara/update/' . $id), 'row' => $row, 'baru' => false]);
    }

    public function update(int $id)
    {
        $lama = $this->model->find($id);
        if (! $lama) {
            return redirect()->to('/acara')->with('error', 'Acara tidak ditemukan.');
        }
        if (! $this->validateData($this->input(), $this->aturan($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->input();
        if ($pesan = $this->cekAturanBisnis($data, $lama)) {
            return redirect()->back()->withInput()->with('error', $pesan);
        }
        $this->model->update($id, $data);

        return redirect()->to('/acara/detail/' . $id)->with('success', 'Acara berhasil diubah.');
    }

    public function delete(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/acara')->with('error', 'Acara tidak ditemukan.');
        }
        if ($this->model->punyaPenjualan($id)) {
            return redirect()->to('/acara')->with('error', 'Acara tidak dapat dihapus karena sudah memiliki penjualan tiket.');
        }
        $this->model->delete($id);

        return redirect()->to('/acara')->with('success', 'Acara berhasil dihapus.');
    }
}
