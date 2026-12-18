<?php

/**
 * Helper format tampilan: rupiah dan tanggal berbahasa Indonesia.
 */

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tanggal_indo')) {
    function tanggal_indo(?string $tanggal, bool $denganHari = false): string
    {
        if (empty($tanggal)) {
            return '-';
        }
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $ts    = strtotime($tanggal);
        if ($ts === false) {
            return '-';
        }
        $hasil = (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);

        return $denganHari ? $hari[(int) date('w', $ts)] . ', ' . $hasil : $hasil;
    }
}

if (! function_exists('waktu_indo')) {
    function waktu_indo(?string $waktu): string
    {
        if (empty($waktu)) {
            return '-';
        }

        return tanggal_indo($waktu) . ', ' . date('H:i', strtotime($waktu)) . ' WIT';
    }
}

if (! function_exists('jam')) {
    function jam(?string $jam): string
    {
        return $jam ? substr($jam, 0, 5) : '-';
    }
}
