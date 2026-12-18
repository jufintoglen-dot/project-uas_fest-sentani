<?php

namespace App\Controllers;

use App\Models\TiketTerbitModel;

/**
 * Check-in pengunjung di pintu masuk dengan memindai atau mengetik kode tiket.
 */
class Checkin extends BaseController
{
    public function index()
    {
        $db = db_connect();

        return view('checkin/index', [
            'terbaru'      => (new TiketTerbitModel())->checkinTerbaru(),
            'hari_ini'     => $db->table('tiket_terbit')->where('DATE(checkin_at)', date('Y-m-d'))->countAllResults(),
            'hasil'        => session()->getFlashdata('hasil'),
        ]);
    }

    public function proses()
    {
        $rules = ['kode_tiket' => ['label' => 'Kode tiket', 'rules' => 'required|max_length[30]']];
        if (! $this->validate($rules)) {
            return redirect()->to('/checkin')->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new TiketTerbitModel();
        $kode  = strtoupper(trim((string) $this->request->getPost('kode_tiket')));
        $t     = $model->cariKode($kode);

        if (! $t) {
            return redirect()->to('/checkin')->withInput()->with('error', "Kode tiket {$kode} tidak ditemukan.");
        }
        if ($t['status_acara'] !== 'dibuka') {
            return redirect()->to('/checkin')->withInput()->with('error', "Tiket {$kode} tidak dapat dipakai karena acara belum dibuka atau sudah selesai.");
        }
        if ($t['tanggal'] !== date('Y-m-d')) {
            return redirect()->to('/checkin')->withInput()->with('error', "Tiket {$kode} hanya berlaku pada " . tanggal_indo($t['tanggal']) . '.');
        }
        if ($t['checkin_at'] !== null) {
            return redirect()->to('/checkin')->withInput()->with('error', "Tiket {$kode} sudah dipakai pada " . waktu_indo($t['checkin_at']) . '.');
        }

        // Pembaruan bersyarat mencegah dua petugas memakai tiket yang sama bersamaan
        $db = db_connect();
        $db->query(
            'UPDATE tiket_terbit SET checkin_at = ?, checkin_by = ? WHERE id = ? AND checkin_at IS NULL',
            [date('Y-m-d H:i:s'), (int) session('user.id'), $t['id']]
        );
        if ($db->affectedRows() !== 1) {
            return redirect()->to('/checkin')->withInput()->with('error', "Tiket {$kode} baru saja dipakai oleh petugas lain.");
        }

        return redirect()->to('/checkin')->with('success', "Check-in berhasil: {$t['nama_pengunjung']} ({$t['nama_acara']}, {$t['nama_tiket']}).");
    }
}
