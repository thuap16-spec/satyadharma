<?php

namespace App\Models;
use CodeIgniter\Model;

class ArusKasModel extends Model
{
    protected $table      = 'arus_kas';
    protected $primaryKey = 'id_kas';
    protected $returnType = 'array';
    
    // Membuka gembok keamanan untuk kolom-kolom kas
    protected $allowedFields = [
        'tanggal', 'jenis_kas', 'kategori', 'nominal', 'keterangan', 'id_petugas'
    ];
}