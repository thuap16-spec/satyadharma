<?php

namespace App\Controllers;
use App\Models\SimpananModel;
use App\Models\ArusKasModel;
use App\Models\AlokasiShuModel;

class Shu extends BaseController
{
    protected $simpananModel;
    protected $arusKasModel;

    public function __construct()
    {
        $this->simpananModel = new SimpananModel();
        $this->arusKasModel = new ArusKasModel();
    }

    public function index()
    {
        $role = session()->get('role');
        $id_anggota = session()->get('id_anggota');

        // KATEGORI PENGECUALIAN (Filter Akuntansi SAK ETAP)
        // Kita keluarkan transaksi Arus Kas yang sifatnya "Modal/Piutang", bukan "Laba/Rugi"
        $kecualiMasuk = ['Simpanan Masuk', 'Pengembalian Pokok Pinjaman', 'Koreksi Kas Masuk (Pembalik)'];
        $kecualiKeluar = ['Pencairan Pinjaman', 'Penarikan Simpanan', 'Koreksi Kas Keluar (Pembalik)'];

        // =======================================================
        // LOGIKA KHUSUS ANGGOTA (Tampilan Mobile & Estimasi SHU)
        // =======================================================
        if ($role == 'Anggota') {
            
            // 1. Ambil Total Simpanan Anggota (KECUALI Sukarela)
            $querySimpananAnggota = $this->simpananModel
                ->selectSum('nominal')
                ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
                ->where('simpanan.id_anggota', $id_anggota)
                ->where('jenis_simpanan.nama_simpanan !=', 'Simpanan Sukarela') 
                ->first();
            $totalKekayaanAnggota = $querySimpananAnggota['nominal'] ?? 0;

            // 2. Ambil Total Simpanan SELURUH Anggota Koperasi (KECUALI Sukarela)
            $querySimpananKoperasi = $this->simpananModel
                ->selectSum('nominal')
                ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
                ->where('jenis_simpanan.nama_simpanan !=', 'Simpanan Sukarela')
                ->first();
            $totalKekayaanKoperasi = $querySimpananKoperasi['nominal'] ?? 0;

            // 3. Menghitung SHU Koperasi Real-Time (Akuntansi Sempurna)
            $tahunIni = date('Y');

            $pendapatan = $this->arusKasModel->selectSum('nominal')
                ->where('jenis_kas', 'Masuk')
                ->whereNotIn('kategori', $kecualiMasuk) // <--- FILTER DITERAPKAN
                ->where('YEAR(tanggal)', $tahunIni)
                ->first()['nominal'] ?? 0;

            $pengeluaran = $this->arusKasModel->selectSum('nominal')
                ->where('jenis_kas', 'Keluar')
                ->whereNotIn('kategori', $kecualiKeluar) // <--- FILTER DITERAPKAN
                ->where('YEAR(tanggal)', $tahunIni)
                ->first()['nominal'] ?? 0;

            $totalShuKoperasiSatuTahun = $pendapatan - $pengeluaran;
            if ($totalShuKoperasiSatuTahun < 0) $totalShuKoperasiSatuTahun = 0; 

            // =========================================================================
            // 4. EKSEKUSI RUMUS SHU DINAMIS BERSUMBER DARI DATABASE (AD/ART)
            // =========================================================================
            $alokasiModel = new AlokasiShuModel();
            $db = \Config\Database::connect(); // Panggil DB untuk query manual
            
            // --- A. JASA MODAL (SIMPANAN) ---
            $dataJasaModal = $alokasiModel->where('nama_alokasi', 'Jasa Modal (Simpanan)')->first();
            $persenJasaModal = ($dataJasaModal) ? ($dataJasaModal['persentase'] / 100) : 0.20; 
            
            $alokasiJasaModal = $totalShuKoperasiSatuTahun * $persenJasaModal; 

            $estimasiShuModal = 0;
            if ($totalKekayaanKoperasi > 0) {
                $estimasiShuModal = ($totalKekayaanAnggota / $totalKekayaanKoperasi) * $alokasiJasaModal;
            }

            // --- B. JASA ANGGOTA (PARTISIPASI PINJAMAN) ---
            $dataJasaAnggota = $alokasiModel->where('nama_alokasi', 'Jasa Anggota (Pinjaman)')->first();
            $persenJasaAnggota = ($dataJasaAnggota) ? ($dataJasaAnggota['persentase'] / 100) : 0.25;
            $alokasiJasaAnggota = $totalShuKoperasiSatuTahun * $persenJasaAnggota;

            // Cari Total Bunga Seluruh Koperasi (Tahun Ini)
            $queryBungaKoperasi = $db->table('angsuran')
                ->select('SUM(angsuran.jumlah_bayar - pinjaman.angsuran_pokok) as total_bunga')
                ->join('pinjaman', 'pinjaman.id_pinjaman = angsuran.id_pinjaman')
                ->where('YEAR(angsuran.tanggal_bayar)', $tahunIni)
                ->get()->getRow()->total_bunga ?? 0;

            // Cari Total Bunga Pribadi Anggota yang Login (Tahun Ini)
            $queryBungaAnggota = $db->table('angsuran')
                ->select('SUM(angsuran.jumlah_bayar - pinjaman.angsuran_pokok) as total_bunga')
                ->join('pinjaman', 'pinjaman.id_pinjaman = angsuran.id_pinjaman')
                ->where('pinjaman.id_anggota', $id_anggota)
                ->where('YEAR(angsuran.tanggal_bayar)', $tahunIni)
                ->get()->getRow()->total_bunga ?? 0;

            // Rumus Proporsional Jasa Anggota
            $estimasiShuPinjaman = 0; 
            if ($queryBungaKoperasi > 0) {
                $estimasiShuPinjaman = ($queryBungaAnggota / $queryBungaKoperasi) * $alokasiJasaAnggota;
            }
            
            // TOTAL ESTIMASI SHU BERSIH YANG AKAN DITERIMA ANGGOTA
            $estimasiShuTotal = $estimasiShuModal + $estimasiShuPinjaman;

            $data = [
                'title'              => 'Informasi SHU Anda',
                'estimasi_shu_total' => $estimasiShuTotal,
                'shu_modal'          => $estimasiShuModal,
                'shu_pinjaman'       => $estimasiShuPinjaman,
                'total_shu_koperasi' => $totalShuKoperasiSatuTahun,
                'riwayat_shu'        => [] 
            ];

            return view('shu/index', $data);
        }

        // =======================================================
        // LOGIKA KHUSUS ADMIN (Laporan Pendapatan & Pengeluaran)
        // =======================================================
        else {
            $tahun_aktif = $this->request->getGet('tahun') ?? date('Y');

            $tahun_tersedia = $this->arusKasModel->select('YEAR(tanggal) as tahun')
                                   ->groupBy('YEAR(tanggal)')->orderBy('tahun', 'DESC')->findAll();

            $list_pendapatan = $this->arusKasModel->select('kategori, SUM(nominal) as total')
                                    ->where('jenis_kas', 'Masuk')
                                    ->whereNotIn('kategori', $kecualiMasuk) // <--- FILTER DITERAPKAN
                                    ->where('YEAR(tanggal)', $tahun_aktif)
                                    ->groupBy('kategori')->findAll();

            $list_pengeluaran = $this->arusKasModel->select('kategori, SUM(nominal) as total')
                                     ->where('jenis_kas', 'Keluar')
                                     ->whereNotIn('kategori', $kecualiKeluar) // <--- FILTER DITERAPKAN
                                     ->where('YEAR(tanggal)', $tahun_aktif)
                                     ->groupBy('kategori')->findAll();

            $data = [
                'title'            => 'Laporan SHU',
                'tahun_aktif'      => $tahun_aktif,
                'tahun_tersedia'   => $tahun_tersedia,
                'list_pendapatan'  => $list_pendapatan,
                'list_pengeluaran' => $list_pengeluaran
            ];

            return view('shu/index', $data);
        }
    }
}