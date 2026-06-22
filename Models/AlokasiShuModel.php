<?php

namespace App\Models;
use CodeIgniter\Model;

class AlokasiShuModel extends Model
{
    protected $table      = 'alokasi_shu';
    protected $primaryKey = 'id_alokasi';
    protected $returnType = 'array';
    
    protected $allowedFields = ['nama_alokasi', 'persentase'];
}