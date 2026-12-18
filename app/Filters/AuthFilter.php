<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter autentikasi dan otorisasi.
 * Pemakaian pada Routes.php: 'auth' (semua peran) atau 'auth:admin|panitia' (peran tertentu).
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('ui');
        $user = session()->get('user');

        if (empty($user)) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (! empty($arguments)) {
            $diizinkan = explode('|', implode('|', $arguments));
            if (! in_array($user['role'], $diizinkan, true)) {
                return redirect()->to(halaman_awal($user['role']))
                    ->with('error', 'Akses ditolak: peran Anda tidak diizinkan membuka halaman tersebut.');
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
