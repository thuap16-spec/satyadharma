<?php

namespace App\Models;
use CodeIgniter\Model;

class KategoriKasModel extends Model
{
    protected $table      = 'kategori_kas';
    protected $primaryKey = 'id_kategori';
    protected $returnType = 'array';
    
    protected $allowedFields = ['nama_kategori', 'jenis_kas'];
}