<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db    = db_connect();
        $today = date('Y-m-d');

        $ringkas = [
            'acara_dibuka'   => $db->table('acara')->where('status', 'dibuka')->countAllResults(),
            'acara_draf'     => $db->table('acara')->where('status', 'draf')->countAllResults(),
            'kuota_total'    => (int) ($db->query("SELECT COALESCE(SUM(jt.kuota),0) AS n FROM jenis_tiket jt JOIN acara a ON a.id=jt.acara_id WHERE a.status='dibuka'")->getRow()->n),
            'terjual_total'  => (int) ($db->query("SELECT COALESCE(SUM(jt.terjual),0) AS n FROM jenis_tiket jt JOIN acara a ON a.id=jt.acara_id WHERE a.status='dibuka'")->getRow()->n),
            'omzet_hari_ini' => (float) ($db->query('SELECT COALESCE(SUM(total),0) AS n FROM pemesanan WHERE DATE(created_at) = ?', [$today])->getRow()->n),
            'pesanan_hari'   => $db->table('pemesanan')->where('DATE(created_at)', $today)->countAllResults(),
            'checkin_hari'   => $db->table('tiket_terbit')->where('DATE(checkin_at)', $today)->countAllResults(),
            'lokasi'         => $db->table('lokasi')->countAllResults(),
        ];

        // Acara yang berlangsung dalam 7 hari ke depan
        $mendatang = $db->query(
            "SELECT a.id, a.kode_acara, a.nama_acara, a.tanggal, a.jam_mulai, l.nama_lokasi,
                    COALESCE(SUM(jt.kuota),0) AS kuota, COALESCE(SUM(jt.terjual),0) AS terjual
             FROM acara a
             JOIN lokasi l ON l.id = a.lokasi_id
             LEFT JOIN jenis_tiket jt ON jt.acara_id = a.id
             WHERE a.status = 'dibuka' AND a.tanggal BETWEEN ? AND DATE_ADD(?, INTERVAL 7 DAY)
             GROUP BY a.id ORDER BY a.tanggal, a.jam_mulai",
            [$today, $today]
        )->getResultArray();

        // Jenis tiket yang kuotanya sudah mencapai 80 persen atau lebih
        $hampirPenuh = $db->query(
            "SELECT jt.id, jt.nama_tiket, jt.kuota, jt.terjual, a.kode_acara, a.nama_acara
             FROM jenis_tiket jt JOIN acara a ON a.id = jt.acara_id
             WHERE a.status = 'dibuka' AND a.tanggal >= ? AND jt.kuota > 0 AND jt.terjual / jt.kuota >= 0.8
             ORDER BY jt.terjual / jt.kuota DESC",
            [$today]
        )->getResultArray();

        return view('dashboard/index', [
            'ringkas'     => $ringkas,
            'mendatang'   => $mendatang,
            'hampirPenuh' => $hampirPenuh,
        ]);
    }
}
