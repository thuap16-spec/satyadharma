<?php

namespace App\Models;
use CodeIgniter\Model;

class JenisPinjamanModel extends Model
{
    protected $table      = 'jenis_pinjaman';
    protected $primaryKey = 'id_jenis_pinjaman';
    protected $returnType = 'array';
    
    protected $allowedFields = [
        'nama_pinjaman', 'bunga_persen', 'tipe_bunga', 'max_tenor', 
        'biaya_admin', 'biaya_provisi_persen', 'warna_badge', 'status_aktif'
    ];
}