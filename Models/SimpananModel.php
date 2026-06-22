<?php

namespace App\Models;
use CodeIgniter\Model;

class SimpananModel extends Model
{
    protected $table            = 'simpanan';
    protected $primaryKey       = 'id_simpanan';
    // Menambahkan periode_bulan dan periode_tahun ke dalam allowed fields
    protected $allowedFields    = ['id_anggota', 'id_jenis_simpanan', 'tanggal_transaksi', 'periode_bulan', 'periode_tahun', 'jenis_transaksi', 'nominal', 'keterangan', 'id_petugas'];

    public function getSimpananLengkap()
    {
        return $this->db->table('simpanan')
            ->select('simpanan.*, anggota.nama_anggota, anggota.nik, jenis_simpanan.nama_simpanan, jenis_simpanan.warna_badge, petugas.nama_anggota as nama_petugas')
            ->join('anggota', 'anggota.id_anggota = simpanan.id_anggota')
            ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
            ->join('anggota as petugas', 'petugas.id_anggota = simpanan.id_petugas', 'left')
            ->orderBy('simpanan.tanggal_transaksi', 'DESC')
            ->orderBy('simpanan.id_simpanan', 'DESC')
            ->get()->getResultArray();
    }

    public function getSimpananById($id)
    {
        return $this->db->table('simpanan')
            ->select('simpanan.*, anggota.nama_anggota, anggota.nik, jenis_simpanan.nama_simpanan, jenis_simpanan.warna_badge, petugas.nama_anggota as nama_petugas')
            ->join('anggota', 'anggota.id_anggota = simpanan.id_anggota')
            ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
            ->join('anggota as petugas', 'petugas.id_anggota = simpanan.id_petugas', 'left')
            ->where('simpanan.id_simpanan', $id)
            ->get()->getRowArray();
    }

    // Menambahkan parameter $jenis dan $id_anggota pada fungsi filter
    public function getSimpananFilter($bulan = '', $tahun = '', $sekolah = '', $jenis = '', $id_anggota = null)
    {
        $builder = $this->db->table($this->table)
            ->join('anggota', 'anggota.id_anggota = simpanan.id_anggota')
            ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
            ->select('simpanan.*, anggota.nama_anggota, anggota.nik, anggota.nama_sekolah, jenis_simpanan.nama_simpanan, jenis_simpanan.warna_badge, petugas.nama_anggota as nama_petugas')
            ->join('anggota as petugas', 'petugas.id_anggota = simpanan.id_petugas', 'left');

        // =======================================================
        // LOGIKA PRIVASI (Memfilter berdasarkan anggota yang login)
        // =======================================================
        if ($id_anggota != null) {
            $builder->where('simpanan.id_anggota', $id_anggota);
        }

        // LOGIKA FILTER HIBRIDA: 
        // 1. Cari berdasarkan 'Periode Alokasi' (Untuk Wajib/Sukarela)
        // 2. Jika Periodenya KOSONG (NULL), cari berdasarkan 'Tanggal Bayar' (Untuk Simpanan Pokok)
        
        if ($bulan != '') {
            $builder->where("(simpanan.periode_bulan = '$bulan' OR (simpanan.periode_bulan IS NULL AND MONTH(simpanan.tanggal_transaksi) = '$bulan'))");
        }
        
        if ($tahun != '') {
            $builder->where("(simpanan.periode_tahun = '$tahun' OR (simpanan.periode_tahun IS NULL AND YEAR(simpanan.tanggal_transaksi) = '$tahun'))");
        }

        if ($sekolah != '') {
            $builder->where('anggota.nama_sekolah', $sekolah);
        }
        if ($jenis != '') {
            $builder->where('simpanan.id_jenis_simpanan', $jenis);
        }

        return $builder->orderBy('simpanan.tanggal_transaksi', 'DESC')
                       ->orderBy('simpanan.id_simpanan', 'DESC')
                       ->get()->getResultArray();
    }

    // Menghitung anggota yang SUDAH bayar simpanan pokok (1x seumur hidup)
    public function getAnggotaSudahPokok()
    {
        return $this->db->table($this->table)
            ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
            ->select('simpanan.id_anggota')
            // PENCARIAN CERDAS: Cari semua transaksi yang nama simpanannya mengandung kata "Pokok"
            ->like('jenis_simpanan.nama_simpanan', 'Pokok') 
            ->groupBy('simpanan.id_anggota')
            ->get()->getResultArray();
    }

    // Menghitung anggota yang SUDAH bayar simpanan wajib pada periode tertentu
    public function getAnggotaSudahWajib($bulan, $tahun)
    {
        return $this->db->table($this->table)
            ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
            ->select('simpanan.id_anggota')
            ->where('simpanan.periode_bulan', $bulan)
            ->where('simpanan.periode_tahun', $tahun)
            // PENCARIAN CERDAS: Cari semua transaksi yang nama simpanannya mengandung kata "Wajib"
            ->like('jenis_simpanan.nama_simpanan', 'Wajib') 
            ->groupBy('simpanan.id_anggota')
            ->get()->getResultArray();
    }
}