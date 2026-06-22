<?php

namespace App\Models;
use CodeIgniter\Model;

class PinjamanModel extends Model
{
    protected $table      = 'pinjaman';
    protected $primaryKey = 'id_pinjaman';
    protected $returnType = 'array';
    
    protected $allowedFields = [
        'id_anggota', 'id_jenis_pinjaman', 'tanggal_pengajuan', 'tanggal_pencairan', 'nominal_pinjaman', 
        'lama_tenor', 'bunga_persen', 'tipe_bunga', 'biaya_admin', 'biaya_provisi_persen', 
        'potongan_pencairan', 'pencairan_bersih', 'angsuran_pokok', 
        'total_harus_dibayar', 'keterangan', 'status_pinjaman', 'id_petugas'
    ];
}