<?php

namespace App\Models;
use CodeIgniter\Model;

class AngsuranModel extends Model
{
    protected $table      = 'angsuran';
    protected $primaryKey = 'id_angsuran';
    protected $returnType = 'array';
    
    // Buka gembok keamanan untuk kolom-kolom ini
    protected $allowedFields = [
        'id_pinjaman', 'angsuran_ke', 'tanggal_bayar', 
        'jumlah_bayar', 'bayar_pokok', 'bayar_bunga', 'denda', 'id_petugas'
    ];
}