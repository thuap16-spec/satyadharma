<?php

namespace App\Controllers;

use App\Models\SimpananModel;
use App\Models\AnggotaModel;
use App\Models\JenisSimpananModel;
use App\Models\ArusKasModel;

class Simpanan extends BaseController
{
    protected $simpananModel;
    protected $anggotaModel;
    protected $jenisSimpananModel;
    protected $arusKasModel;
    protected $db;

    public function __construct()
    {
        $this->simpananModel = new SimpananModel();
        $this->anggotaModel = new AnggotaModel();
        $this->jenisSimpananModel = new JenisSimpananModel();
        $this->arusKasModel = new ArusKasModel();
        $this->db = \Config\Database::connect();
    }

    // Menampilkan riwayat transaksi dengan Filter dan Dashboard Analitik
    public function index()
    {
        $role = session()->get('role');
        $id_anggota = session()->get('id_anggota');

        // =================================================================
        // LOGIKA KECERDASAN FILTER: Beda Role, Beda Default Tampilan
        // =================================================================
        $defaultBulan = ($role == 'Anggota') ? '' : date('m');
        $defaultTahun = ($role == 'Anggota') ? '' : date('Y');

        $reqBulan = $this->request->getGet('bulan');
        $bulan = ($reqBulan !== null) ? $reqBulan : $defaultBulan; 
        
        $reqTahun = $this->request->getGet('tahun');
        $tahun = ($reqTahun !== null) ? $reqTahun : $defaultTahun; 
        
        $sekolah = $this->request->getGet('sekolah') ?? '';
        $jenis = $this->request->getGet('jenis') ?? ''; 

        $totalAnggota = $this->anggotaModel->where('status_aktif', 'Aktif')->countAllResults();

        $sudahPokok = $this->simpananModel->getAnggotaSudahPokok();
        $belumPokok = $totalAnggota - count($sudahPokok);
        $belumPokok = $belumPokok < 0 ? 0 : $belumPokok;

        if ($bulan != '') {
            $sudahWajib = $this->simpananModel->getAnggotaSudahWajib($bulan, $tahun);
            $belumWajib = $totalAnggota - count($sudahWajib);
            $belumWajib = $belumWajib < 0 ? 0 : $belumWajib;
        } else {
            $belumWajib = '-';
        }

        $sekolahList = $this->anggotaModel->select('nama_sekolah')->where('status_aktif', 'Aktif')->where('nama_sekolah !=', '')->distinct()->findAll();
        
        // =======================================================
        // KUNCI KEAMANAN: Memfilter data milik anggota yang login
        // =======================================================
        $id_filter = ($role == 'Anggota') ? $id_anggota : null;

        $data = [
            'title'         => 'Data Simpanan Masuk',
            'simpanan'      => $this->simpananModel->getSimpananFilter($bulan, $tahun, $sekolah, $jenis, $id_filter), 
            'sekolah_list'  => $sekolahList,
            'jenis_list'    => $this->jenisSimpananModel->findAll(),
            'bulan_pilih'   => $bulan,
            'tahun_pilih'   => $tahun,
            'sekolah_pilih' => $sekolah,
            'jenis_pilih'   => $jenis,
            'belum_pokok'   => $belumPokok,
            'belum_wajib'   => $belumWajib,
            'total_anggota' => $totalAnggota
        ];
        
        return view('simpanan/index', $data);
    }

    // Menampilkan form tambah transaksi pintar
    public function create()
    {
        // GEMBOK LAPIS 3: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/simpanan')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menginput transaksi baru.');
        }

        $data = [
            'title' => 'Tambah Transaksi Simpanan',
            'anggota' => $this->anggotaModel->where('status_aktif', 'Aktif')->findAll(),
            'jenis_simpanan' => $this->jenisSimpananModel->findAll()
        ];
        return view('simpanan/create', $data);
    }

    // Memproses penyimpanan uang masuk ke database
    public function save()
    {
        // GEMBOK LAPIS 3: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/simpanan')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menyimpan transaksi.');
        }

        $idAnggota = $this->request->getPost('id_anggota');
        $idJenis = $this->request->getPost('id_jenis_simpanan');
        $nominalBersih = str_replace('.', '', $this->request->getPost('nominal'));
        $idPetugas = session()->get('id_anggota') ?? 3; 

        if ($nominalBersih <= 0) {
            session()->setFlashdata('error', 'Gagal! Nominal setoran tidak boleh 0 atau minus.');
            return redirect()->back()->withInput();
        }

        $jenisSimpanan = $this->jenisSimpananModel->find($idJenis);
        $skema = $jenisSimpanan['skema_simpanan'];

        if ($skema == 'Satu Kali') {
            $cekData = $this->simpananModel->where('id_anggota', $idAnggota)->where('id_jenis_simpanan', $idJenis)->first();
            if ($cekData) {
                session()->setFlashdata('error', 'Ditolak! Anggota ini sudah pernah membayar ' . $jenisSimpanan['nama_simpanan'] . ' (Skema: 1 Kali Seumur Hidup).');
                return redirect()->back()->withInput();
            }
            $periodeBulan = null;
            $periodeTahun = null;
        } elseif ($skema == 'Per Bulan') {
            $periodeBulan = $this->request->getPost('periode_bulan');
            $periodeTahun = $this->request->getPost('periode_tahun');

            $cekData = $this->simpananModel->where('id_anggota', $idAnggota)->where('id_jenis_simpanan', $idJenis)
                                           ->where('periode_bulan', $periodeBulan)->where('periode_tahun', $periodeTahun)->first();
            if ($cekData) {
                $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                session()->setFlashdata('error', 'Ditolak! Anggota ini SUDAH membayar ' . $jenisSimpanan['nama_simpanan'] . ' untuk periode ' . $namaBulan[(int)$periodeBulan] . ' ' . $periodeTahun . '.');
                return redirect()->back()->withInput();
            }
        } else {
            // Untuk skema 'Bebas' (atau lainnya), paksa nilai menjadi null 
            // agar data sisa dari form yang disembunyikan tidak ikut tersimpan
            $periodeBulan = null;
            $periodeTahun = null;
        }

        // Penyiapan Keterangan Sinkronisasi Arus Kas
        $namaAnggota = $this->anggotaModel->find($idAnggota)['nama_anggota'] ?? 'Anggota';
        $namaBulanArray = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        $ketKas = 'Setoran ' . $jenisSimpanan['nama_simpanan'] . ' a.n. ' . $namaAnggota;
        if ($skema == 'Per Bulan') {
            $ketKas .= ' (Periode ' . $namaBulanArray[(int)$periodeBulan] . ' ' . $periodeTahun . ')';
        }
        
        // Kode unik agar saat Update/Delete bisa menemukan data Arus Kas yang tepat
        $uniqueRef = " [REF-" . time() . "]";
        $keteranganFinal = $ketKas . $uniqueRef;

        // ==========================================
        // PROSES TRANSAKSI DUA TABEL (ATOMIC)
        // ==========================================
        $this->db->transStart();

        $this->simpananModel->save([
            'id_anggota'        => $idAnggota,
            'id_jenis_simpanan' => $idJenis,
            'tanggal_transaksi' => $this->request->getPost('tanggal_transaksi'),
            'periode_bulan'     => $periodeBulan,
            'periode_tahun'     => $periodeTahun,
            'jenis_transaksi'   => 'Setor', 
            'nominal'           => $nominalBersih,
            'keterangan'        => $keteranganFinal,
            'id_petugas'        => $idPetugas
        ]);

        $this->arusKasModel->save([
            'tanggal'    => $this->request->getPost('tanggal_transaksi'),
            'jenis_kas'  => 'Masuk',
            'kategori'   => 'Simpanan Masuk',
            'nominal'    => $nominalBersih,
            'keterangan' => $keteranganFinal,
            'id_petugas' => $idPetugas
        ]);

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            session()->setFlashdata('error', 'Gagal mencatat transaksi. Terjadi kesalahan database.');
            return redirect()->back()->withInput();
        }

        session()->setFlashdata('pesan', 'Transaksi simpanan berhasil dicatat.');
        return redirect()->to('/simpanan');
    }
    
    // Menampilkan form edit transaksi
    public function edit($id)
    {
        // GEMBOK LAPIS 3: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/simpanan')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak mengedit data.');
        }

        $data = [
            'title' => 'Edit Transaksi Simpanan',
            'simpanan' => $this->simpananModel->find($id),
            'anggota' => $this->anggotaModel->where('status_aktif', 'Aktif')->findAll(),
            'jenis_simpanan' => $this->jenisSimpananModel->findAll()
        ];
        return view('simpanan/edit', $data);
    }

    // Memproses perubahan data ke database
    public function update($id)
    {
        // GEMBOK LAPIS 3: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/simpanan')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak mengubah transaksi.');
        }

        $simpananLama = $this->simpananModel->find($id);
        if (!$simpananLama) {
            return redirect()->to('/simpanan')->with('error', 'Data tidak ditemukan.');
        }

        $idAnggota = $this->request->getPost('id_anggota');
        $idJenis = $this->request->getPost('id_jenis_simpanan');
        $nominalBersih = str_replace('.', '', $this->request->getPost('nominal'));

        if ($nominalBersih <= 0) {
            session()->setFlashdata('error', 'Gagal! Nominal setoran tidak boleh 0 atau minus.');
            return redirect()->back()->withInput();
        }

        $jenisSimpanan = $this->jenisSimpananModel->find($idJenis);
        $skema = $jenisSimpanan['skema_simpanan'];

        if ($skema == 'Satu Kali') {
            $cekData = $this->simpananModel->where('id_anggota', $idAnggota)
                                           ->where('id_jenis_simpanan', $idJenis)
                                           ->where('id_simpanan !=', $id) 
                                           ->first();
            if ($cekData) {
                session()->setFlashdata('error', 'Ditolak! Anggota ini sudah pernah membayar ' . $jenisSimpanan['nama_simpanan'] . ' (Skema: 1 Kali Seumur Hidup).');
                return redirect()->back()->withInput();
            }
            $periodeBulan = null;
            $periodeTahun = null;

        } elseif ($skema == 'Per Bulan') {
            $periodeBulan = $this->request->getPost('periode_bulan');
            $periodeTahun = $this->request->getPost('periode_tahun');

            $cekData = $this->simpananModel->where('id_anggota', $idAnggota)
                                           ->where('id_jenis_simpanan', $idJenis)
                                           ->where('periode_bulan', $periodeBulan)
                                           ->where('periode_tahun', $periodeTahun)
                                           ->where('id_simpanan !=', $id) 
                                           ->first();
            if ($cekData) {
                $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                session()->setFlashdata('error', 'Ditolak! Anggota ini SUDAH membayar ' . $jenisSimpanan['nama_simpanan'] . ' untuk periode ' . $namaBulan[(int)$periodeBulan] . ' ' . $periodeTahun . '.');
                return redirect()->back()->withInput();
            }
        } else {
            // Untuk skema 'Bebas' (atau lainnya), paksa nilai menjadi null 
            // agar data sisa dari form yang disembunyikan tidak ikut tersimpan
            $periodeBulan = null;
            $periodeTahun = null;
        }

        // ==========================================
        // UPDATE DUA TABEL (SINKRONISASI)
        // ==========================================
        $this->db->transStart();

        $this->simpananModel->save([
            'id_simpanan'       => $id, 
            'id_anggota'        => $idAnggota,
            'id_jenis_simpanan' => $idJenis,
            'tanggal_transaksi' => $this->request->getPost('tanggal_transaksi'),
            'periode_bulan'     => $periodeBulan,
            'periode_tahun'     => $periodeTahun,
            'nominal'           => $nominalBersih,
            'keterangan'        => $this->request->getPost('keterangan')
        ]);

        // Update di Arus Kas berdasarkan Keterangan Unik (Reference)
        $this->arusKasModel->where('keterangan', $simpananLama['keterangan'])
                          ->set([
                              'nominal' => $nominalBersih,
                              'tanggal' => $this->request->getPost('tanggal_transaksi')
                          ])->update();

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            session()->setFlashdata('error', 'Gagal memperbarui data.');
            return redirect()->back()->withInput();
        }

        session()->setFlashdata('pesan', 'Data transaksi berhasil diperbarui.');
        return redirect()->to('/simpanan');
    }

    // Menghapus transaksi simpanan
    public function delete($id)
    {
        // GEMBOK LAPIS 3: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/simpanan')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menghapus transaksi.');
        }

        $simpanan = $this->simpananModel->find($id);
        if (!$simpanan) {
            return redirect()->to('/simpanan')->with('error', 'Data tidak ditemukan.');
        }

        // ==========================================
        // HAPUS DI KEDUA TABEL
        // ==========================================
        $this->db->transStart();

        // 1. Hapus record di Arus Kas berdasarkan keterangan unik
        $this->arusKasModel->where('keterangan', $simpanan['keterangan'])->delete();

        // 2. Hapus record di Simpanan
        $this->simpananModel->delete($id);

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            session()->setFlashdata('error', 'Gagal menghapus data.');
            return redirect()->to('/simpanan');
        }

        session()->setFlashdata('pesan', 'Transaksi simpanan berhasil dihapus.');
        return redirect()->to('/simpanan');
    }

    // Mempersiapkan data untuk dicetak ke Struk atau Bilyet
    public function cetak($id)
    {
        $transaksi = $this->simpananModel->getSimpananById($id);
        if(!$transaksi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Transaksi tidak ditemukan.');
        }

        // Ambil data skema dari tabel jenis_simpanan untuk menentukan format cetak
        $jenisSimpanan = $this->jenisSimpananModel->find($transaksi['id_jenis_simpanan']);
        $skema = $jenisSimpanan['skema_simpanan'];

        $data = [
            'trx' => $transaksi
        ];

        // Jika skema 'Bebas' (sewaktu-waktu), arahkan ke Bilyet. Jika tidak, ke Struk biasa.
        if ($skema == 'Bebas') {
            $data['title'] = 'Cetak Bilyet Simpanan';
            return view('simpanan/cetak_bilyet', $data);
        } else {
            $data['title'] = 'Cetak Struk Simpanan';
            return view('simpanan/cetak', $data);
        }
    }
    
    // UPDATE: Mengekspor data simpanan menyesuaikan filter baru
    public function export()
    {
        // GEMBOK LAPIS 3: TOLAK ANGGOTA BIASA
        if (session()->get('role') == 'Anggota') {
            return redirect()->to('/')->with('error', 'Akses Ditolak! Anda tidak dapat mengunduh rekapan ini.');
        }

        $reqBulan = $this->request->getGet('bulan');
        $bulan = ($reqBulan !== null) ? $reqBulan : date('m');
        
        $reqTahun = $this->request->getGet('tahun');
        $tahun = ($reqTahun !== null) ? $reqTahun : date('Y');
        
        $sekolah = $this->request->getGet('sekolah') ?? '';
        $jenis = $this->request->getGet('jenis') ?? '';

        $simpanan = $this->simpananModel->getSimpananFilter($bulan, $tahun, $sekolah, $jenis);
        $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $teksBulan = $bulan != '' ? $namaBulan[(int)$bulan] : 'Semua_Bulan';
        $teksTahun = $tahun != '' ? $tahun : 'Semua_Tahun';
        $teksSekolah = $sekolah != '' ? '_' . str_replace(' ', '_', $sekolah) : '_Semua_Unit';
        
        $fileName = 'Data_Simpanan_' . $teksBulan . '_' . $teksTahun . $teksSekolah . '.xls';

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        header("Cache-Control: max-age=0");

        $data = [
            'simpanan'      => $simpanan,
            'bulan_pilih'   => $bulan,
            'tahun_pilih'   => $tahun,
            'sekolah_pilih' => $sekolah,
            'namaBulan'     => $namaBulan
        ];

        return view('simpanan/export_excel', $data);
    }
}