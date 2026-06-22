<?php

namespace App\Controllers;
use App\Models\PinjamanModel;
use App\Models\AnggotaModel;
use App\Models\JenisPinjamanModel;
use App\Models\ArusKasModel;

class Pinjaman extends BaseController
{
    protected $pinjamanModel;
    protected $anggotaModel;
    protected $jenisPinjamanModel;
    protected $arusKasModel;

    public function __construct()
    {
        $this->pinjamanModel = new PinjamanModel();
        $this->anggotaModel = new AnggotaModel();
        $this->jenisPinjamanModel = new JenisPinjamanModel();
        $this->arusKasModel = new ArusKasModel();
    }

    // 1. Menampilkan Halaman Dasbor Riwayat Pinjaman (Dibatasi berdasarkan Role)
    public function index()
    {
        $role = session()->get('role');
        $id_anggota = session()->get('id_anggota');

        // Setup dasar query builder
        $queryPinjaman = $this->pinjamanModel
            ->select('pinjaman.*, anggota.nama_anggota, anggota.nik, jenis_pinjaman.nama_pinjaman, jenis_pinjaman.warna_badge')
            ->join('anggota', 'anggota.id_anggota = pinjaman.id_anggota')
            ->join('jenis_pinjaman', 'jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman');

        // LOGIKA PERCABANGAN DATA:
        if ($role == 'Anggota') {
            // Jika yang login adalah Anggota, filter HANYA id_anggota miliknya saja
            $queryPinjaman->where('pinjaman.id_anggota', $id_anggota);
        }
        // Jika yang login Administrator/Pengurus, tidak perlu .where() agar semua data tampil

        $data = [
            'title' => 'Data Pengajuan & Pinjaman',
            // Eksekusi query (baik yang sudah difilter maupun tidak) dan urutkan
            'pinjaman' => $queryPinjaman->orderBy('pinjaman.id_pinjaman', 'DESC')->findAll()
        ];
        
        return view('pinjaman/index', $data);
    }

    // 2. Menampilkan Form Pengajuan & Kalkulator Pinjaman (Logika Gembok Nama)
    public function create()
    {
        $role = session()->get('role');
        $id_user = session()->get('id_anggota');

        // Jika Administrator, tampilkan semua anggota aktif. 
        // Jika Pengurus atau Anggota, hanya tampilkan nama dirinya sendiri.
        if ($role == 'Administrator') {
            $anggota = $this->anggotaModel->where('status_aktif', 'Aktif')->findAll();
        } else {
            $anggota = $this->anggotaModel->where('id_anggota', $id_user)->findAll();
        }

        $data = [
            'title' => 'Form Pengajuan Pinjaman',
            'anggota' => $anggota,
            'jenis_pinjaman' => $this->jenisPinjamanModel->where('status_aktif', 'Aktif')->findAll() 
        ];
        
        return view('pinjaman/create', $data);
    }

    // 3. Menangkap Data Pengajuan, Menghitung Ulang, & Menyimpan Snapshot
    public function save()
    {
        $role = session()->get('role');
        $id_user = session()->get('id_anggota');
        $idAnggota = $this->request->getPost('id_anggota');

        // PROTEKSI TAMBAHAN: Mencegah manipulasi ID di browser
        if ($role != 'Administrator' && $idAnggota != $id_user) {
            session()->setFlashdata('error', 'Akses Ilegal! Anda hanya boleh mengajukan untuk diri sendiri.');
            return redirect()->to('/pinjaman');
        }

        // Tangkap Inputan
        $idJenis = $this->request->getPost('id_jenis_pinjaman');
        $nominal = str_replace('.', '', $this->request->getPost('nominal_pinjaman'));
        $tenor = $this->request->getPost('lama_tenor');
        $idPetugas = $id_user ?? 3;

        // Validasi Dasar
        if ($nominal <= 0 || $tenor <= 0) {
            session()->setFlashdata('error', 'Nominal dan Tenor tidak boleh kosong atau nol!');
            return redirect()->back()->withInput();
        }

        // AMBIL SNAPSHOT MASTER JENIS PINJAMAN
        $jenis = $this->jenisPinjamanModel->find($idJenis);

        // KALKULASI ULANG DI BACKEND (Mencegah Hack/Manipulasi HTML)
        $admin = $jenis['biaya_admin'];
        $provisiPersen = $jenis['biaya_provisi_persen'];
        $nominalProvisi = ($nominal * $provisiPersen) / 100;
        
        $potonganPencairan = $admin + $nominalProvisi;
        $pencairanBersih = $nominal - $potonganPencairan;
        $angsuranPokok = $nominal / $tenor;

        // KALKULASI PROYEKSI TOTAL HARUS DIBAYAR (Pokok + Bunga)
        $totalBunga = 0;
        if ($jenis['tipe_bunga'] == 'Flat') {
            $bungaPerBulan = ($nominal * $jenis['bunga_persen']) / 100;
            $totalBunga = $bungaPerBulan * $tenor;
        } else {
            // Rumus Akuntansi untuk Total Bunga Menurun: (Pokok * PersenBunga) * (Tenor + 1) / 2
            $totalBunga = ($nominal * $jenis['bunga_persen'] / 100) * ($tenor + 1) / 2;
        }
        $totalHarusDibayar = $nominal + $totalBunga;

        // SIMPAN DATA TRANSAKSI & SNAPSHOT KE DATABASE
        $this->pinjamanModel->save([
            'id_anggota'           => $idAnggota,
            'id_jenis_pinjaman'    => $idJenis,
            'tanggal_pengajuan'    => $this->request->getPost('tanggal_pengajuan'),
            'nominal_pinjaman'     => $nominal,
            'lama_tenor'           => $tenor,
            
            // --- REKAMAN SNAPSHOT ATURAN KETIKA AKAD ---
            'bunga_persen'         => $jenis['bunga_persen'],
            'tipe_bunga'           => $jenis['tipe_bunga'],
            'biaya_admin'          => $admin,
            'biaya_provisi_persen' => $provisiPersen,
            
            // --- REKAMAN HASIL KALKULASI ---
            'potongan_pencairan'   => $potonganPencairan,
            'pencairan_bersih'     => $pencairanBersih,
            'angsuran_pokok'       => $angsuranPokok,
            'total_harus_dibayar'  => $totalHarusDibayar,
            
            'keterangan'           => $this->request->getPost('keterangan'),
            'status_pinjaman'      => 'Pending', // Selalu diawali dengan Pending (Menunggu Persetujuan Ketua)
            'id_petugas'           => $idPetugas
        ]);

        session()->setFlashdata('pesan', 'Pengajuan pinjaman berhasil dicatat dan berstatus PENDING (Menunggu Persetujuan).');
        return redirect()->to('/pinjaman');
    }
    
    // 4. Menampilkan Halaman Detail & Persetujuan Pinjaman
    public function detail($id)
    {
        $pinjaman = $this->pinjamanModel
            ->select('pinjaman.*, anggota.nama_anggota, anggota.nik, anggota.nama_sekolah, anggota.jabatan, jenis_pinjaman.nama_pinjaman, jenis_pinjaman.warna_badge')
            ->join('anggota', 'anggota.id_anggota = pinjaman.id_anggota')
            ->join('jenis_pinjaman', 'jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman')
            ->where('id_pinjaman', $id)
            ->first();

        if (!$pinjaman) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data pinjaman tidak ditemukan');
        }

        $data = [
            'title' => 'Detail & Persetujuan Pinjaman',
            'pinjaman' => $pinjaman
        ];

        return view('pinjaman/detail', $data);
    }

    // 5. Memproses Keputusan Persetujuan (HANYA ADMINISTRATOR)
    public function proses_status($id)
    {
        // Gembok Keamanan: Hanya Admin yang boleh menyetujui
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/pinjaman')->with('error', 'Hanya Administrator yang berhak memberikan persetujuan.');
        }

        $statusBaru = $this->request->getPost('status_pinjaman'); 
        
        $this->pinjamanModel->save([
            'id_pinjaman' => $id,
            'status_pinjaman' => $statusBaru
        ]);

        if ($statusBaru == 'Disetujui') {
            session()->setFlashdata('pesan', 'Pengajuan berhasil DISETUJUI dan siap untuk tahap pencairan.');
        } else {
            session()->setFlashdata('error', 'Pengajuan pinjaman DITOLAK.');
        }
        
        return redirect()->to('/pinjaman/detail/' . $id);
    }
    
    // 6. Memproses Pencairan Dana (HANYA ADMINISTRATOR)
    public function pencairan($id)
    {
        // Gembok Keamanan: Hanya Admin yang boleh mencairkan
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/pinjaman')->with('error', 'Akses Ditolak! Anda tidak memiliki wewenang untuk mencairkan dana.');
        }

        // Pastikan data pinjaman ada dan statusnya 'Disetujui'
        $pinjaman = $this->pinjamanModel
            ->select('pinjaman.*, anggota.nama_anggota')
            ->join('anggota', 'anggota.id_anggota = pinjaman.id_anggota')
            ->where('id_pinjaman', $id)->first();

        if (!$pinjaman || $pinjaman['status_pinjaman'] != 'Disetujui') {
            session()->setFlashdata('error', 'Akses Ditolak! Pinjaman belum disetujui atau sudah dicairkan.');
            return redirect()->to('/pinjaman');
        }

        // 1. Ubah Status Pinjaman menjadi AKTIF dan Set Tanggal Pencairan
        $tanggalPencairan = date('Y-m-d'); 
        
        $this->pinjamanModel->save([
            'id_pinjaman'       => $id,
            'status_pinjaman'   => 'Aktif',
            'tanggal_pencairan' => $tanggalPencairan 
        ]);

        $idPetugas = session()->get('id_anggota') ?? 3;
        $namaAnggota = $pinjaman['nama_anggota'];
        $nominalPinjaman = $pinjaman['nominal_pinjaman'];

        // =========================================================================
        // 2. OTOMATIS CATAT KE BUKU KAS (SISTEM AKUNTANSI PROFESIONAL)
        // =========================================================================

        // A. JURNAL KELUAR: Pencairan Pokok Pinjaman (Full Plafon)
        $this->arusKasModel->save([
            'tanggal'    => $tanggalPencairan,
            'jenis_kas'  => 'Keluar',
            'kategori'   => 'Pencairan Pinjaman',
            'nominal'    => $nominalPinjaman, 
            'keterangan' => 'Pencairan Pinjaman a.n. ' . $namaAnggota . ' (Plafon: Rp ' . number_format($nominalPinjaman, 0, ',', '.') . ')',
            'id_petugas' => $idPetugas
        ]);

        // B. JURNAL MASUK: Pendapatan Administrasi
        if ($pinjaman['biaya_admin'] > 0) {
            $this->arusKasModel->save([
                'tanggal'    => $tanggalPencairan,
                'jenis_kas'  => 'Masuk',
                'kategori'   => 'Pendapatan Administrasi',
                'nominal'    => $pinjaman['biaya_admin'],
                'keterangan' => 'Potongan Biaya Admin Pinjaman a.n. ' . $namaAnggota,
                'id_petugas' => $idPetugas
            ]);
        }

        // C. JURNAL MASUK: Pendapatan Provisi
        $nominalProvisi = $pinjaman['potongan_pencairan'] - $pinjaman['biaya_admin'];
        if ($nominalProvisi > 0) {
            $this->arusKasModel->save([
                'tanggal'    => $tanggalPencairan,
                'jenis_kas'  => 'Masuk',
                'kategori'   => 'Pendapatan Provisi',
                'nominal'    => $nominalProvisi,
                'keterangan' => 'Potongan Biaya Provisi Pinjaman a.n. ' . $namaAnggota,
                'id_petugas' => $idPetugas
            ]);
        }
        // =========================================================================

        session()->setFlashdata('pesan', 'Dana berhasil DICAIRKAN dan Jurnal Akuntansi telah otomatis tercatat di Buku Kas!');
        return redirect()->to('/pinjaman/detail/' . $id);
    }
    
    // 7. Mencetak Dokumen Akad Kredit
    public function cetak_akad($id)
    {
        $pinjaman = $this->pinjamanModel
            ->select('pinjaman.*, anggota.nama_anggota, anggota.nik, anggota.nip, anggota.alamat, anggota.no_hp, anggota.nama_sekolah, anggota.jabatan, jenis_pinjaman.nama_pinjaman')
            ->join('anggota', 'anggota.id_anggota = pinjaman.id_anggota')
            ->join('jenis_pinjaman', 'jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman')
            ->where('id_pinjaman', $id)
            ->first();

        if (!$pinjaman) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data pinjaman tidak ditemukan');
        }

        $data = [
            'title'    => 'Akad Kredit - ' . $pinjaman['nama_anggota'],
            'pinjaman' => $pinjaman
        ];

        return view('pinjaman/cetak_akad', $data);
    }
}