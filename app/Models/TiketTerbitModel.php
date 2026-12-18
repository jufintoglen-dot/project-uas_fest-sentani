<?php

namespace App\Models;

use CodeIgniter\Model;

class TiketTerbitModel extends Model
{
    protected $table         = 'tiket_terbit';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['pemesanan_id', 'jenis_tiket_id', 'kode_tiket', 'checkin_at', 'checkin_by'];
    protected $useTimestamps = false;

    /** Tiket beserta data acara, jenis tiket, dan pengunjung. */
    private function lengkap()
    {
        return $this->select('tiket_terbit.*, jenis_tiket.nama_tiket, acara.id AS acara_id, acara.kode_acara, acara.nama_acara, '
            . 'acara.tanggal, acara.jam_mulai, acara.jam_selesai, acara.status AS status_acara, lokasi.nama_lokasi, '
            . 'pemesanan.nama_pengunjung, pemesanan.kode_pesanan')
            ->join('jenis_tiket', 'jenis_tiket.id = tiket_terbit.jenis_tiket_id')
            ->join('acara', 'acara.id = jenis_tiket.acara_id')
            ->join('lokasi', 'lokasi.id = acara.lokasi_id')
            ->join('pemesanan', 'pemesanan.id = tiket_terbit.pemesanan_id');
    }

    public function cariKode(string $kode): ?array
    {
        return $this->lengkap()->where('tiket_terbit.kode_tiket', $kode)->first();
    }

    public function untukPemesanan(int $pemesananId): array
    {
        return $this->lengkap()->where('tiket_terbit.pemesanan_id', $pemesananId)->orderBy('tiket_terbit.id')->findAll();
    }

    public function checkinTerbaru(int $batas = 15): array
    {
        return $this->lengkap()->select('users.username AS petugas')
            ->join('users', 'users.id = tiket_terbit.checkin_by')
            ->where('tiket_terbit.checkin_at IS NOT NULL', null, false)
            ->orderBy('tiket_terbit.checkin_at', 'DESC')
            ->findAll($batas);
    }

    /** Buat kode tiket unik berformat TKT-XXXXXXXX. */
    public function buatKode(): string
    {
        do {
            $kode = 'TKT-' . strtoupper(bin2hex(random_bytes(4)));
        } while ($this->where('kode_tiket', $kode)->countAllResults() > 0);

        return $kode;
    }
}
