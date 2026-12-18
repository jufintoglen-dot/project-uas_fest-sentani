<?php

namespace App\Controllers;

use App\Models\AcaraModel;
use App\Models\JenisTiketModel;
use App\Models\KategoriAcaraModel;
use App\Models\TiketTerbitModel;

/**
 * Halaman publik untuk pengunjung festival (tanpa login).
 */
class Publik extends BaseController
{
    public function index()
    {
        $acara = (new AcaraModel())->publik();

        return view('publik/beranda', [
            'unggulan' => array_slice($acara, 0, 4),
            'jumlah'   => count($acara),
        ]);
    }

    public function agenda()
    {
        $kategori = $this->request->getGet('kategori');

        return view('publik/agenda', [
            'acara'    => (new AcaraModel())->publik($kategori),
            'kategori' => (new KategoriAcaraModel())->orderBy('nama_kategori')->findAll(),
            'dipilih'  => $kategori,
        ]);
    }

    public function detail(int $id)
    {
        $acara = (new AcaraModel())->detail($id);
        // Acara draf tidak ditampilkan kepada publik
        if (! $acara || $acara['status'] === 'draf') {
            return redirect()->to('/agenda')->with('error', 'Acara tidak ditemukan.');
        }

        return view('publik/detail', [
            'acara' => $acara,
            'tiket' => (new JenisTiketModel())->untukAcara($id),
        ]);
    }

    public function cekTiket()
    {
        return view('publik/cek_tiket', ['hasil' => null]);
    }

    public function prosesCekTiket()
    {
        $rules = ['kode_tiket' => ['label' => 'Kode tiket', 'rules' => 'required|max_length[30]']];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $kode  = strtoupper(trim((string) $this->request->getPost('kode_tiket')));
        $tiket = (new TiketTerbitModel())->cariKode($kode);

        return view('publik/cek_tiket', ['hasil' => $tiket ?: false, 'kode' => $kode]);
    }
}
