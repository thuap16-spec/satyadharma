<?php

namespace App\Controllers;
use App\Models\AlokasiShuModel;

class AlokasiShu extends BaseController
{
    protected $alokasiModel;

    public function __construct()
    {
        $this->alokasiModel = new AlokasiShuModel();
    }

    public function index()
    {
        // 1. IZINKAN ADMIN & PENGURUS, TAPI TOLAK ANGGOTA BIASA
        if (session()->get('role') == 'Anggota') {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $alokasi = $this->alokasiModel->findAll();
        
        // Hitung total persentase saat ini
        $totalPersen = 0;
        foreach ($alokasi as $a) {
            $totalPersen += $a['persentase'];
        }

        $data = [
            'title'        => 'Data Master Alokasi SHU',
            'alokasi'      => $alokasi,
            'total_persen' => $totalPersen
        ];

        return view('alokasi_shu/index', $data);
    }

    public function save()
    {
        // 2. GEMBOK LAPIS 3: TOLAK JIKA BUKAN ADMIN (Mencegah Hack URL)
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/alokasi-shu')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menambah data.');
        }

        $this->alokasiModel->save([
            'nama_alokasi' => $this->request->getPost('nama_alokasi'),
            'persentase'   => str_replace(',', '.', $this->request->getPost('persentase')) // Antisipasi koma
        ]);

        session()->setFlashdata('pesan', 'Data alokasi SHU berhasil ditambahkan.');
        return redirect()->to('/alokasi-shu');
    }

    public function update($id)
    {
        // 2. GEMBOK LAPIS 3: TOLAK JIKA BUKAN ADMIN
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/alokasi-shu')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak mengubah data.');
        }

        $this->alokasiModel->save([
            'id_alokasi'   => $id,
            'nama_alokasi' => $this->request->getPost('nama_alokasi'),
            'persentase'   => str_replace(',', '.', $this->request->getPost('persentase'))
        ]);

        session()->setFlashdata('pesan', 'Data alokasi SHU berhasil diperbarui.');
        return redirect()->to('/alokasi-shu');
    }

    public function delete($id)
    {
        // 2. GEMBOK LAPIS 3: TOLAK JIKA BUKAN ADMIN
        if (session()->get('role') != 'Administrator') {
            return redirect()->to('/alokasi-shu')->with('error', 'Akses Ditolak! Hanya Administrator yang berhak menghapus data.');
        }

        $this->alokasiModel->delete($id);
        session()->setFlashdata('pesan', 'Data alokasi SHU berhasil dihapus.');
        return redirect()->to('/alokasi-shu');
    }
}