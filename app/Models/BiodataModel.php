<?php

namespace App\Models;

use CodeIgniter\Model;

class BiodataModel extends Model
{
    protected $table = 'biodata';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'nama_lengkap',
        'tanggal_lahir',
        'tempat_lahir',
        'email',
        'telepon',
        'alamat',
        'tentang_saya',
        'foto_profil',
        'linkedin',
        'github',
        'website'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    protected $deletedField = '';
    
    public function getBiodataWithRelations($id = 1)
    {
        return $this->find($id);
    }
}
