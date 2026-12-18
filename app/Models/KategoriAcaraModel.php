<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriAcaraModel extends Model
{
    protected $table         = 'kategori_acara';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_kategori', 'keterangan'];
    protected $useTimestamps = true;

    /** Daftar kategori beserta jumlah acara yang memakainya. */
    public function denganJumlahAcara(): array
    {
        return $this->select('kategori_acara.*, COUNT(acara.id) AS jumlah_acara')
            ->join('acara', 'acara.kategori_id = kategori_acara.id', 'left')
            ->groupBy('kategori_acara.id')
            ->orderBy('kategori_acara.nama_kategori')
            ->findAll();
    }

    public function dipakaiAcara(int $id): bool
    {
        return db_connect()->table('acara')->where('kategori_id', $id)->countAllResults() > 0;
    }
}
