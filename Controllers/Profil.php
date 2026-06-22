<?php

namespace App\Controllers;
use App\Models\AnggotaModel;

class Profil extends BaseController
{
    protected $anggotaModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
    }

    public function index()
    {
        // Ambil data user yang sedang login berdasarkan session id_anggota
        $data = [
            'title'   => 'Profil Saya',
            'anggota' => $this->anggotaModel->find(session()->get('id_anggota'))
        ];
        return view('profil/index', $data);
    }

    public function update()
    {
        $id_anggota = session()->get('id_anggota');
        $fileFoto = $this->request->getFile('foto');
        $fotoLama = $this->request->getPost('foto_lama');

        // Cek apakah user mengunggah foto baru (kode 4 artinya tidak ada file yang diunggah)
        if ($fileFoto->getError() == 4) {
            $namaFotoBaru = $fotoLama;
        } else {
            // Jika ada foto baru, buat nama file acak yang aman
            $namaFotoBaru = $fileFoto->getRandomName();
            
            // Proses Kompresi dan Pemotongan Gambar menggunakan library CI4
            $image = \Config\Services::image()
                ->withFile($fileFoto)
                ->fit(300, 300, 'center') // Potong kotak sempurna di tengah
                ->save('uploads/profil/' . $namaFotoBaru, 50); // Simpan dengan kualitas 50% (Sangat kecil KB-nya)

            // Hapus foto lama di server jika bukan foto default
            if ($fotoLama != 'default.svg' && file_exists('uploads/profil/' . $fotoLama)) {
                unlink('uploads/profil/' . $fotoLama);
            }

            // Perbarui juga sesi foto saat ini agar di sudut kanan atas langsung berubah
            session()->set('foto', $namaFotoBaru);
        }

        // --- BAGIAN PENYIMPANAN YANG SUDAH DIPERBARUI UNTUK PASSWORD ---
        
        // 1. Siapkan array data dasar yang pasti akan diupdate
        $dataUpdate = [
            'id_anggota' => $id_anggota,
            'foto'       => $namaFotoBaru,
            'no_hp'      => $this->request->getPost('no_hp'), 
            'alamat'     => $this->request->getPost('alamat') 
        ];

        // 2. Cek apakah user mengisi kolom password baru di form
        $passwordBaru = $this->request->getPost('password');
        if (!empty($passwordBaru)) {
            // Jika diisi, tambahkan enkripsi password baru ke dalam array update
            $dataUpdate['password'] = password_hash($passwordBaru, PASSWORD_DEFAULT);
        }

        // 3. Simpan ke database
        $this->anggotaModel->save($dataUpdate);

        // --- AKHIR BAGIAN PENYIMPANAN ---

        session()->setFlashdata('pesan', 'Profil Anda berhasil diperbarui!');
        return redirect()->to('/profil');
    }
}