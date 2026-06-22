<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';
    protected $returnType       = 'array';
    
    // Kolom yang diizinkan untuk dibaca/diisi
    protected $allowedFields    = ['username', 'password', 'nama_lengkap', 'role'];
    
    // Pengaturan otomatisasi waktu (opsional tapi disarankan)
    protected $useTimestamps    = true; 
    protected $createdField     = 'created_at';
    protected $updatedField     = ''; 
}