<?php

namespace App\Models;

use CodeIgniter\Model;

class MataKuliahModel extends Model
{
    protected $table = 'matakuliah';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode',
        'nama_mk',
        'sks'
    ];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    public function getById($id)
    {
        return $this->find($id);
    }

    public function getDataMataKuliah()
    {
        return $this->db
            ->table('matakuliah')
            ->get()
            ->getResultArray();
    }

    public function getBySks($sks)
    {
        return $this->db
            ->table('matakuliah')
            ->where('sks', $sks)
            ->get()
            ->getResultArray();
    }

    public function getDataUrut()
    {
        return $this->db
            ->table('matakuliah')
            ->orderBy('nama_mk', 'ASC')
            ->get()
            ->getResultArray();
    }
}
