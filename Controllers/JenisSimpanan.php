<?php

namespace App\Controllers;
use App\Models\JenisSimpananModel;

class JenisSimpanan extends BaseController
{
    protected $jenisSimpananModel;

    public function __construct()
    {
        $this->jenisSimpananModel = new JenisSimpananModel();
    }

    public function index()
    {
        // 1. GEMBOK HALAMAN: IZINKAN ADMIN & PENGURUS, TOLAK ANGGOTA BIASA
        if (session()->get('role') == 'Anggota') {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $data = [
            'title' => 'Pengaturan Jenis Simpanan',
            'jenis_simpanan' => $this->jenisSimpananModel->findAll()
        ];
        return view('jenis_simpanan/index', $data);
    }

    public function save()
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/jenis-simpanan')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menambah jenis simpanan.');
        }

        // 1. TANGKAP ARRAY PERUNTUKAN JABATAN DARI FORM
        $peruntukan_array = $this->request->getPost('peruntukan_jabatan');
        
        // 2. GABUNGKAN ARRAY MENJADI TEKS DENGAN KOMA (Atau set 'Semua' jika kosong)
        $peruntukan_string = (!empty($peruntukan_array) && is_array($peruntukan_array)) ? implode(',', $peruntukan_array) : 'Semua';

        $this->jenisSimpananModel->save([
            'nama_simpanan'      => $this->request->getPost('nama_simpanan'),
            'tahun_berlaku'      => $this->request->getPost('tahun_berlaku'),
            'skema_simpanan'     => $this->request->getPost('skema_simpanan'),
            'warna_badge'        => $this->request->getPost('warna_badge'),
            'nominal_default'    => str_replace('.', '', $this->request->getPost('nominal_default')),
            'peruntukan_jabatan' => $peruntukan_string // <--- 3. SIMPAN TEKS KE DATABASE
        ]);
        
        session()->setFlashdata('pesan', 'Jenis simpanan baru berhasil ditambahkan.');
        return redirect()->to('/jenis-simpanan');
    }

    public function update($id)
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/jenis-simpanan')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak mengubah data simpanan.');
        }

        // 1. TANGKAP ARRAY PERUNTUKAN JABATAN DARI FORM
        $peruntukan_array = $this->request->getPost('peruntukan_jabatan');
        
        // 2. GABUNGKAN ARRAY MENJADI TEKS DENGAN KOMA (Atau set 'Semua' jika kosong)
        $peruntukan_string = (!empty($peruntukan_array) && is_array($peruntukan_array)) ? implode(',', $peruntukan_array) : 'Semua';

        $this->jenisSimpananModel->save([
            'id_jenis_simpanan'  => $id,
            'nama_simpanan'      => $this->request->getPost('nama_simpanan'),
            'tahun_berlaku'      => $this->request->getPost('tahun_berlaku'),
            'skema_simpanan'     => $this->request->getPost('skema_simpanan'),
            'warna_badge'        => $this->request->getPost('warna_badge'),
            'nominal_default'    => str_replace('.', '', $this->request->getPost('nominal_default')),
            'peruntukan_jabatan' => $peruntukan_string // <--- 3. SIMPAN TEKS KE DATABASE
        ]);
        
        session()->setFlashdata('pesan', 'Data jenis simpanan berhasil diperbarui.');
        return redirect()->to('/jenis-simpanan');
    }

    public function delete($id)
    {
        // 2. GEMBOK AKSI: TOLAK JIKA BUKAN ADMINISTRATOR
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/jenis-simpanan')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menghapus data simpanan.');
        }

        $this->jenisSimpananModel->delete($id);
        session()->setFlashdata('pesan', 'Data jenis simpanan berhasil dihapus.');
        return redirect()->to('/jenis-simpanan');
    }
}