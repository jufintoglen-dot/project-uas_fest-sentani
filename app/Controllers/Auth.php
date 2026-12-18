<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('user')) {
            return redirect()->to(halaman_awal(session('user.role')));
        }

        return view('auth/login');
    }

    public function process()
    {
        $rules = [
            'username' => ['label' => 'Username', 'rules' => 'required'],
            'password' => ['label' => 'Password', 'rules' => 'required'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->cariUsername(trim((string) $this->request->getPost('username')));

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        // Ganti ID session setelah login untuk mengurangi risiko session fixation
        session()->regenerate();
        session()->set('user', [
            'id'       => (int) $user['id'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ]);

        return redirect()->to(halaman_awal($user['role']))->with('success', 'Selamat datang, ' . $user['username'] . '.');
    }

    public function logout()
    {
        // Hapus data login lalu buat ID session baru; pesan flash diset sesudahnya
        session()->remove('user');
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', 'Berhasil logout.');
    }
}
