<?php

namespace App\Controllers;

use App\Models\AcaraModel;
use App\Models\JenisTiketModel;

/**
 * Pengelolaan jenis tiket (harga dan kuota) untuk setiap acara.
 */
class Tiket extends BaseController
{
    private JenisTiketModel $model;
    private AcaraModel $acara;

    public function __construct()
    {
        $this->model = new JenisTiketModel();
        $this->acara = new AcaraModel();
    }

    private function aturan(): array
    {
        return [
            'nama_tiket' => ['label' => 'Nama tiket', 'rules' => 'required|min_length[3]|max_length[60]'],
            'harga'      => ['label' => 'Harga', 'rules' => 'required|is_natural|less_than_equal_to[10000000]'],
            'kuota'      => ['label' => 'Kuota', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[100000]'],
        ];
    }

    /** Pemeriksaan aturan bisnis: nama unik per acara, kuota tidak melebihi kapasitas, kuota tidak di bawah terjual. */
    private function cekAturanBisnis(array $acara, array $d, ?array $lama = null): ?string
    {
        $q = $this->model->where('acara_id', $acara['id'])->where('nama_tiket', $d['nama_tiket']);
        if ($lama) {
            $q->where('id !=', $lama['id']);
        }
        if ($q->countAllResults() > 0) {
            return 'Nama tiket sudah ada pada acara ini.';
        }

        $total = $this->model->totalKuota((int) $acara['id'], $lama ? (int) $lama['id'] : null) + (int) $d['kuota'];
        if ($total > (int) $acara['kapasitas']) {
            return "Total kuota tiket ({$total}) melebihi kapasitas lokasi ({$acara['kapasitas']} orang).";
        }
        if ($lama && (int) $d['kuota'] < (int) $lama['terjual']) {
            return "Kuota tidak boleh kurang dari jumlah tiket yang sudah terjual ({$lama['terjual']}).";
        }

        return null;
    }

    private function acaraAtauNull(int $id): ?array
    {
        return $this->acara->detail($id);
    }

    public function create(int $acaraId)
    {
        $acara = $this->acaraAtauNull($acaraId);
        if (! $acara) {
            return redirect()->to('/acara')->with('error', 'Acara tidak ditemukan.');
        }
        if ($acara['status'] === 'selesai') {
            return redirect()->to('/acara/detail/' . $acaraId)->with('error', 'Acara yang sudah selesai tidak dapat diberi jenis tiket baru.');
        }

        return view('tiket/form', ['judul' => 'Tambah Jenis Tiket', 'acara' => $acara, 'aksi' => site_url('tiket/store/' . $acaraId), 'row' => []]);
    }

    public function store(int $acaraId)
    {
        $acara = $this->acaraAtauNull($acaraId);
        if (! $acara) {
            return redirect()->to('/acara')->with('error', 'Acara tidak ditemukan.');
        }
        if ($acara['status'] === 'selesai') {
            return redirect()->to('/acara/detail/' . $acaraId)->with('error', 'Acara yang sudah selesai tidak dapat diberi jenis tiket baru.');
        }
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->request->getPost(['nama_tiket', 'harga', 'kuota']);
        if ($pesan = $this->cekAturanBisnis($acara, $data)) {
            return redirect()->back()->withInput()->with('error', $pesan);
        }
        $this->model->insert($data + ['acara_id' => $acaraId]);

        return redirect()->to('/acara/detail/' . $acaraId)->with('success', 'Jenis tiket berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/acara')->with('error', 'Jenis tiket tidak ditemukan.');
        }

        return view('tiket/form', ['judul' => 'Ubah Jenis Tiket', 'acara' => $this->acaraAtauNull((int) $row['acara_id']), 'aksi' => site_url('tiket/update/' . $id), 'row' => $row]);
    }

    public function update(int $id)
    {
        $lama = $this->model->find($id);
        if (! $lama) {
            return redirect()->to('/acara')->with('error', 'Jenis tiket tidak ditemukan.');
        }
        $acara = $this->acaraAtauNull((int) $lama['acara_id']);
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->request->getPost(['nama_tiket', 'harga', 'kuota']);
        if ($pesan = $this->cekAturanBisnis($acara, $data, $lama)) {
            return redirect()->back()->withInput()->with('error', $pesan);
        }
        $this->model->update($id, $data);

        return redirect()->to('/acara/detail/' . $lama['acara_id'])->with('success', 'Jenis tiket berhasil diubah.');
    }

    public function delete(int $id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/acara')->with('error', 'Jenis tiket tidak ditemukan.');
        }
        $kembali = '/acara/detail/' . $row['acara_id'];
        if ($this->model->punyaPenjualan($id)) {
            return redirect()->to($kembali)->with('error', 'Jenis tiket tidak dapat dihapus karena sudah memiliki penjualan.');
        }
        $this->model->delete($id);

        return redirect()->to($kembali)->with('success', 'Jenis tiket berhasil dihapus.');
    }
}
