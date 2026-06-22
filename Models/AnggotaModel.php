<?php

namespace App\Models;
use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table            = 'anggota';
    protected $primaryKey       = 'id_anggota';
    protected $returnType       = 'array';
    
    // NIK dan nama_sekolah sudah ditambahkan ke daftar ini
    protected $allowedFields    = [
        'nik', 'nip', 'nama_anggota', 'nama_sekolah', 'jabatan', 'role', 'password', 'foto',
        'jenis_kelamin', 'no_hp', 'alamat', 'status_aktif', 'tanggal_bergabung'
    ];
}