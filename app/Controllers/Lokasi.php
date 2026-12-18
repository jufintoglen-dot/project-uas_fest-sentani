<?php

namespace App\Controllers;

use App\Models\LokasiModel;

class Lokasi extends BaseController
{
    private LokasiModel $model;

    public function __construct()
    {
        $this->model = new LokasiModel();
    }

    private function aturan(?int $id = null): array
    {
        $unik = 'is_unique[lokasi.nama_lokasi' . ($id ? ",id,{$id}" : '') . ']';

        return [
            'nama_lokasi' => ['label' => 'Nama lokasi', 'rules' => "required|min_length[3]|max_length[100]|{$unik}"],
            'kampung'     => ['label' => 'Kampung/distrik', 'rules' => 'required|max_length[100]'],
            'kapasitas'   => ['label' => 'Kapasitas', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[100000]'],
            'keterangan'  => ['label' => 'Keterangan', 'rules' => 'permit_empty|max_length[255]'],
        ];
    }

    private function input(): array
    {
        return $this->request->getPost(['nama_lokasi', 'kampung', 'kapasitas', 'keterangan']);
    }

    public function index()
    {
        return view('lokasi/index', ['daftar' => $this->model->denganJumlahAcara()]);
    }

    public function create()
    {
        return view('lokasi/form', ['judul' => 'Tambah Lokasi', 'aksi' => site_url('lokasi/store'), 'row' => []]);
    }

    public function store()
    {
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->insert($this->input());

        return redirect()->to('/lokasi')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/lokasi')->with('error', 'Lokasi tidak ditemukan.');
        }

        return view('lokasi/form', ['judul' => 'Ubah Lokasi', 'aksi' => site_url('lokasi/update/' . $id), 'row' => $row]);
    }

    public function update(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/lokasi')->with('error', 'Lokasi tidak ditemukan.');
        }
        if (! $this->validate($this->aturan($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Kapasitas baru tidak boleh lebih kecil daripada total kuota tiket acara yang memakai lokasi ini
        $maks = db_connect()->query(
            'SELECT COALESCE(MAX(t.total),0) AS n FROM (SELECT SUM(jt.kuota) AS total FROM acara a JOIN jenis_tiket jt ON jt.acara_id = a.id WHERE a.lokasi_id = ? GROUP BY a.id) t',
            [$id]
        )->getRow()->n;
        if ((int) $this->request->getPost('kapasitas') < (int) $maks) {
            return redirect()->back()->withInput()->with('error', "Kapasitas tidak boleh kurang dari {$maks}, yaitu total kuota tiket terbesar pada acara di lokasi ini.");
        }

        $this->model->update($id, $this->input());

        return redirect()->to('/lokasi')->with('success', 'Lokasi berhasil diubah.');
    }

    public function delete(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/lokasi')->with('error', 'Lokasi tidak ditemukan.');
        }
        if ($this->model->dipakaiAcara($id)) {
            return redirect()->to('/lokasi')->with('error', 'Lokasi tidak dapat dihapus karena masih dipakai oleh acara.');
        }
        $this->model->delete($id);

        return redirect()->to('/lokasi')->with('success', 'Lokasi berhasil dihapus.');
    }
}
