<?php

namespace App\Models;

use CodeIgniter\Model;

class PemesananModel extends Model
{
    protected $table         = 'pemesanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kode_pesanan', 'user_id', 'nama_pengunjung', 'no_hp', 'asal_daerah',
        'total', 'jumlah_bayar', 'kembalian', 'metode',
    ];
    protected $useTimestamps = true;

    public function riwayat(int $batas = 200): array
    {
        return $this->select('pemesanan.*, users.username AS petugas, '
            . '(SELECT COALESCE(SUM(jumlah),0) FROM detail_pemesanan d WHERE d.pemesanan_id = pemesanan.id) AS jumlah_tiket')
            ->join('users', 'users.id = pemesanan.user_id')
            ->orderBy('pemesanan.id', 'DESC')
            ->findAll($batas);
    }

    public function denganPetugas(int $id): ?array
    {
        return $this->select('pemesanan.*, users.username AS petugas')
            ->join('users', 'users.id = pemesanan.user_id')
            ->where('pemesanan.id', $id)
            ->first();
    }

    /** Nomor urut berikutnya untuk kode pesanan pada tanggal berjalan. */
    public function nomorUrutHariIni(): int
    {
        return $this->where('DATE(created_at)', date('Y-m-d'))->countAllResults() + 1;
    }
}
