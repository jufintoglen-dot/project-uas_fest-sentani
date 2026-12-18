<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    private function aturan(?int $id = null): array
    {
        $suffix = $id ? ",id,{$id}" : '';

        return [
            'username' => ['label' => 'Username', 'rules' => "required|alpha_dash|min_length[4]|max_length[50]|is_unique[users.username{$suffix}]"],
            'email'    => ['label' => 'Email', 'rules' => "required|valid_email|max_length[100]|is_unique[users.email{$suffix}]"],
            'password' => ['label' => 'Password', 'rules' => ($id ? 'permit_empty' : 'required') . '|min_length[6]|max_length[72]'],
            'role'     => ['label' => 'Peran', 'rules' => 'required|in_list[admin,panitia,petugas]'],
        ];
    }

    public function index()
    {
        return view('users/index', ['daftar' => $this->model->orderBy('role')->orderBy('username')->findAll()]);
    }

    public function create()
    {
        return view('users/form', ['judul' => 'Tambah Pengguna', 'aksi' => site_url('users/store'), 'row' => []]);
    }

    public function store()
    {
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data             = $this->request->getPost(['username', 'email', 'role']);
        $data['password'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        $this->model->insert($data);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('users/form', ['judul' => 'Ubah Pengguna', 'aksi' => site_url('users/update/' . $id), 'row' => $row]);
    }

    public function update(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }
        if (! $this->validate($this->aturan($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        // Admin tidak boleh mengubah perannya sendiri agar tidak terkunci dari sistem
        if ($id === (int) session('user.id') && $this->request->getPost('role') !== 'admin') {
            return redirect()->back()->withInput()->with('error', 'Peran akun yang sedang dipakai tidak dapat diubah.');
        }
        $data = $this->request->getPost(['username', 'email', 'role']);
        if ((string) $this->request->getPost('password') !== '') {
            $data['password'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        $this->model->update($id, $data);
        if ($id === (int) session('user.id')) {
            session()->set('user', ['id' => $id, 'username' => $data['username'], 'role' => $data['role']]);
        }

        return redirect()->to('/users')->with('success', 'Pengguna berhasil diubah.');
    }

    public function delete(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }
        if ($id === (int) session('user.id')) {
            return redirect()->to('/users')->with('error', 'Akun yang sedang dipakai tidak dapat dihapus.');
        }
        if ($this->model->punyaRiwayat($id)) {
            return redirect()->to('/users')->with('error', 'Akun tidak dapat dihapus karena pernah mencatat pemesanan atau check-in.');
        }
        $this->model->delete($id);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil dihapus.');
    }
}
