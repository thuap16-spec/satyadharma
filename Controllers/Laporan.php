<?php

namespace App\Controllers;
use App\Models\ArusKasModel;

class Laporan extends BaseController
{
    protected $arusKasModel;

    public function __construct()
    {
        $this->arusKasModel = new ArusKasModel();
    }

    // Menampilkan Halaman Laporan SHU (Sisa Hasil Usaha)
    public function shu()
    {
        // 1. Tangkap Tahun dari Dropdown Filter
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $db = \Config\Database::connect();

        // 2. KATEGORI PENGECUALIAN (Filter Akuntansi SAK ETAP)
        $kecualiMasuk = ['Simpanan Masuk', 'Pengembalian Pokok Pinjaman', 'Koreksi Kas Masuk (Pembalik)'];
        $kecualiKeluar = ['Pencairan Pinjaman', 'Penarikan Simpanan', 'Koreksi Kas Keluar (Pembalik)'];

        // 3. Tarik & Jumlahkan Seluruh Pendapatan (Kas Masuk)
        $queryPendapatan = $db->table('arus_kas')
            ->select('kategori, SUM(nominal) as total')
            ->where('jenis_kas', 'Masuk')
            ->where('YEAR(tanggal)', $tahun)
            ->whereNotIn('kategori', $kecualiMasuk)
            ->groupBy('kategori')
            ->get()->getResultArray();

        // 4. Tarik & Jumlahkan Seluruh Beban (Kas Keluar)
        $queryPengeluaran = $db->table('arus_kas')
            ->select('kategori, SUM(nominal) as total')
            ->where('jenis_kas', 'Keluar')
            ->where('YEAR(tanggal)', $tahun)
            ->whereNotIn('kategori', $kecualiKeluar)
            ->groupBy('kategori')
            ->get()->getResultArray();

        // 5. HITUNG LABA BERSIH (Untuk dikalikan dengan persentase alokasi)
        $totalPendapatan = 0;
        foreach($queryPendapatan as $p) { $totalPendapatan += $p['total']; }
        
        $totalPengeluaran = 0;
        foreach($queryPengeluaran as $p) { $totalPengeluaran += $p['total']; }
        
        $labaBersih = $totalPendapatan - $totalPengeluaran;
        if ($labaBersih < 0) $labaBersih = 0; // Cegah minus jika rugi

        // =========================================================
        // 6. AMBIL DATA MASTER ALOKASI SHU & HITUNG NOMINALNYA
        // =========================================================
        $alokasiShuDb = $db->table('alokasi_shu')->get()->getResultArray();
        $rincianAlokasi = [];
        
        foreach ($alokasiShuDb as $alokasi) {
            // Rumus: Laba Bersih x (Persentase / 100)
            $nominalAlokasi = $labaBersih * ($alokasi['persentase'] / 100);
            
            $rincianAlokasi[] = [
                'nama_alokasi' => $alokasi['nama_alokasi'],
                'persentase'   => $alokasi['persentase'],
                'nominal'      => $nominalAlokasi
            ];
        }

        // 7. Ambil Daftar Tahun yang Ada di Database
        $tahunTersedia = $db->table('arus_kas')
            ->select('YEAR(tanggal) as tahun')
            ->groupBy('YEAR(tanggal)')
            ->orderBy('tahun', 'DESC')
            ->get()->getResultArray();

        $data = [
            'title'            => 'Laporan Sisa Hasil Usaha (SHU)',
            'tahun_aktif'      => $tahun,
            'tahun_tersedia'   => $tahunTersedia,
            'list_pendapatan'  => $queryPendapatan,
            'list_pengeluaran' => $queryPengeluaran,
            'rincian_alokasi'  => $rincianAlokasi // <--- Data baru dikirim ke View
        ];

        return view('laporan/shu', $data);
    }
    
    // Menampilkan Halaman Laporan Modal dan Bidang Usaha
    public function modal_usaha()
    {
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $db = \Config\Database::connect();

        // 1. AMBIL DATA SIMPANAN (MODAL) - Akumulasi semua tahun sampai tahun terpilih
        $simpanan = $db->table('simpanan')
            ->select('jenis_simpanan.nama_simpanan, SUM(simpanan.nominal) as total')
            ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
            ->where('YEAR(simpanan.tanggal_transaksi) <=', $tahun) // <= artinya akumulasi dari awal berdiri
            ->groupBy('jenis_simpanan.id_jenis_simpanan')
            ->get()->getResultArray();

        // Pemisahan Otomatis Modal Sendiri dan Modal Tambahan
        $modalSendiri = [];
        $modalTambahan = [];
        
        foreach ($simpanan as $s) {
            $namaLower = strtolower($s['nama_simpanan']);
            // Jika mengandung kata "pokok" atau "wajib", masuk ke Modal Sendiri
            if (strpos($namaLower, 'pokok') !== false || strpos($namaLower, 'wajib') !== false) {
                $modalSendiri[] = $s;
            } else {
                $modalTambahan[] = $s; // Sisanya (Sukarela, Berjangka) masuk Modal Tambahan
            }
        }

        // 2. AMBIL DATA PINJAMAN (BIDANG USAHA)
        // Hanya menghitung pinjaman yang masih berstatus 'Aktif' (Belum Lunas)
        $pinjamanBerjalan = $db->table('pinjaman')
            ->select('jenis_pinjaman.nama_pinjaman, SUM(pinjaman.nominal_pinjaman) as total')
            ->join('jenis_pinjaman', 'jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman')
            ->where('pinjaman.status_pinjaman', 'Aktif')
            ->where('YEAR(pinjaman.tanggal_pengajuan) <=', $tahun)
            ->groupBy('jenis_pinjaman.id_jenis_pinjaman')
            ->get()->getResultArray();

        // 3. Ambil Daftar Tahun Tersedia
        $tahunTersedia = $db->table('arus_kas')
            ->select('YEAR(tanggal) as tahun')
            ->groupBy('YEAR(tanggal)')
            ->orderBy('tahun', 'DESC')
            ->get()->getResultArray();

        $data = [
            'title'            => 'Laporan Modal & Bidang Usaha',
            'tahun_aktif'      => $tahun,
            'tahun_tersedia'   => $tahunTersedia,
            'modal_sendiri'    => $modalSendiri,
            'modal_tambahan'   => $modalTambahan,
            'pinjaman_berjalan'=> $pinjamanBerjalan
        ];

        return view('laporan/modal_usaha', $data);
    }
    
    public function neraca()
    {
        // 1. Tangkap Tahun dari Dropdown (Default: Tahun Ini)
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $db = \Config\Database::connect();

        // ==========================================
        // 2. HITUNG AKTIVA (HARTA) AKUMULATIF S/D TAHUN INI
        // ==========================================
        // A. KAS & BANK 
        $totalMasuk  = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Masuk')->where('YEAR(tanggal) <=', $tahun)->get()->getRow()->nominal ?? 0;
        $totalKeluar = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Keluar')->where('YEAR(tanggal) <=', $tahun)->get()->getRow()->nominal ?? 0;
        $kasSistem   = $totalMasuk - $totalKeluar;

        // B. PIUTANG ANGGOTA 
        $totalPencairan = $db->table('pinjaman')->selectSum('nominal_pinjaman')->whereIn('status_pinjaman', ['Aktif', 'Lunas'])->where('YEAR(tanggal_pengajuan) <=', $tahun)->get()->getRow()->nominal_pinjaman ?? 0;
        $pokokKembali   = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Masuk')->like('kategori', 'Pengembalian Pokok')->where('YEAR(tanggal) <=', $tahun)->get()->getRow()->nominal ?? 0;
        $piutangAnggota = $totalPencairan - $pokokKembali;
        if ($piutangAnggota < 0) $piutangAnggota = 0; 

        $totalAktiva = $kasSistem + $piutangAnggota;

        // ==========================================
        // 3. HITUNG PASIVA (MODAL) AKUMULATIF S/D TAHUN INI
        // ==========================================
        // A. RINCIAN SIMPANAN
        $simpananRaw = $db->table('simpanan')
            ->select('jenis_simpanan.nama_simpanan, simpanan.jenis_transaksi, SUM(simpanan.nominal) as total')
            ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
            ->where('YEAR(simpanan.tanggal_transaksi) <=', $tahun)
            ->groupBy('simpanan.id_jenis_simpanan, simpanan.jenis_transaksi')
            ->get()->getResultArray();

        $rincianSimpanan = [];
        $totalSimpananBersih = 0;

        foreach ($simpananRaw as $row) {
            $nama = $row['nama_simpanan'];
            if (!isset($rincianSimpanan[$nama])) {
                $rincianSimpanan[$nama] = 0;
            }
            if ($row['jenis_transaksi'] == 'Setor') {
                $rincianSimpanan[$nama] += $row['total'];
                $totalSimpananBersih += $row['total'];
            } else {
                $rincianSimpanan[$nama] -= $row['total'];
                $totalSimpananBersih -= $row['total'];
            }
        }

        // B. SHU BERJALAN (Penyeimbang / Retained Earnings)
        $shuBerjalan = $totalAktiva - $totalSimpananBersih;
        $totalPasiva = $totalSimpananBersih + $shuBerjalan;

        // 4. Ambil Daftar Tahun Tersedia untuk Dropdown Filter
        $tahunTersedia = $db->table('arus_kas')
            ->select('YEAR(tanggal) as tahun')
            ->groupBy('YEAR(tanggal)')
            ->orderBy('tahun', 'DESC')
            ->get()->getResultArray();

        $data = [
            'title'           => 'Laporan Neraca Keuangan',
            'tahun_aktif'     => $tahun,
            'tahun_tersedia'  => $tahunTersedia,
            'kas'             => $kasSistem,
            'piutang'         => $piutangAnggota,
            'total_aktiva'    => $totalAktiva,
            'rincian_simpanan'=> $rincianSimpanan,
            'total_simpanan'  => $totalSimpananBersih,
            'shu_berjalan'    => $shuBerjalan,
            'total_pasiva'    => $totalPasiva
        ];

        return view('laporan/neraca', $data);
    }
    
    // =========================================================
    // LAPORAN PERUBAHAN EKUITAS (PERUBAHAN MODAL KOPERASI)
    // =========================================================
    public function perubahan_ekuitas()
    {
        $db = \Config\Database::connect();

        // 1. Ambil Rincian Pergerakan Simpanan (Modal Anggota)
        $simpananRaw = $db->table('simpanan')
            ->select('jenis_simpanan.nama_simpanan, simpanan.jenis_transaksi, SUM(simpanan.nominal) as total')
            ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
            ->groupBy('simpanan.id_jenis_simpanan, simpanan.jenis_transaksi')
            ->get()->getResultArray();

        $rincianEkuitas = [];
        $totalModalSimpanan = 0;

        // Pisahkan mana yang Setor (Penambahan Modal) dan Tarik (Pengurangan Modal)
        foreach ($simpananRaw as $row) {
            $nama = $row['nama_simpanan'];
            if (!isset($rincianEkuitas[$nama])) {
                $rincianEkuitas[$nama] = ['setor' => 0, 'tarik' => 0, 'bersih' => 0];
            }
            
            if ($row['jenis_transaksi'] == 'Setor') {
                $rincianEkuitas[$nama]['setor'] += $row['total'];
                $rincianEkuitas[$nama]['bersih'] += $row['total'];
                $totalModalSimpanan += $row['total'];
            } else {
                $rincianEkuitas[$nama]['tarik'] += $row['total'];
                $rincianEkuitas[$nama]['bersih'] -= $row['total'];
                $totalModalSimpanan -= $row['total'];
            }
        }

        // 2. Hitung SHU Berjalan (Wajib menggunakan rumus yang sama dengan Neraca agar Sinkron)
        $totalMasuk  = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Masuk')->get()->getRow()->nominal ?? 0;
        $totalKeluar = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Keluar')->get()->getRow()->nominal ?? 0;
        $kasSistem   = $totalMasuk - $totalKeluar;

        $totalPencairan = $db->table('pinjaman')->selectSum('nominal_pinjaman')->whereIn('status_pinjaman', ['Aktif', 'Lunas'])->get()->getRow()->nominal_pinjaman ?? 0;
        $pokokKembali   = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Masuk')->like('kategori', 'Pengembalian Pokok')->get()->getRow()->nominal ?? 0;
        $piutangAnggota = $totalPencairan - $pokokKembali;
        if ($piutangAnggota < 0) $piutangAnggota = 0;

        $totalAktiva = $kasSistem + $piutangAnggota;
        
        // Laba Bersih yang menambah Ekuitas
        $shuBerjalan = $totalAktiva - $totalModalSimpanan; 
        
        // Total Kekayaan Bersih Koperasi
        $totalEkuitasAkhir = $totalModalSimpanan + $shuBerjalan;

        $data = [
            'title'               => 'Laporan Perubahan Ekuitas',
            'rincian_ekuitas'     => $rincianEkuitas,
            'total_modal_simpanan'=> $totalModalSimpanan,
            'shu_berjalan'        => $shuBerjalan,
            'total_ekuitas_akhir' => $totalEkuitasAkhir
        ];

        return view('laporan/perubahan_ekuitas', $data);
    }
    
    // =========================================================
    // LAPORAN REKAP SHU PER ANGGOTA & CETAK SLIP MASSAL
    // =========================================================
    public function rekap_shu_anggota()
    {
        $db = \Config\Database::connect();
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        // 1. Hitung Laba Bersih Koperasi
        $kecualiMasuk = ['Simpanan Masuk', 'Pengembalian Pokok Pinjaman', 'Koreksi Kas Masuk (Pembalik)'];
        $kecualiKeluar = ['Pencairan Pinjaman', 'Penarikan Simpanan', 'Koreksi Kas Keluar (Pembalik)'];

        $pendapatan = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Masuk')->whereNotIn('kategori', $kecualiMasuk)->where('YEAR(tanggal)', $tahun)->get()->getRow()->nominal ?? 0;
        $pengeluaran = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Keluar')->whereNotIn('kategori', $kecualiKeluar)->where('YEAR(tanggal)', $tahun)->get()->getRow()->nominal ?? 0;
        $labaBersih = max(0, $pendapatan - $pengeluaran);

        // 2. Ambil Persentase Alokasi dari Database (atau default jika belum ada)
        $pModal = $db->table('alokasi_shu')->where('nama_alokasi', 'Jasa Modal (Simpanan)')->get()->getRow();
        $persenModal = $pModal ? ($pModal->persentase / 100) : 0.20;
        
        $pAnggota = $db->table('alokasi_shu')->where('nama_alokasi', 'Jasa Anggota (Pinjaman)')->get()->getRow();
        $persenAnggota = $pAnggota ? ($pAnggota->persentase / 100) : 0.25;

        $alokasiJasaModal = $labaBersih * $persenModal;

        // 3. PENGUMPULAN DATA PENYEBUT (Total Koperasi)
        // Total Simpanan Koperasi
        $simpananKoperasi = $db->table('simpanan')->selectSum('nominal')
            ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
            ->where('jenis_simpanan.nama_simpanan !=', 'Simpanan Sukarela')
            ->where('YEAR(simpanan.tanggal_transaksi) <=', $tahun)->get()->getRow()->nominal ?? 0;

        // Total Bunga Koperasi (Dari Angsuran)
        $bungaKoperasi = $db->table('angsuran')
            ->select('SUM(angsuran.jumlah_bayar - pinjaman.angsuran_pokok) as total_bunga')
            ->join('pinjaman', 'pinjaman.id_pinjaman = angsuran.id_pinjaman')
            ->where('YEAR(angsuran.tanggal_bayar)', $tahun)
            ->get()->getRow()->total_bunga ?? 0;

        // 4. HITUNG SHU DINAMIS TIAP ANGGOTA (Looping)
        $anggotaList = $db->table('anggota')->where('status_aktif', 'Aktif')->get()->getResultArray();
        $rekapShu = [];
        $totalShuDibagikan = 0;

        foreach ($anggotaList as $a) {
            // A. Cek Simpanan Individu
            $simpananIndividu = $db->table('simpanan')->selectSum('nominal')
                ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
                ->where('simpanan.id_anggota', $a['id_anggota'])
                ->where('jenis_simpanan.nama_simpanan !=', 'Simpanan Sukarela')
                ->where('YEAR(simpanan.tanggal_transaksi) <=', $tahun)->get()->getRow()->nominal ?? 0;

            // B. Cek Partisipasi Bunga Individu
            $bungaIndividu = $db->table('angsuran')
                ->select('SUM(angsuran.jumlah_bayar - pinjaman.angsuran_pokok) as total_bunga')
                ->join('pinjaman', 'pinjaman.id_pinjaman = angsuran.id_pinjaman')
                ->where('pinjaman.id_anggota', $a['id_anggota'])
                ->where('YEAR(angsuran.tanggal_bayar)', $tahun)
                ->get()->getRow()->total_bunga ?? 0;

            // Rumus Keadilan (Proporsional)
            $jasaModal = ($simpananKoperasi > 0) ? ($simpananIndividu / $simpananKoperasi) * ($labaBersih * $persenModal) : 0;
            $jasaAnggota = ($bungaKoperasi > 0) ? ($bungaIndividu / $bungaKoperasi) * ($labaBersih * $persenAnggota) : 0;
            
            $totalShuAnggota = $jasaModal + $jasaAnggota;
            
            $rekapShu[] = [
                'nama_anggota' => $a['nama_anggota'],
                'nip'          => $a['nip'],
                'simpanan'     => $simpananIndividu,
                'jasa_modal'   => $jasaModal,
                'jasa_anggota' => $jasaAnggota,
                'total_shu'    => $totalShuAnggota
            ];
            $totalShuDibagikan += $totalShuAnggota;
        }

        $tahunTersedia = $db->table('arus_kas')->select('YEAR(tanggal) as tahun')->groupBy('YEAR(tanggal)')->orderBy('tahun', 'DESC')->get()->getResultArray();

        $data = [
            'title'               => 'Rekap & Daftar Slip SHU',
            'tahun_aktif'         => $tahun,
            'tahun_tersedia'      => $tahunTersedia,
            'laba_bersih'         => $labaBersih,
            'total_shu_dibagikan' => $totalShuDibagikan,
            'rekap_shu'           => $rekapShu
        ];

        // LOGIKA PINTAR: Jika URL memiliki akhiran ?cetak=slip, langsung alihkan ke desain Kertas HVS
        if ($this->request->getGet('cetak') == 'slip') {
            return view('laporan/cetak_slip_shu', $data);
        }

        return view('laporan/shu_anggota', $data);
    }
    
}