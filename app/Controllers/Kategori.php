<?php

namespace App\Controllers;

use App\Models\KategoriAcaraModel;

class Kategori extends BaseController
{
    private KategoriAcaraModel $model;

    public function __construct()
    {
        $this->model = new KategoriAcaraModel();
    }

    private function aturan(?int $id = null): array
    {
        $unik = 'is_unique[kategori_acara.nama_kategori' . ($id ? ",id,{$id}" : '') . ']';

        return [
            'nama_kategori' => ['label' => 'Nama kategori', 'rules' => "required|min_length[3]|max_length[60]|{$unik}"],
            'keterangan'    => ['label' => 'Keterangan', 'rules' => 'permit_empty|max_length[255]'],
        ];
    }

    public function index()
    {
        return view('kategori/index', ['daftar' => $this->model->denganJumlahAcara()]);
    }

    public function create()
    {
        return view('kategori/form', ['judul' => 'Tambah Kategori Acara', 'aksi' => site_url('kategori/store'), 'row' => []]);
    }

    public function store()
    {
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->insert($this->request->getPost(['nama_kategori', 'keterangan']));

        return redirect()->to('/kategori')->with('success', 'Kategori acara berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('kategori/form', ['judul' => 'Ubah Kategori Acara', 'aksi' => site_url('kategori/update/' . $id), 'row' => $row]);
    }

    public function update(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }
        if (! $this->validate($this->aturan($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->model->update($id, $this->request->getPost(['nama_kategori', 'keterangan']));

        return redirect()->to('/kategori')->with('success', 'Kategori acara berhasil diubah.');
    }

    public function delete(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }
        if ($this->model->dipakaiAcara($id)) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh acara.');
        }
        $this->model->delete($id);

        return redirect()->to('/kategori')->with('success', 'Kategori acara berhasil dihapus.');
    }
}
