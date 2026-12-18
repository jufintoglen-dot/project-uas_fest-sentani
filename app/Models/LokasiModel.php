<?php

namespace App\Models;

use CodeIgniter\Model;

class LokasiModel extends Model
{
    protected $table         = 'lokasi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_lokasi', 'kampung', 'kapasitas', 'keterangan'];
    protected $useTimestamps = true;

    public function denganJumlahAcara(): array
    {
        return $this->select('lokasi.*, COUNT(acara.id) AS jumlah_acara')
            ->join('acara', 'acara.lokasi_id = lokasi.id', 'left')
            ->groupBy('lokasi.id')
            ->orderBy('lokasi.nama_lokasi')
            ->findAll();
    }

    public function dipakaiAcara(int $id): bool
    {
        return db_connect()->table('acara')->where('lokasi_id', $id)->countAllResults() > 0;
    }
}
