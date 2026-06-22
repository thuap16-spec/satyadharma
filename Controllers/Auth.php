<?php

namespace App\Controllers;
use App\Models\AnggotaModel;
use App\Models\JenisSimpananModel; // HARUS ADA
use App\Models\JenisPinjamanModel; // HARUS ADA

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        // PANGGIL MODEL
        $simpananModel = new JenisSimpananModel();
        $pinjamanModel = new JenisPinjamanModel();

        // AMBIL DATA & MASUKKAN KE ARRAY $data
        $data = [
            'simpanan' => $simpananModel->findAll(),
            'pinjaman' => $pinjamanModel->where('status_aktif', 'Aktif')->findAll()
        ];

        // KIRIM $data KE VIEW
        return view('auth/login', $data);
    }

    // FUNGSI BARU: Mesin Pembuat Gambar CAPTCHA
    public function generateCaptcha()
    {
        $panjang = 5; // 5 Karakter
        // Sengaja membuang huruf O, I, dan angka 0, 1 agar tidak membingungkan mata manusia
        $karakter = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; 
        $string_captcha = '';
        
        for ($i = 0; $i < $panjang; $i++) {
            $string_captcha .= $karakter[rand(0, strlen($karakter) - 1)];
        }
        
        // Simpan jawaban benarnya di sesi server
        session()->set('kunci_captcha', $string_captcha);

        // --- MULAI MENGGAMBAR (PHP GD) ---
        $image = imagecreatetruecolor(140, 50); // Ukuran kanvas
        
        // Palet Warna
        $bg_color = imagecolorallocate($image, 241, 245, 249); // Latar terang
        $text_color = imagecolorallocate($image, 45, 55, 72);  // Teks gelap
        $line_color = imagecolorallocate($image, 160, 174, 192); // Garis pengganggu
        $dot_color = imagecolorallocate($image, 203, 213, 225); // Titik bintik
        
        imagefilledrectangle($image, 0, 0, 140, 50, $bg_color);

        // 1. Tambahkan Garis Miring Pengganggu
        for ($i = 0; $i < 8; $i++) {
            imageline($image, rand(0, 140), rand(0, 50), rand(0, 140), rand(0, 50), $line_color);
        }
        
        // 2. Tambahkan Titik Bintik (Noise)
        for ($i = 0; $i < 100; $i++) {
            imagesetpixel($image, rand(0, 140), rand(0, 50), $dot_color);
        }

        // 3. Tambahkan Teks Bergelombang
        $x = 20;
        for ($i = 0; $i < $panjang; $i++) {
            $y = rand(10, 25); // Posisi Y acak agar huruf terlihat naik turun/wobbling
            imagestring($image, 5, $x, $y, $string_captcha[$i], $text_color);
            $x += 20; // Jarak antar huruf
        }

        // Cetak output sebagai gambar PNG
        ob_start();
        imagepng($image);
        $buffer = ob_get_clean();
        imagedestroy($image);

        return $this->response->setContentType('image/png')->setBody($buffer);
    }

    public function process()
    {
        // Tangkap input user dan ubah ke huruf besar semua agar Case-Insensitive
        $jawaban_user = strtoupper($this->request->getPost('captcha'));
        $kunci_jawaban = strtoupper(session()->get('kunci_captcha'));

        if ($jawaban_user != $kunci_jawaban) {
            session()->setFlashdata('error', 'Kode Keamanan (Captcha) salah! Silakan coba lagi.');
            return redirect()->to('/login');
        }

        $anggotaModel = new AnggotaModel();
        $nik = $this->request->getPost('nik');
        $password = $this->request->getPost('password');
        $dataUser = $anggotaModel->where('nik', $nik)->first();

        if ($dataUser) {
            if ($dataUser['status_aktif'] != 'Aktif') {
                session()->setFlashdata('error', 'Akun Anda sudah tidak aktif. Silakan hubungi Pengurus.');
                return redirect()->to('/login');
            }

            if (password_verify($password, $dataUser['password'])) {
                $sessLogin = [
                    'isLoggedIn'   => true,
                    'id_anggota'   => $dataUser['id_anggota'],
                    'nik'          => $dataUser['nik'],
                    'nama_lengkap' => $dataUser['nama_anggota'],
                    'jabatan'      => $dataUser['jabatan'],
                    'role'         => $dataUser['role'],
                    'foto'         => $dataUser['foto']
                ];
                session()->set($sessLogin);
                
                // Bersihkan sesi captcha
                session()->remove('kunci_captcha');
                return redirect()->to('/');
            } else {
                session()->setFlashdata('error', 'Password yang Anda masukkan salah!');
                return redirect()->to('/login');
            }
        } else {
            session()->setFlashdata('error', 'NIK tidak terdaftar dalam sistem!');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}