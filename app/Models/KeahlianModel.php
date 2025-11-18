<?php

namespace App\Models;

use CodeIgniter\Model;

class KeahlianModel extends Model
{
    protected $table = 'keahlian';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'biodata_id',
        'kategori',
        'nama_skill',
        'tingkat',
        'persentase',
        'urutan'
    ];
    
    public function getKeahlianByBiodata($biodata_id = 1)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->orderBy('urutan', 'ASC')
                    ->findAll();
    }
    
    public function getKeahlianByKategori($biodata_id = 1)
    {
        $keahlian = $this->where('biodata_id', $biodata_id)
                         ->orderBy('urutan', 'ASC')
                         ->findAll();
        
        $grouped = [];
        foreach ($keahlian as $skill) {
            $kategori = $skill['kategori'] ?? 'Lainnya';
            if (!isset($grouped[$kategori])) {
                $grouped[$kategori] = [];
            }
            $grouped[$kategori][] = $skill;
        }
        
        return $grouped;
    }
}
