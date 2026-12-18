<?php

/**
 * Helper tampilan: tombol hapus aman (POST + CSRF + konfirmasi) dan lencana status.
 */

if (! function_exists('tombol_hapus')) {
    function tombol_hapus(string $url, string $pesan = 'Yakin ingin menghapus data ini?'): string
    {
        return '<form action="' . esc($url, 'attr') . '" method="post" class="d-inline" '
            . 'onsubmit="return confirm(\'' . esc($pesan, 'js') . '\');">'
            . csrf_field()
            . '<button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>'
            . '</form>';
    }
}

if (! function_exists('lencana_status_acara')) {
    function lencana_status_acara(string $status): string
    {
        $peta = [
            'draf'    => ['secondary', 'Draf'],
            'dibuka'  => ['success', 'Dibuka'],
            'selesai' => ['dark', 'Selesai'],
        ];
        [$warna, $teks] = $peta[$status] ?? ['secondary', ucfirst($status)];

        return '<span class="badge text-bg-' . $warna . '">' . esc($teks) . '</span>';
    }
}

if (! function_exists('lencana_kuota')) {
    /** Status kuota: tersedia, hampir penuh (>= 80%), atau penuh. */
    function lencana_kuota(int $kuota, int $terjual): string
    {
        if ($kuota > 0 && $terjual >= $kuota) {
            return '<span class="badge text-bg-danger">Penuh</span>';
        }
        if ($kuota > 0 && ($terjual / $kuota) >= 0.8) {
            return '<span class="badge text-bg-warning">Hampir penuh</span>';
        }

        return '<span class="badge text-bg-success">Tersedia</span>';
    }
}

if (! function_exists('menu_aktif')) {
    function menu_aktif(string $segmen): string
    {
        $uri = service('uri');
        $sekarang = $uri->getTotalSegments() >= 1 ? $uri->getSegment(1) : '';

        return $sekarang === $segmen ? ' active' : '';
    }
}

if (! function_exists('halaman_awal')) {
    /** Halaman tujuan setelah login menurut peran. */
    function halaman_awal(string $role): string
    {
        return $role === 'petugas' ? '/pemesanan' : '/dashboard';
    }
}
