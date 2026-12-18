<?php

namespace App\Models;

use CodeIgniter\Model;

class AcaraModel extends Model
{
    protected $table         = 'acara';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kode_acara', 'nama_acara', 'kategori_id', 'lokasi_id', 'tanggal',
        'jam_mulai', 'jam_selesai', 'deskripsi', 'status',
    ];
    protected $useTimestamps = true;

    /** Query dasar: acara beserta kategori, lokasi, kuota total, dan tiket terjual. */
    private function dasar()
    {
        return $this->select(
            'acara.*, kategori_acara.nama_kategori, lokasi.nama_lokasi, lokasi.kampung, lokasi.kapasitas, '
            . 'COALESCE(SUM(jenis_tiket.kuota), 0) AS total_kuota, '
            . 'COALESCE(SUM(jenis_tiket.terjual), 0) AS total_terjual, '
            . 'MIN(jenis_tiket.harga) AS harga_terendah'
        )
            ->join('kategori_acara', 'kategori_acara.id = acara.kategori_id')
            ->join('lokasi', 'lokasi.id = acara.lokasi_id')
            ->join('jenis_tiket', 'jenis_tiket.acara_id = acara.id', 'left')
            ->groupBy('acara.id');
    }

    /** Daftar untuk panel panitia dengan pencarian (nama atau kode) dan filter status. */
    public function daftar(?string $kata = null, ?string $status = null): array
    {
        $q = $this->dasar();
        if ($kata) {
            $q->groupStart()->like('acara.nama_acara', $kata)->orLike('acara.kode_acara', $kata)->groupEnd();
        }
        if ($status && in_array($status, ['draf', 'dibuka', 'selesai'], true)) {
            $q->where('acara.status', $status);
        }

        return $q->orderBy('acara.tanggal', 'ASC')->orderBy('acara.jam_mulai', 'ASC')->findAll();
    }

    public function detail(int $id): ?array
    {
        return $this->dasar()->where('acara.id', $id)->first();
    }

    /** Acara yang tampil di halaman publik (status dibuka, belum lewat). */
    public function publik(?string $idKategori = null): array
    {
        $q = $this->dasar()->where('acara.status', 'dibuka')->where('acara.tanggal >=', date('Y-m-d'));
        if ($idKategori && ctype_digit($idKategori)) {
            $q->where('acara.kategori_id', (int) $idKategori);
        }

        return $q->orderBy('acara.tanggal', 'ASC')->orderBy('acara.jam_mulai', 'ASC')->findAll();
    }

    public function punyaPenjualan(int $id): bool
    {
        return db_connect()->table('detail_pemesanan')
            ->join('jenis_tiket', 'jenis_tiket.id = detail_pemesanan.jenis_tiket_id')
            ->where('jenis_tiket.acara_id', $id)
            ->countAllResults() > 0;
    }

    /** Rekap per acara: kuota, terjual, check-in, dan pendapatan. */
    public function rekap(): array
    {
        return db_connect()->query(
            "SELECT a.id, a.kode_acara, a.nama_acara, k.nama_kategori, l.nama_lokasi, a.tanggal, a.status,
                    COALESCE((SELECT SUM(kuota)   FROM jenis_tiket WHERE acara_id = a.id), 0) AS kuota,
                    COALESCE((SELECT SUM(terjual) FROM jenis_tiket WHERE acara_id = a.id), 0) AS terjual,
                    COALESCE((SELECT SUM(dp.subtotal) FROM detail_pemesanan dp JOIN jenis_tiket jt ON jt.id = dp.jenis_tiket_id WHERE jt.acara_id = a.id), 0) AS pendapatan,
                    (SELECT COUNT(*) FROM tiket_terbit tt JOIN jenis_tiket jt ON jt.id = tt.jenis_tiket_id WHERE jt.acara_id = a.id AND tt.checkin_at IS NOT NULL) AS checkin
             FROM acara a
             JOIN kategori_acara k ON k.id = a.kategori_id
             JOIN lokasi l ON l.id = a.lokasi_id
             ORDER BY a.tanggal, a.jam_mulai"
        )->getResultArray();
    }
}
