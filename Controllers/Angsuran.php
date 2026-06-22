<?php

namespace App\Controllers;
use App\Models\PinjamanModel;
use App\Models\AnggotaModel;
use App\Models\JenisPinjamanModel;
use App\Models\AngsuranModel;
use App\Models\ArusKasModel;

class Angsuran extends BaseController
{
    protected $pinjamanModel;
    protected $anggotaModel;
    protected $jenisPinjamanModel;
    protected $angsuranModel;
    protected $arusKasModel;

    public function __construct()
    {
        $this->pinjamanModel = new PinjamanModel();
        $this->anggotaModel = new AnggotaModel();
        $this->jenisPinjamanModel = new JenisPinjamanModel();
        $this->angsuranModel = new AngsuranModel();
        $this->arusKasModel = new ArusKasModel();
    }

    // 1. Menampilkan Daftar Anggota yang Memiliki Pinjaman AKTIF
    public function index()
    {
        $role = session()->get('role');
        $id_anggota = session()->get('id_anggota');

        // Setup query builder dasar
        $queryPinjamanAktif = $this->pinjamanModel
            ->select('pinjaman.*, anggota.nama_anggota, anggota.nik, jenis_pinjaman.nama_pinjaman, jenis_pinjaman.warna_badge')
            ->join('anggota', 'anggota.id_anggota = pinjaman.id_anggota')
            ->join('jenis_pinjaman', 'jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman')
            ->where('pinjaman.status_pinjaman', 'Aktif'); // HANYA YANG AKTIF

        if ($role == 'Anggota') {
            $queryPinjamanAktif->where('pinjaman.id_anggota', $id_anggota);
        }
// --------------------------

        $data = [
            'title' => 'Daftar Tagihan Angsuran',
            'pinjaman_aktif' => $queryPinjamanAktif->orderBy('pinjaman.tanggal_pengajuan', 'ASC')->findAll()
        ];
        
        return view('angsuran/index', $data);
    }
    
    // 2. Menampilkan Halaman Loket Pembayaran (Kalkulator Bunga Berjalan)
    public function bayar($id_pinjaman)
    {
        // Cari data pinjaman beserta nama anggotanya
        $pinjaman = $this->pinjamanModel
            ->select('pinjaman.*, anggota.nama_anggota, anggota.nik, jenis_pinjaman.nama_pinjaman')
            ->join('anggota', 'anggota.id_anggota = pinjaman.id_anggota')
            ->join('jenis_pinjaman', 'jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman')
            ->where('id_pinjaman', $id_pinjaman)
            ->first();

        // Jika pinjaman tidak ada atau sudah lunas/belum aktif, tendang kembali
        if (!$pinjaman || $pinjaman['status_pinjaman'] != 'Aktif') {
            session()->setFlashdata('error', 'Pinjaman tidak valid atau sudah Lunas.');
            return redirect()->to('/angsuran');
        }

        // Ambil riwayat pembayaran sebelumnya
        $riwayat = $this->angsuranModel->where('id_pinjaman', $id_pinjaman)->orderBy('angsuran_ke', 'ASC')->findAll();
        
        // --- A. HITUNG SISA POKOK & TANGGAL TERAKHIR BAYAR ---
        $totalPokokTerbayar = 0;
        $tanggalTerakhirHitung = $pinjaman['tanggal_pencairan']; // Argo bawaan mulai dari tanggal cair

        foreach($riwayat as $r) {
            $totalPokokTerbayar += $r['bayar_pokok']; // Hanya hitung uang pokok yang sudah disetor
            $tanggalTerakhirHitung = $r['tanggal_bayar']; // Update titik argo ke pembayaran terakhir
        }
        
        // Modal koperasi yang masih nyangkut di anggota
        $sisaPokok = $pinjaman['nominal_pinjaman'] - $totalPokokTerbayar;
        $angsuranKe = count($riwayat) + 1;
        
        // --- B. HITUNG SELISIH BULAN TERLENGKAP ---
        $tanggalHariIni = date('Y-m-d');
        $tsTerakhir = strtotime($tanggalTerakhirHitung);
        $tsSekarang = strtotime($tanggalHariIni);
        
        $tahun = date('Y', $tsSekarang) - date('Y', $tsTerakhir);
        $bulan = date('m', $tsSekarang) - date('m', $tsTerakhir);
        $selisihBulan = ($tahun * 12) + $bulan;

        // Jika bayar di bulan yang sama, tetap dihitung 1 kali bunga (bunga berjalan bulan ini)
        if ($selisihBulan <= 0) {
            $selisihBulan = 1; 
        }

        // --- C. KALKULASI TAGIHAN DINAMIS ---
        // 1. Tagihan Bunga = Sisa Pokok x Persen Bunga x Jumlah Bulan Tertunggak
        $bungaBerjalan = $sisaPokok * ($pinjaman['bunga_persen'] / 100) * $selisihBulan;

        // 2. Tagihan Pokok
        $tagihanPokokBulanIni = $pinjaman['angsuran_pokok'];
        if ($sisaPokok < $tagihanPokokBulanIni) {
            $tagihanPokokBulanIni = $sisaPokok; // Jika cicilan terakhir, pokok menyesuaikan sisa hutang
        }

        $totalTagihanBulanIni = $tagihanPokokBulanIni + $bungaBerjalan;

        $data = [
            'title'             => 'Loket Pembayaran Angsuran',
            'pinjaman'          => $pinjaman,
            'riwayat'           => $riwayat,
            'sisa_pokok'        => $sisaPokok,
            'angsuran_ke'       => $angsuranKe,
            'selisih_bulan'     => $selisihBulan,
            'tagihan_pokok'     => round($tagihanPokokBulanIni, 2),
            'tagihan_bunga'     => round($bungaBerjalan, 2),
            'tagihan_bulan_ini' => round($totalTagihanBulanIni, 2) 
        ];

        return view('angsuran/bayar', $data);
    }

    // 3. Menyimpan Setoran, Memecah Jurnal Kas (Pokok & Bunga), dan Logika Auto-Lunas
    public function save()
    {
        if (session()->get('role') == 'Pengurus') {
            return redirect()->to('/angsuran')->with('error', 'Akses Ditolak! Pengurus tidak diizinkan menginput angsuran.');
        }
        $idPinjaman = $this->request->getPost('id_pinjaman');
        $angsuranKe = $this->request->getPost('angsuran_ke');
        $tanggalBayar = $this->request->getPost('tanggal_bayar');
        
        // 1. Hilangkan titik (sebagai pemisah ribuan)
        $jumlahBayar = str_replace('.', '', $this->request->getPost('jumlah_bayar'));
        $denda = str_replace('.', '', $this->request->getPost('denda'));
        
        // 2. Ubah Koma menjadi Titik (agar dibaca sebagai desimal oleh PHP & MySQL)
        $jumlahBayar = (float) str_replace(',', '.', $jumlahBayar);
        $denda = (empty($denda)) ? 0 : (float) str_replace(',', '.', $denda);
        
        $idPetugas = session()->get('id_anggota') ?? 3;

        $pinjaman = $this->pinjamanModel->find($idPinjaman);
        $peminjam = $this->anggotaModel->find($pinjaman['id_anggota']);
        $namaPeminjam = $peminjam['nama_anggota'] ?? 'Anggota';

        // --- A. RE-KALKULASI DI BACKEND (Mencegah Hack/Inspeksi HTML) ---
        $riwayatSebelumnya = $this->angsuranModel->where('id_pinjaman', $idPinjaman)->orderBy('tanggal_bayar', 'ASC')->findAll();
        
        $totalPokokTerbayar = 0;
        $tanggalTerakhirHitung = $pinjaman['tanggal_pencairan']; 
        foreach($riwayatSebelumnya as $rs) {
            $totalPokokTerbayar += $rs['bayar_pokok'];
            $tanggalTerakhirHitung = $rs['tanggal_bayar'];
        }
        $sisaPokok = $pinjaman['nominal_pinjaman'] - $totalPokokTerbayar;
        
        $tsTerakhir = strtotime($tanggalTerakhirHitung);
        $tsSekarang = strtotime($tanggalBayar);
        $tahun = date('Y', $tsSekarang) - date('Y', $tsTerakhir);
        $bulan = date('m', $tsSekarang) - date('m', $tsTerakhir);
        $selisihBulan = ($tahun * 12) + $bulan;
        if ($selisihBulan <= 0) { $selisihBulan = 1; }

        $bungaBerjalan = round($sisaPokok * ($pinjaman['bunga_persen'] / 100) * $selisihBulan, 2);

        // --- B. PEMECAHAN SETORAN (Aturan Akuntansi: Bunga dibayar duluan) ---
        $bayarBunga = ($jumlahBayar >= $bungaBerjalan) ? $bungaBerjalan : $jumlahBayar;
        $bayarPokok = $jumlahBayar - $bayarBunga;

        // Blokir jika setoran melebihi Sisa Pokok + Bunga (Beri toleransi desimal 0.01)
        if ($bayarPokok > ($sisaPokok + 0.01)) {
            session()->setFlashdata('error', 'Transaksi Ditolak: Nominal pembayaran melebihi total sisa tagihan saat ini.');
            return redirect()->to('/angsuran/bayar/' . $idPinjaman);
        }

        // --- C. SIMPAN KE TABEL ANGSURAN ---
        $this->angsuranModel->save([
            'id_pinjaman'   => $idPinjaman,
            'angsuran_ke'   => $angsuranKe,
            'tanggal_bayar' => $tanggalBayar,
            'jumlah_bayar'  => $jumlahBayar,
            'bayar_pokok'   => round($bayarPokok, 2), // Pastikan data masuk presisi
            'bayar_bunga'   => round($bayarBunga, 2), // Pastikan data masuk presisi
            'denda'         => $denda,
            'id_petugas'    => $idPetugas
        ]);

        // --- D. OTOMATISASI JURNAL BUKU KAS ---
        $kategoriBunga = ($pinjaman['id_jenis_pinjaman'] == 1) ? 'Bunga Pinjaman Biasa' : 'Bunga Pinjaman Insidentil';

        if ($bayarPokok > 0) {
            $this->arusKasModel->save([
                'tanggal'    => $tanggalBayar,
                'jenis_kas'  => 'Masuk',
                'kategori'   => 'Pengembalian Pokok Pinjaman',
                'nominal'    => $bayarPokok,
                'keterangan' => 'Pokok Angsuran ke-' . $angsuranKe . ' a.n. ' . $namaPeminjam,
                'id_petugas' => $idPetugas
            ]);
        }
        if ($bayarBunga > 0) {
            $this->arusKasModel->save([
                'tanggal'    => $tanggalBayar,
                'jenis_kas'  => 'Masuk',
                'kategori'   => $kategoriBunga,
                'nominal'    => $bayarBunga,
                'keterangan' => 'Bunga Angsuran ke-' . $angsuranKe . ' a.n. ' . $namaPeminjam,
                'id_petugas' => $idPetugas
            ]);
        }
        if ($denda > 0) {
            $this->arusKasModel->save([
                'tanggal'    => $tanggalBayar,
                'jenis_kas'  => 'Masuk',
                'kategori'   => 'Pendapatan Denda Pinjaman',
                'nominal'    => $denda,
                'keterangan' => 'Denda Angsuran ke-' . $angsuranKe . ' a.n. ' . $namaPeminjam,
                'id_petugas' => $idPetugas
            ]);
        }

        // --- E. LOGIKA AUTO-LUNAS BERDASARKAN SISA POKOK ---
        // 2. KUNCI PEMBULATAN SISA POKOK TERBARU
        $sisaPokokTerbaru = round($sisaPokok - $bayarPokok, 2);
        
        // 3. GUNAKAN TOLERANSI DESIMAL (0.01) UNTUK MENGATASI BUG FLOATING POINT
        // Jika sisa pokok <= Rp 0,01 (satu sen), maka anggap sudah Lunas sempurna.
        if ($sisaPokokTerbaru <= 0.01) {
            $this->pinjamanModel->save([
                'id_pinjaman'     => $idPinjaman,
                'status_pinjaman' => 'Lunas'
            ]);
            
            session()->setFlashdata('pesan', 'Luar Biasa! Pembayaran terakhir berhasil. Pinjaman anggota ini telah dinyatakan LUNAS sepenuhnya.');
            return redirect()->to('/angsuran');
        }

        session()->setFlashdata('pesan', 'Pembayaran angsuran ke-' . $angsuranKe . ' a.n. ' . $namaPeminjam . ' berhasil dicatat.');
        return redirect()->to('/angsuran/bayar/' . $idPinjaman);
    }
    
    // 4. Mencetak Kwitansi / Struk Pembayaran
    public function cetak_kwitansi($id_angsuran)
    {
        // Tarik data angsuran beserta detail pinjaman dan nama petugas
        $angsuran = $this->angsuranModel
            ->select('angsuran.*, pinjaman.nominal_pinjaman, pinjaman.total_harus_dibayar, anggota.nama_anggota, anggota.nik, jenis_pinjaman.nama_pinjaman, petugas.nama_anggota as nama_petugas')
            ->join('pinjaman', 'pinjaman.id_pinjaman = angsuran.id_pinjaman')
            ->join('anggota', 'anggota.id_anggota = pinjaman.id_anggota')
            ->join('jenis_pinjaman', 'jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman')
            ->join('anggota as petugas', 'petugas.id_anggota = angsuran.id_petugas', 'left')
            ->where('id_angsuran', $id_angsuran)
            ->first();

        if (!$angsuran) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data transaksi tidak ditemukan');
        }

        // Kalkulasi Sisa Hutang SETELAH pembayaran ini dilakukan
        $riwayat = $this->angsuranModel
            ->where('id_pinjaman', $angsuran['id_pinjaman'])
            ->where('id_angsuran <=', $id_angsuran) // Hanya hitung pembayaran sampai titik ini
            ->findAll();
            
        $totalTerbayar = 0;
        foreach($riwayat as $r) {
            $totalTerbayar += $r['jumlah_bayar'];
        }
        $sisaHutang = $angsuran['total_harus_dibayar'] - $totalTerbayar;

        $data = [
            'title'       => 'Kwitansi Angsuran - ' . $angsuran['nama_anggota'],
            'angsuran'    => $angsuran,
            'sisa_hutang' => $sisaHutang
        ];

        return view('angsuran/cetak_kwitansi', $data);
    }
    
    // Membatalkan (Menghapus) Transaksi Angsuran beserta Jurnal Kas-nya
    public function delete($id_angsuran)
    {
        if (session()->get('role') != 'Administrator') {
            return redirect()->back()->with('error', 'Hanya Administrator yang boleh membatalkan transaksi.');
        }
        $angsuran = $this->angsuranModel->find($id_angsuran);
        if (!$angsuran) {
            session()->setFlashdata('error', 'Data angsuran tidak ditemukan.');
            return redirect()->back();
        }

        $idPinjaman = $angsuran['id_pinjaman'];
        $pinjaman = $this->pinjamanModel->find($idPinjaman);
        $peminjam = $this->anggotaModel->find($pinjaman['id_anggota']);
        $namaPeminjam = $peminjam['nama_anggota'];

        $db = \Config\Database::connect();

        // 1. EFEK DOMINO 1: Hapus Jurnal di Buku Kas (Arus Kas)
        // Kita melacak baris kas menggunakan pola 'Keterangan' dan 'Tanggal' yang dibuat saat proses save()
        $polaKeterangan = 'Angsuran ke-' . $angsuran['angsuran_ke'] . ' a.n. ' . $namaPeminjam;
        
        $db->table('arus_kas')
           ->like('keterangan', $polaKeterangan)
           ->where('tanggal', $angsuran['tanggal_bayar'])
           ->delete();

        // 2. HAPUS DATA ANGSURAN UTAMA
        $this->angsuranModel->delete($id_angsuran);

        // 3. EFEK DOMINO 2: Kembalikan Status Pinjaman jika sebelumnya sudah "Lunas"
        if ($pinjaman['status_pinjaman'] == 'Lunas') {
            $this->pinjamanModel->save([
                'id_pinjaman'     => $idPinjaman,
                'status_pinjaman' => 'Aktif'
            ]);
        }

        session()->setFlashdata('pesan', 'Transaksi angsuran ke-' . $angsuran['angsuran_ke'] . ' berhasil DIBATALKAN. Jurnal kas otomatis disesuaikan.');
        return redirect()->to('/angsuran/bayar/' . $idPinjaman);
    }
    
}