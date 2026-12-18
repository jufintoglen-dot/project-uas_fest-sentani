<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisTiketModel extends Model
{
    protected $table         = 'jenis_tiket';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['acara_id', 'nama_tiket', 'harga', 'kuota'];
    protected $useTimestamps = true;

    public function untukAcara(int $acaraId): array
    {
        return $this->where('acara_id', $acaraId)->orderBy('harga', 'DESC')->findAll();
    }

    /** Jumlah kuota semua jenis tiket suatu acara, boleh mengecualikan satu jenis (saat ubah). */
    public function totalKuota(int $acaraId, ?int $kecualiId = null): int
    {
        $q = $this->selectSum('kuota')->where('acara_id', $acaraId);
        if ($kecualiId) {
            $q->where('id !=', $kecualiId);
        }

        return (int) ($q->first()['kuota'] ?? 0);
    }

    /** Jenis tiket yang masih bisa dijual: acara dibuka, belum lewat, kuota tersisa. */
    public function bisaDijual(): array
    {
        return $this->select('jenis_tiket.*, acara.kode_acara, acara.nama_acara, acara.tanggal, acara.jam_mulai, (jenis_tiket.kuota - jenis_tiket.terjual) AS sisa')
            ->join('acara', 'acara.id = jenis_tiket.acara_id')
            ->where('acara.status', 'dibuka')
            ->where('acara.tanggal >=', date('Y-m-d'))
            ->where('jenis_tiket.terjual < jenis_tiket.kuota', null, false)
            ->orderBy('acara.tanggal', 'ASC')->orderBy('acara.jam_mulai', 'ASC')->orderBy('jenis_tiket.harga', 'DESC')
            ->findAll();
    }

    public function punyaPenjualan(int $id): bool
    {
        return db_connect()->table('detail_pemesanan')->where('jenis_tiket_id', $id)->countAllResults() > 0;
    }
}
