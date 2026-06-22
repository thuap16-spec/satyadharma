<?php

namespace App\Models;
use CodeIgniter\Model;

class JenisSimpananModel extends Model
{
    protected $table      = 'jenis_simpanan';
    protected $primaryKey = 'id_jenis_simpanan';
    protected $returnType = 'array';
    
    // Kolom yang diizinkan untuk diisi/diambil
    protected $allowedFields = ['nama_simpanan', 'tahun_berlaku', 'peruntukan_jabatan', 'skema_simpanan', 'warna_badge', 'nominal_default'];
}