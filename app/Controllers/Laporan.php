<?php

namespace App\Controllers;

use App\Models\AcaraModel;

/**
 * Laporan penjualan tiket dan rekap acara. Ekspor berformat CSV yang dapat dibuka di Excel.
 */
class Laporan extends BaseController
{
    private const PERIODE = ['harian' => 'Hari ini', 'mingguan' => 'Minggu ini', 'bulanan' => 'Bulan ini', 'tahunan' => 'Tahun ini'];

    public function index()
    {
        return view('laporan/index', [
            'periode' => self::PERIODE,
            'rekap'   => (new AcaraModel())->rekap(),
        ]);
    }

    /** Rentang tanggal (awal dan akhir) menurut jenis periode. */
    private function rentang(string $tipe): array
    {
        return match ($tipe) {
            'mingguan' => [date('Y-m-d', strtotime('monday this week')), date('Y-m-d', strtotime('sunday this week'))],
            'bulanan'  => [date('Y-m-01'), date('Y-m-t')],
            'tahunan'  => [date('Y-01-01'), date('Y-12-31')],
            default    => [date('Y-m-d'), date('Y-m-d')],
        };
    }

    /** Hindari injeksi rumus: sel teks yang diawali = + - @ diberi apostrof. */
    private function aman($nilai)
    {
        if (is_string($nilai) && $nilai !== '' && preg_match('/^[=+\-@\t\r]/', $nilai)) {
            return "'" . $nilai;
        }

        return $nilai;
    }

    private function kirimCsv(string $namaFile, array $judul, array $header, array $baris)
    {
        $h = fopen('php://temp', 'r+');
        fwrite($h, "\xEF\xBB\xBF"); // BOM UTF-8 agar Excel membaca huruf dengan benar
        foreach ($judul as $j) {
            fputcsv($h, [$j], ';');
        }
        fputcsv($h, $header, ';');
        foreach ($baris as $b) {
            fputcsv($h, array_map(fn ($v) => $this->aman($v), $b), ';');
        }
        rewind($h);
        $isi = stream_get_contents($h);
        fclose($h);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $namaFile . '"')
            ->setBody($isi);
    }

    public function penjualan()
    {
        $tipe = (string) $this->request->getGet('tipe');
        if (! isset(self::PERIODE[$tipe])) {
            return redirect()->to('/laporan')->with('error', 'Periode laporan tidak dikenal.');
        }
        [$awal, $akhir] = $this->rentang($tipe);

        $data = db_connect()->query(
            "SELECT p.kode_pesanan, p.created_at, u.username AS petugas, p.nama_pengunjung, p.no_hp, p.asal_daerah,
                    (SELECT GROUP_CONCAT(CONCAT(a.kode_acara, ' ', jt.nama_tiket, ' x', dp.jumlah) SEPARATOR ', ')
                       FROM detail_pemesanan dp JOIN jenis_tiket jt ON jt.id = dp.jenis_tiket_id JOIN acara a ON a.id = jt.acara_id
                      WHERE dp.pemesanan_id = p.id) AS rincian,
                    (SELECT COALESCE(SUM(jumlah),0) FROM detail_pemesanan WHERE pemesanan_id = p.id) AS jumlah_tiket,
                    p.metode, p.total
             FROM pemesanan p JOIN users u ON u.id = p.user_id
             WHERE p.created_at BETWEEN ? AND ?
             ORDER BY p.created_at",
            [$awal . ' 00:00:00', $akhir . ' 23:59:59']
        )->getResultArray();

        $baris = [];
        $omzet = 0;
        $tiket = 0;
        foreach ($data as $i => $d) {
            $baris[] = [$i + 1, $d['kode_pesanan'], $d['created_at'], $d['petugas'], $d['nama_pengunjung'], $d['no_hp'], $d['asal_daerah'] ?? '-', $d['rincian'], (int) $d['jumlah_tiket'], $d['metode'], (int) $d['total']];
            $omzet  += (float) $d['total'];
            $tiket  += (int) $d['jumlah_tiket'];
        }
        $baris[] = ['', '', '', '', '', '', '', 'TOTAL', $tiket, '', (int) $omzet];

        return $this->kirimCsv(
            "laporan-penjualan-{$tipe}-" . date('Ymd') . '.csv',
            ['Laporan Penjualan Tiket Festival Danau Sentani (' . self::PERIODE[$tipe] . ')', 'Periode: ' . tanggal_indo($awal) . ' s.d. ' . tanggal_indo($akhir)],
            ['No', 'Kode Pesanan', 'Waktu', 'Petugas', 'Pengunjung', 'No HP', 'Asal Daerah', 'Rincian Tiket', 'Jumlah Tiket', 'Metode', 'Total (Rp)'],
            $baris
        );
    }

    public function acara()
    {
        $baris = [];
        foreach ((new AcaraModel())->rekap() as $i => $a) {
            $baris[] = [$i + 1, $a['kode_acara'], $a['nama_acara'], $a['nama_kategori'], $a['nama_lokasi'], $a['tanggal'], $a['status'], (int) $a['kuota'], (int) $a['terjual'], (int) $a['kuota'] - (int) $a['terjual'], (int) $a['checkin'], (int) $a['pendapatan']];
        }

        return $this->kirimCsv(
            'laporan-rekap-acara-' . date('Ymd') . '.csv',
            ['Rekap Acara Festival Danau Sentani', 'Dicetak: ' . waktu_indo(date('Y-m-d H:i:s'))],
            ['No', 'Kode', 'Nama Acara', 'Kategori', 'Lokasi', 'Tanggal', 'Status', 'Kuota', 'Terjual', 'Sisa', 'Check-in', 'Pendapatan (Rp)'],
            $baris
        );
    }
}
