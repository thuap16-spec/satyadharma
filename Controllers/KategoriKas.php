<?php

namespace App\Controllers;
use App\Models\KategoriKasModel;

class KategoriKas extends BaseController
{
    protected $kategoriKasModel;

    public function __construct()
    {
        $this->kategoriKasModel = new KategoriKasModel();
    }

    // Menampilkan daftar kategori
    public function index()
    {
        // 1. GEMBOK HALAMAN: IZINKAN ADMIN & PENGURUS, TOLAK ANGGOTA BIASA
        if (session()->get('role') == 'Anggota') {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data = [
            'title'    => 'Pengaturan Master Kategori Kas',
            'kategori' => $this->kategoriKasModel->orderBy('jenis_kas', 'ASC')->findAll()
        ];

        return view('kategori_kas/index', $data);
    }

    // Menyimpan kategori baru
    public function save()
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/kategori-kas')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menambah kategori kas.');
        }

        $this->kategoriKasModel->save([
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'jenis_kas'     => $this->request->getPost('jenis_kas')
        ]);

        session()->setFlashdata('pesan', 'Kategori Kas baru berhasil ditambahkan.');
        return redirect()->to('/kategori-kas');
    }

    // Mengubah data kategori
    public function update($id)
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/kategori-kas')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak mengubah data kategori kas.');
        }

        $this->kategoriKasModel->save([
            'id_kategori'   => $id,
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'jenis_kas'     => $this->request->getPost('jenis_kas')
        ]);

        session()->setFlashdata('pesan', 'Data Kategori Kas berhasil diperbarui.');
        return redirect()->to('/kategori-kas');
    }

    // Menghapus data kategori
    public function delete($id)
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/kategori-kas')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menghapus kategori kas.');
        }

        $this->kategoriKasModel->delete($id);
        
        session()->setFlashdata('pesan', 'Data Kategori Kas berhasil dihapus dari sistem.');
        return redirect()->to('/kategori-kas');
    }
}