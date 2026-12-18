<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPemesananModel extends Model
{
    protected $table         = 'detail_pemesanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['pemesanan_id', 'jenis_tiket_id', 'jumlah', 'harga_satuan', 'subtotal'];
    protected $useTimestamps = false;

    public function untukPemesanan(int $pemesananId): array
    {
        return $this->select('detail_pemesanan.*, jenis_tiket.nama_tiket, acara.kode_acara, acara.nama_acara, acara.tanggal, acara.jam_mulai')
            ->join('jenis_tiket', 'jenis_tiket.id = detail_pemesanan.jenis_tiket_id')
            ->join('acara', 'acara.id = jenis_tiket.acara_id')
            ->where('detail_pemesanan.pemesanan_id', $pemesananId)
            ->findAll();
    }
}
