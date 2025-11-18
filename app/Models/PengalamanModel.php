<?php

namespace App\Models;

use CodeIgniter\Model;

class PengalamanModel extends Model
{
    protected $table = 'pengalaman';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'biodata_id',
        'tipe',
        'judul',
        'organisasi',
        'lokasi',
        'tahun_mulai',
        'tahun_selesai',
        'masih_berlangsung',
        'deskripsi',
        'urutan'
    ];
    
    public function getPengalamanByBiodata($biodata_id = 1)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->orderBy('urutan', 'ASC')
                    ->findAll();
    }
}
