<?php

namespace App\Controllers;
use App\Models\AnggotaModel;

class Anggota extends BaseController
{
    protected $anggotaModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
    }

    public function index()
    {
        // 1. GEMBOK HALAMAN: IZINKAN ADMIN & PENGURUS, TOLAK ANGGOTA
        if (session()->get('role') == 'Anggota') {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data = [
            'title' => 'Data Anggota Koperasi',
            'anggota' => $this->anggotaModel->orderBy('id_anggota', 'DESC')->findAll()
        ];
        return view('anggota/index', $data);
    }

    // Menampilkan halaman form tambah anggota
    public function create()
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/anggota')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menambah anggota.');
        }

        $data = [
            'title' => 'Tambah Data Anggota'
        ];
        return view('anggota/create', $data);
    }

    // Memproses penyimpanan data ke database
    public function save()
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/anggota')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menyimpan data anggota.');
        }

        // --- MULAI PERBAIKAN: VALIDASI NIK & NIP GANDA ---
        $rules = [
            'nik' => [
                'rules'  => 'required|is_unique[anggota.nik]',
                'errors' => [
                    'required'  => 'NIK wajib diisi.',
                    'is_unique' => 'Gagal! NIK ini sudah terdaftar pada anggota lain.'
                ]
            ],
            'nip' => [
                'rules'  => 'permit_empty|is_unique[anggota.nip]',
                'errors' => [
                    'is_unique' => 'Gagal! NIP ini sudah terdaftar pada anggota lain.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembalikan user ke form dengan membawa pesan error dan inputan sebelumnya
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        // --- SELESAI PERBAIKAN ---

        // Default password menggunakan NIK yang diinput
        $passwordDefault = password_hash($this->request->getPost('nik'), PASSWORD_DEFAULT);

        $this->anggotaModel->save([
            'nik'               => $this->request->getPost('nik'),
            'nip'               => $this->request->getPost('nip'),
            'nama_anggota'      => $this->request->getPost('nama_anggota'),
            'nama_sekolah'      => $this->request->getPost('nama_sekolah'),
            'jabatan'           => $this->request->getPost('jabatan'),
            'role'              => $this->request->getPost('role'),
            'password'          => $passwordDefault, // Password otomatis tersimpan
            'jenis_kelamin'     => $this->request->getPost('jenis_kelamin'),
            'no_hp'             => $this->request->getPost('no_hp'),
            'alamat'            => $this->request->getPost('alamat'),
            'status_aktif'      => 'Aktif',
            'tanggal_bergabung' => $this->request->getPost('tanggal_bergabung')
        ]);

        session()->setFlashdata('pesan', 'Data anggota berhasil ditambahkan. Password default adalah NIK.');
        return redirect()->to('/anggota');
    }
    
    // Menampilkan form edit dengan data lama
    public function edit($id)
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/anggota')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak mengubah data anggota.');
        }

        $data = [
            'title' => 'Edit Data Anggota',
            'anggota' => $this->anggotaModel->find($id)
        ];
        return view('anggota/edit', $data);
    }

    // Memproses perubahan data ke database
    public function update($id)
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/anggota')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak mengubah data anggota.');
        }

        // --- MULAI PERBAIKAN: VALIDASI SAAT EDIT ---
        $rules = [
            'nik' => [
                'rules'  => "required|is_unique[anggota.nik,id_anggota,{$id}]",
                'errors' => [
                    'required'  => 'NIK wajib diisi.',
                    'is_unique' => 'Gagal! NIK ini sudah digunakan oleh anggota lain.'
                ]
            ],
            'nip' => [
                'rules'  => "permit_empty|is_unique[anggota.nip,id_anggota,{$id}]",
                'errors' => [
                    'is_unique' => 'Gagal! NIP ini sudah digunakan oleh anggota lain.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        // --- SELESAI PERBAIKAN ---

        $this->anggotaModel->save([
            'id_anggota'        => $id,
            'nik'               => $this->request->getPost('nik'),
            'nip'               => $this->request->getPost('nip'),
            'nama_anggota'      => $this->request->getPost('nama_anggota'),
            'nama_sekolah'      => $this->request->getPost('nama_sekolah'),
            'jabatan'           => $this->request->getPost('jabatan'),
            'role'              => $this->request->getPost('role'),
            'jenis_kelamin'     => $this->request->getPost('jenis_kelamin'),
            'no_hp'             => $this->request->getPost('no_hp'),
            'alamat'            => $this->request->getPost('alamat'),
            'status_aktif'      => $this->request->getPost('status_aktif'),
            'tanggal_bergabung' => $this->request->getPost('tanggal_bergabung')
        ]);

        session()->setFlashdata('pesan', 'Data anggota berhasil diperbarui.');
        return redirect()->to('/anggota');
    }

    // Menghapus data anggota
    public function delete($id)
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/anggota')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menghapus data anggota.');
        }

        $this->anggotaModel->delete($id);
        session()->setFlashdata('pesan', 'Data anggota berhasil dihapus.');
        return redirect()->to('/anggota');
    }
    
    // Menampilkan Detail Profil & Rekap Finansial Anggota (Tampilan 360 Derajat)
    public function detail($id)
    {
        // 3. GEMBOK TERBUKA UNTUK ADMIN & PENGURUS (Tolak Anggota Biasa)
        if (session()->get('role') == 'Anggota') {
            return redirect()->to('/')->with('error', 'Akses Ditolak!');
        }

        $anggota = $this->anggotaModel->find($id);
        if (!$anggota) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data anggota tidak ditemukan');
        }

        $db = \Config\Database::connect();

        // 1. REKAPITULASI SIMPANAN (Dinamis sesuai Pengaturan Master)
        $jenisSimpanan = $db->table('jenis_simpanan')->get()->getResultArray();
        $rekapSimpanan = [];
        $totalSemuaSimpanan = 0;
        
        foreach ($jenisSimpanan as $js) {
            // Jumlahkan semua nominal simpanan anggota ini berdasarkan jenisnya
            $total = $db->table('simpanan')
                        ->selectSum('nominal')
                        ->where('id_anggota', $id)
                        ->where('id_jenis_simpanan', $js['id_jenis_simpanan'])
                        ->get()->getRow()->nominal ?? 0;
            
            $rekapSimpanan[] = [
                'nama_simpanan' => $js['nama_simpanan'],
                'warna_badge'   => $js['warna_badge'],
                'total'         => $total
            ];
            $totalSemuaSimpanan += $total;
        }

        // 2. REKAPITULASI PINJAMAN (Hanya yang masih berstatus 'Aktif' / Berjalan)
        $pinjamanAktif = $db->table('pinjaman')
                            ->select('pinjaman.*, jenis_pinjaman.nama_pinjaman, jenis_pinjaman.warna_badge')
                            ->join('jenis_pinjaman', 'jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman')
                            ->where('pinjaman.id_anggota', $id)
                            ->where('pinjaman.status_pinjaman', 'Aktif')
                            ->get()->getResultArray();

        // Hitung persentase pelunasan dan sisa hutang (Menggunakan Logika Bunga Berjalan Dinamis)
        foreach ($pinjamanAktif as &$p) {
            // 1. Ambil riwayat angsuran untuk memisahkan pembayaran pokok
            $riwayat = $db->table('angsuran')
                          ->where('id_pinjaman', $p['id_pinjaman'])
                          ->orderBy('tanggal_bayar', 'ASC')
                          ->get()->getResultArray();
            
            $totalPokokTerbayar = 0;
            $tanggalTerakhirHitung = $p['tanggal_pencairan'];

            foreach($riwayat as $r) {
                $totalPokokTerbayar += $r['bayar_pokok'];
                $tanggalTerakhirHitung = $r['tanggal_bayar'];
            }

            // 2. Hitung Sisa Pokok murni (Kunci 2 desimal)
            $sisaPokok = round($p['nominal_pinjaman'] - $totalPokokTerbayar, 2);

            // 3. Hitung Bunga Berjalan Dinamis
            $tanggalHariIni = date('Y-m-d');
            $tsTerakhir = strtotime($tanggalTerakhirHitung);
            $tsSekarang = strtotime($tanggalHariIni);
            
            $tahun = date('Y', $tsSekarang) - date('Y', $tsTerakhir);
            $bulan = date('m', $tsSekarang) - date('m', $tsTerakhir);
            $selisihBulan = ($tahun * 12) + $bulan;

            if ($selisihBulan <= 0) {
                $selisihBulan = 1; 
            }

            // Pastikan hasil perkalian persen bunga presisi di 2 desimal
            $bungaBerjalan = round($sisaPokok * ($p['bunga_persen'] / 100) * $selisihBulan, 2);

            // 4. Masukkan ke variabel array untuk dikirim ke View
            $p['sisa_pokok']     = $sisaPokok;
            $p['bunga_berjalan'] = $bungaBerjalan;
            $p['sisa_hutang']    = round($sisaPokok + $bungaBerjalan, 2); // Total jika pelunasan hari ini
            $p['terbayar']       = $totalPokokTerbayar; // Menggunakan pokok terbayar agar progress akurat
            
            // Persentase pelunasan dihitung berdasarkan Plafon Pokok
            $p['persentase'] = ($p['nominal_pinjaman'] > 0) ? round(($totalPokokTerbayar / $p['nominal_pinjaman']) * 100, 1) : 0;
        }

        $data = [
            'title'                => 'Profil & Rekap Finansial Anggota',
            'anggota'              => $anggota,
            'rekap_simpanan'       => $rekapSimpanan,
            'total_semua_simpanan' => $totalSemuaSimpanan,
            'pinjaman_aktif'       => $pinjamanAktif
        ];

        return view('anggota/detail', $data);
    }
    
    // Mereset password kembali ke NIK bawaan
    public function resetPassword($id)
    {
        // 4. GEMBOK TERBUKA UNTUK ADMIN & PENGURUS (Tolak Anggota Biasa)
        if (session()->get('role') == 'Anggota') {
            return redirect()->to('/')->with('error', 'Akses Ditolak!');
        }

        $anggota = $this->anggotaModel->find($id);
        if($anggota) {
            $passwordReset = password_hash($anggota['nik'], PASSWORD_DEFAULT);
            $this->anggotaModel->save([
                'id_anggota' => $id,
                'password'   => $passwordReset
            ]);
            session()->setFlashdata('pesan', 'Password anggota berhasil direset menjadi NIK.');
        }
        return redirect()->to('/anggota');
    }
    
    // FITUR EXPORT EXCEL PROFESIONAL
    public function export()
    {
        // 5. GEMBOK TERBUKA UNTUK ADMIN & PENGURUS (Tolak Anggota Biasa)
        if (session()->get('role') == 'Anggota') {
            return redirect()->to('/')->with('error', 'Akses Ditolak!');
        }

        // Ambil semua data anggota, urutkan berdasarkan nama
        $data['anggota'] = $this->anggotaModel->orderBy('nama_anggota', 'ASC')->findAll();

        // Kunci utama: Ubah header HTTP agar browser mengunduhnya sebagai Excel
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Data_Anggota_" . date('Y-m-d') . ".xls");

        // Panggil tampilan khusus untuk Excel
        return view('anggota/export_excel', $data);
    }
    
    // FITUR IMPORT DATA CSV MASSAL (Disempurnakan dengan Pelindung Duplikat NIP)
    public function import()
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/anggota')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak melakukan Import Data.');
        }

        $fileExcel = $this->request->getFile('file_excel');

        if ($fileExcel && $fileExcel->isValid() && !$fileExcel->hasMoved()) {
            $ekstensi = $fileExcel->getClientExtension();

            if ($ekstensi == 'csv') {
                if (($handle = fopen($fileExcel->getTempName(), "r")) !== FALSE) {
                    $baris = 0;
                    $dataImport = [];
                    $jumlahGagal = 0;

                    while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
                        if (count($data) == 1) {
                            $data = explode(',', $data[0]);
                        }

                        $baris++;
                        if ($baris == 1) continue;

                        if (!empty($data[0]) && !empty($data[2])) {
                            
                            $nik = ltrim(trim($data[0]), "'");
                            $nip = ltrim(trim($data[1] ?? ''), "'");
                            $no_hp = ltrim(trim($data[7] ?? ''), "'");
                            
                            // 1. CEK DUPLIKAT NIK
                            $cekNik = $this->anggotaModel->where('nik', $nik)->first();
                            
                            // 2. CEK DUPLIKAT NIP (Jika kolom NIP di Excel tidak kosong)
                            $cekNip = false;
                            if ($nip != '') {
                                $cekNip = $this->anggotaModel->where('nip', $nip)->first();
                            }
                            
                            // Jika NIK dan NIP belum ada di database, maka proses!
                            if (!$cekNik && !$cekNip) {
                                $dataImport[] = [
                                    'nik'               => $nik,
                                    // Jika NIP kosong, ubah jadi NULL agar tidak bentrok di database
                                    'nip'               => $nip == '' ? null : $nip, 
                                    'nama_anggota'      => trim($data[2]),
                                    'nama_sekolah'      => trim($data[3] ?? ''),
                                    'jabatan'           => trim($data[4] ?? ''),
                                    'role'              => !empty($data[5]) ? trim($data[5]) : 'Anggota',
                                    'password'          => password_hash($nik, PASSWORD_DEFAULT),
                                    'jenis_kelamin'     => trim($data[6] ?? ''),
                                    'no_hp'             => $no_hp,
                                    'alamat'            => trim($data[8] ?? ''),
                                    'status_aktif'      => 'Aktif',
                                    'tanggal_bergabung' => date('Y-m-d')
                                ];
                            } else {
                                // Jika NIK atau NIP sudah terdaftar, lewati baris ini dan hitung sebagai gagal
                                $jumlahGagal++; 
                            }
                        }
                    }
                    fclose($handle);

                    // Eksekusi Simpan Massal (Batch Insert)
                    if (count($dataImport) > 0) {
                        $this->anggotaModel->insertBatch($dataImport);
                        $pesan = count($dataImport) . ' data anggota baru berhasil diimport!';
                        if ($jumlahGagal > 0) {
                            $pesan .= ' Namun, ada ' . $jumlahGagal . ' data dilewati karena NIK/NIP sudah terdaftar.';
                        }
                        session()->setFlashdata('pesan', $pesan);
                    } else {
                        // Jika 0 data masuk, tapi jumlahGagal lebih dari 0, artinya semua ditolak karena duplikat
                        if ($jumlahGagal > 0) {
                            session()->setFlashdata('error', 'Semua data di dalam file (' . $jumlahGagal . ' data) dilewati karena NIK atau NIP sudah terdaftar di sistem.');
                        } else {
                            // Jika 0 data masuk dan 0 gagal, artinya file Excel-nya kosong
                            session()->setFlashdata('error', 'Tidak ada data baru yang diproses. Pastikan file CSV tidak kosong.');
                        }
                    }
                }
            } else {
                session()->setFlashdata('error', 'Format file ditolak! Pastikan Anda mengunggah file .csv');
            }
        } else {
            session()->setFlashdata('error', 'Gagal mengunggah file ke server. Silakan coba lagi.');
        }

        return redirect()->to('/anggota');
    }
    
    // FITUR UNDUH TEMPLATE CSV (Disempurnakan dengan Tanda Petik Contoh)
    public function templateImport()
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/anggota')->with('error', 'Akses Ditolak! Hanya Administrator yang dapat mengunduh format ini.');
        }

        $header = ['NIK', 'NIP', 'Nama Lengkap', 'Unit Kerja', 'Jabatan', 'Role', 'Jenis Kelamin (L/P)', 'Nomor HP', 'Alamat'];
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Template_Import_Anggota.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, $header, ';');
        
        // Sengaja ditambahkan tanda petik satu (') di depan NIK, NIP, dan No HP
        // Agar pengguna tahu cara menginput yang benar agar tidak dirusak Excel
        $contoh = ["'5171012345678901", "'198001012005011001", 'I Wayan Contoh', 'SD Negeri 1 Denpasar', 'Guru', 'Anggota', 'L', "'081234567890", 'Jl. Pendidikan No. 1'];
        fputcsv($output, $contoh, ';');
        
        fclose($output);
        exit();
    }
    
    // --- FITUR AJAX: CEK NIK REALTIME ---
    public function checkNik()
    {
        if ($this->request->isAJAX()) {
            $nik = $this->request->getPost('nik');
            $id_anggota = $this->request->getPost('id_anggota'); // Digunakan saat mode edit

            // Jika ada id_anggota (berarti mode edit), kecualikan NIK miliknya sendiri
            if ($id_anggota) {
                $cek = $this->anggotaModel->where('nik', $nik)
                                          ->where('id_anggota !=', $id_anggota)
                                          ->first();
            } else {
                // Mode create
                $cek = $this->anggotaModel->where('nik', $nik)->first();
            }

            if ($cek) {
                return $this->response->setJSON([
                    'status' => 'error', 
                    'message' => '❌ NIK sudah terdaftar!'
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'success', 
                    'message' => '✅ NIK tersedia.'
                ]);
            }
        }
    }
    
}