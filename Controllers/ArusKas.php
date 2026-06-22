<?php

namespace App\Controllers;
use App\Models\ArusKasModel;
use App\Models\KategoriKasModel;

class ArusKas extends BaseController
{
    protected $arusKasModel;
    protected $kategoriKasModel;

    public function __construct()
    {
        $this->arusKasModel = new ArusKasModel();
        $this->kategoriKasModel = new KategoriKasModel();
    }

    // Menampilkan Buku Besar (Jurnal Kas) dengan Filter
    public function index()
    {
        // 1. Tangkap parameter filter dari URL (GET)
        $tglAwal = $this->request->getGet('tgl_awal');
        $tglAkhir = $this->request->getGet('tgl_akhir');
        $kategori = $this->request->getGet('kategori');

        // 2. Siapkan Query Builder dasar
        $builder = $this->arusKasModel
            ->select('arus_kas.*, anggota.nama_anggota as nama_petugas')
            ->join('anggota', 'anggota.id_anggota = arus_kas.id_petugas', 'left');

        // 3. Terapkan logika Filter jika form diisi
        if (!empty($tglAwal)) {
            $builder->where('arus_kas.tanggal >=', $tglAwal);
        }
        
        if (!empty($tglAkhir)) {
            $builder->where('arus_kas.tanggal <=', $tglAkhir);
        }
        
        if (!empty($kategori) && $kategori !== 'Semua') {
            $builder->where('arus_kas.kategori', $kategori);
        }

        // 4. Eksekusi query (Tetap urut kronologis)
        $arus_kas = $builder
            ->orderBy('arus_kas.tanggal', 'ASC')
            ->orderBy('arus_kas.id_kas', 'ASC')
            ->findAll();

        // 5. Ambil daftar kategori unik dari database untuk opsi dropdown filter
        // Agar otomatis ter-update jika ada kategori baru di masa depan
        $listKategori = $this->arusKasModel->select('kategori')->groupBy('kategori')->findAll();

        $data = [
            'title'          => 'Buku Besar Arus Kas',
            'arus_kas'       => $arus_kas,
            'list_kategori'  => $listKategori,
            'tgl_awal'       => $tglAwal,
            'tgl_akhir'      => $tglAkhir,
            'kategori_aktif' => $kategori
        ];

        return view('arus_kas/index', $data);
    }
    
    // Method Baru untuk Unduh Excel
    public function export()
    {
        // 1. Tangkap parameter filter dari URL
        $tglAwal = $this->request->getGet('tgl_awal');
        $tglAkhir = $this->request->getGet('tgl_akhir');
        $kategori = $this->request->getGet('kategori');

        // 2. Siapkan Query Builder dasar
        $builder = $this->arusKasModel
            ->select('arus_kas.*, anggota.nama_anggota as nama_petugas')
            ->join('anggota', 'anggota.id_anggota = arus_kas.id_petugas', 'left');

        // 3. Terapkan logika Filter
        if (!empty($tglAwal)) {
            $builder->where('arus_kas.tanggal >=', $tglAwal);
        }
        if (!empty($tglAkhir)) {
            $builder->where('arus_kas.tanggal <=', $tglAkhir);
        }
        if (!empty($kategori) && $kategori !== 'Semua') {
            $builder->where('arus_kas.kategori', $kategori);
        }

        // 4. Eksekusi query
        $arus_kas = $builder
            ->orderBy('arus_kas.tanggal', 'ASC')
            ->orderBy('arus_kas.id_kas', 'ASC')
            ->findAll();

        $data = [
            'arus_kas'  => $arus_kas,
            'tgl_awal'  => $tglAwal,
            'tgl_akhir' => $tglAkhir,
            'kategori'  => $kategori
        ];

        return view('arus_kas/export_excel', $data);
    }
    
    // 1. Menampilkan Form Input Kas Manual
    public function create()
    {
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/arus-kas')->with('error', 'Maaf, hanya Administrator yang diizinkan menginput kas manual.');
        }
        $data = [
            'title' => 'Input Transaksi Kas Manual',
            // Kita pisahkan data berdasarkan jenisnya untuk mempermudah Form UI
            'kategori_masuk'  => $this->kategoriKasModel->where('jenis_kas', 'Masuk')->findAll(),
            'kategori_keluar' => $this->kategoriKasModel->where('jenis_kas', 'Keluar')->findAll()
        ];

        return view('arus_kas/create', $data);
    }

    // 2. Memproses Simpan Data Kas Manual
    public function save()
    {
        // Bersihkan inputan format rupiah
        $nominal = str_replace('.', '', $this->request->getPost('nominal'));

        $this->arusKasModel->save([
            'tanggal'    => $this->request->getPost('tanggal'),
            'jenis_kas'  => $this->request->getPost('jenis_kas'),
            'kategori'   => $this->request->getPost('kategori'), // Otomatis tersimpan nama kategorinya
            'nominal'    => $nominal,
            'keterangan' => $this->request->getPost('keterangan'),
            'id_petugas' => session()->get('id_anggota') ?? 3
        ]);

        session()->setFlashdata('pesan', 'Transaksi kas manual berhasil dicatat di Buku Besar.');
        return redirect()->to('/arus-kas');
    }
    
    // Menghapus Transaksi Kas Manual
    public function delete($id)
    {
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/arus-kas')->with('error', 'Akses Ditolak! Anda tidak memiliki wewenang menghapus jurnal.');
        }
        // Pastikan data ada
        $kas = $this->arusKasModel->find($id);
        if ($kas) {
            $this->arusKasModel->delete($id);
            session()->setFlashdata('pesan', 'Data transaksi kas manual berhasil dihapus.');
        }
        return redirect()->to('/arus-kas');
    }
    
}