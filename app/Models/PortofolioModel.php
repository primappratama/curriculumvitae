<?php

namespace App\Models;

use CodeIgniter\Model;

class PortofolioModel extends Model
{
    protected $table = 'portofolio';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'biodata_id',
        'judul',
        'deskripsi',
        'teknologi',
        'url_demo',
        'url_github',
        'gambar',
        'tahun',
        'urutan'
    ];
    
    public function getPortofolioByBiodata($biodata_id = 1)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->orderBy('urutan', 'ASC')
                    ->findAll();
    }
}
