<?php

namespace App\Controllers;
use App\Models\JenisPinjamanModel;

class JenisPinjaman extends BaseController
{
    protected $jenisPinjamanModel;

    public function __construct()
    {
        $this->jenisPinjamanModel = new JenisPinjamanModel();
    }

    public function index()
    {
        // 1. GEMBOK HALAMAN: IZINKAN ADMIN & PENGURUS, TOLAK ANGGOTA BIASA
        if (session()->get('role') == 'Anggota') {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data = [
            'title' => 'Pengaturan Jenis Pinjaman',
            'jenis_pinjaman' => $this->jenisPinjamanModel->findAll()
        ];
        return view('jenis_pinjaman/index', $data);
    }

    public function save()
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/jenis-pinjaman')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menambah program pinjaman.');
        }

        // Ubah format desimal inputan koma (,) menjadi titik (.) untuk persentase
        $bunga = str_replace(',', '.', $this->request->getPost('bunga_persen'));
        $provisi = str_replace(',', '.', $this->request->getPost('biaya_provisi_persen'));
        // Hapus pemisah ribuan untuk nominal rupiah
        $admin = str_replace('.', '', $this->request->getPost('biaya_admin'));

        $this->jenisPinjamanModel->save([
            'nama_pinjaman'        => $this->request->getPost('nama_pinjaman'),
            'bunga_persen'         => $bunga,
            'tipe_bunga'           => $this->request->getPost('tipe_bunga'),
            'max_tenor'            => $this->request->getPost('max_tenor'),
            'biaya_admin'          => $admin,
            'biaya_provisi_persen' => $provisi,
            'warna_badge'          => $this->request->getPost('warna_badge'),
            'status_aktif'         => $this->request->getPost('status_aktif')
        ]);

        session()->setFlashdata('pesan', 'Jenis pinjaman baru berhasil ditambahkan.');
        return redirect()->to('/jenis-pinjaman');
    }

    public function update($id)
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/jenis-pinjaman')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak mengubah data pinjaman.');
        }

        $bunga = str_replace(',', '.', $this->request->getPost('bunga_persen'));
        $provisi = str_replace(',', '.', $this->request->getPost('biaya_provisi_persen'));
        $admin = str_replace('.', '', $this->request->getPost('biaya_admin'));

        $this->jenisPinjamanModel->save([
            'id_jenis_pinjaman'    => $id,
            'nama_pinjaman'        => $this->request->getPost('nama_pinjaman'),
            'bunga_persen'         => $bunga,
            'tipe_bunga'           => $this->request->getPost('tipe_bunga'),
            'max_tenor'            => $this->request->getPost('max_tenor'),
            'biaya_admin'          => $admin,
            'biaya_provisi_persen' => $provisi,
            'warna_badge'          => $this->request->getPost('warna_badge'),
            'status_aktif'         => $this->request->getPost('status_aktif')
        ]);

        session()->setFlashdata('pesan', 'Data jenis pinjaman berhasil diperbarui.');
        return redirect()->to('/jenis-pinjaman');
    }

    public function delete($id)
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/jenis-pinjaman')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menghapus data pinjaman.');
        }

        // Alih-alih menghapus fisik, sebaiknya ubah status jadi Nonaktif jika sudah ada transaksi (Logika tambahan nanti)
        $this->jenisPinjamanModel->delete($id);
        session()->setFlashdata('pesan', 'Data jenis pinjaman berhasil dihapus.');
        return redirect()->to('/jenis-pinjaman');
    }
}