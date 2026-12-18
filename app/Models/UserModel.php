<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['username', 'email', 'password', 'role'];
    protected $useTimestamps    = true;

    public function cariUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }

    /** Apakah akun pernah mencatat pemesanan atau check-in? */
    public function punyaRiwayat(int $id): bool
    {
        $db = db_connect();
        $pesan   = $db->table('pemesanan')->where('user_id', $id)->countAllResults();
        $checkin = $db->table('tiket_terbit')->where('checkin_by', $id)->countAllResults();

        return ($pesan + $checkin) > 0;
    }
}
