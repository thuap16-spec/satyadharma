<?php

namespace App\Controllers;
use App\Models\AnggotaModel;
use App\Models\PinjamanModel;
use App\Models\ArusKasModel;

class Home extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        // =================================================================================
        // JALUR 1: DASHBOARD KHUSUS ANGGOTA BIASA (TAMPILAN MOBILE BANKING)
        // =================================================================================
        if (session()->get('role') == 'Anggota') {
            $id_anggota = session()->get('id_anggota');

            // 1. Hitung Total Saldo Simpanan Anggota Ini (Setor dikurangi Tarik)
            $uangMasuk = $db->table('simpanan')
                            ->selectSum('nominal')
                            ->where('id_anggota', $id_anggota)
                            ->where('jenis_transaksi', 'Setor')
                            ->get()->getRow()->nominal ?? 0;

            $uangKeluar = $db->table('simpanan')
                             ->selectSum('nominal')
                             ->where('id_anggota', $id_anggota)
                             ->where('jenis_transaksi', 'Tarik')
                             ->get()->getRow()->nominal ?? 0;

            $totalSimpanan = $uangMasuk - $uangKeluar; 

            // 2. Cek Pinjaman Aktif (Berjalan) Anggota Ini (Ganti jadi getResultArray)
            $pinjamanAktif = $db->table('pinjaman')
                ->select('pinjaman.*, jenis_pinjaman.nama_pinjaman, jenis_pinjaman.warna_badge')
                ->join('jenis_pinjaman', 'jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman')
                ->where('id_anggota', $id_anggota)
                ->where('status_pinjaman', 'Aktif')
                ->get()->getResultArray(); // <--- Berubah di sini

            // Jika ada pinjaman, looping semuanya untuk hitung tagihan dinamis
            if (!empty($pinjamanAktif)) {
                foreach($pinjamanAktif as &$p) {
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

                    $sisaPokok = round($p['nominal_pinjaman'] - $totalPokokTerbayar, 2);

                    $tanggalHariIni = date('Y-m-d');
                    $tsTerakhir = strtotime($tanggalTerakhirHitung);
                    $tsSekarang = strtotime($tanggalHariIni);
                    
                    $tahun = date('Y', $tsSekarang) - date('Y', $tsTerakhir);
                    $bulan = date('m', $tsSekarang) - date('m', $tsTerakhir);
                    $selisihBulan = ($tahun * 12) + $bulan;

                    if (date('d', $tsSekarang) < date('d', $tsTerakhir)) {
                        $selisihBulan--;
                    }
                    if ($selisihBulan <= 0) {
                        $selisihBulan = 1; 
                    }

                    $bungaBerjalan = round($sisaPokok * ($p['bunga_persen'] / 100) * $selisihBulan, 2);

                    $p['sisa_pokok'] = $sisaPokok;
                    $p['bunga_berjalan'] = $bungaBerjalan;
                    $p['sisa_hutang'] = round($sisaPokok + $bungaBerjalan, 2); 
                    
                    $p['persentase'] = ($p['nominal_pinjaman'] > 0) ? round(($totalPokokTerbayar / $p['nominal_pinjaman']) * 100, 1) : 0;
                }
            }
            
            // =========================================================
            // FITUR BARU: LOGIKA NOTIFIKASI TAGIHAN BULAN INI
            // =========================================================
            $bulanIni = (int)date('m');
            $tahunIni = (int)date('Y');
            $notifikasi = [];

            // A. Cek Tagihan Simpanan Wajib (Skema: Per Bulan)
            $cekSimpananWajib = $db->table('simpanan')
                ->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')
                ->where('id_anggota', $id_anggota)
                ->where('skema_simpanan', 'Per Bulan')
                ->where('periode_bulan', $bulanIni)
                ->where('periode_tahun', $tahunIni)
                ->countAllResults();

            if ($cekSimpananWajib == 0) {
                $notifikasi[] = [
                    'judul' => 'Tagihan Simpanan',
                    'pesan' => 'Anda belum menunaikan <b>Simpanan Wajib</b> untuk bulan ini.',
                    'link'  => '/simpanan',
                    'ikon'  => 'fa-wallet',
                    'warna' => 'warning'
                ];
            }

            // B. Cek Tagihan Angsuran (Looping jika ada lebih dari 1 pinjaman)
            if (!empty($pinjamanAktif)) {
                foreach($pinjamanAktif as $pAktif) {
                    $cekAngsuran = $db->table('angsuran')
                        ->where('id_pinjaman', $pAktif['id_pinjaman'])
                        ->where('MONTH(tanggal_bayar)', $bulanIni)
                        ->where('YEAR(tanggal_bayar)', $tahunIni)
                        ->countAllResults();

                    if ($cekAngsuran == 0) {
                        $notifikasi[] = [
                            'judul' => 'Jatuh Tempo Angsuran',
                            'pesan' => 'Kewajiban Angsuran untuk <b>' . $pAktif['nama_pinjaman'] . '</b> Anda bulan ini belum terbayarkan.',
                            'link'  => '/angsuran',
                            'ikon'  => 'fa-file-invoice-dollar',
                            'warna' => 'danger'
                        ];
                    }
                }
            }

            // =========================================================
            // 3. AMBIL HISTORI TRANSAKSI GABUNGAN (SIMPANAN & ANGSURAN)
            // Menggunakan RAW SQL UNION ALL agar akurat 100% dari Database
            // =========================================================
            $sqlHistori = "
                SELECT 
                    id_simpanan as id_trx, 
                    tanggal_transaksi as tanggal, 
                    nominal, 
                    jenis_transaksi, 
                    jenis_simpanan.nama_simpanan as keterangan, 
                    'Simpanan' as tipe 
                FROM simpanan 
                JOIN jenis_simpanan ON jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan 
                WHERE id_anggota = ? 
                
                UNION ALL 
                
                SELECT 
                    id_angsuran as id_trx, 
                    tanggal_bayar as tanggal, 
                    jumlah_bayar as nominal, 
                    'Setor' as jenis_transaksi, 
                    jenis_pinjaman.nama_pinjaman as keterangan, 
                    'Angsuran' as tipe 
                FROM angsuran 
                JOIN pinjaman ON pinjaman.id_pinjaman = angsuran.id_pinjaman 
                JOIN jenis_pinjaman ON jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman 
                WHERE pinjaman.id_anggota = ? 
                
                ORDER BY tanggal DESC, tipe ASC, id_trx DESC 
                LIMIT 5
            ";

            // Eksekusi query dengan binding parameter id_anggota (2 kali karena ada 2 tabel)
            $historiFinal = $db->query($sqlHistori, [$id_anggota, $id_anggota])->getResultArray();

            $data = [
                'title'             => 'Koperasi Mobile',
                'total_simpanan'    => $totalSimpanan,
                'pinjaman_aktif'    => $pinjamanAktif,
                'histori_transaksi' => $historiFinal,
                'notifikasi'        => $notifikasi
            ];

            return view('dashboard/anggota', $data);
        }

        // =================================================================================
        // JALUR 2: DASHBOARD ADMIN & PENGURUS (YANG SUDAH KITA BUAT SEBELUMNYA)
        // =================================================================================
        $anggotaModel = new AnggotaModel();
        $pinjamanModel = new PinjamanModel();
        $arusKasModel = new ArusKasModel();

        // 1. Hitung Total Anggota Aktif
        $totalAnggota = $anggotaModel->where('status_aktif', 'Aktif')->countAllResults();

        // 2. Hitung Pengajuan Pinjaman Pending
        $pinjamanPending = $pinjamanModel->where('status_pinjaman', 'Pending')->countAllResults();
        
        // 3. Hitung Pinjaman Berjalan (Aktif)
        $pinjamanAktif = $pinjamanModel->where('status_pinjaman', 'Aktif')->countAllResults();

        // 4. Hitung Total Saldo Kas Saat Ini
        $totalMasuk = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Masuk')->get()->getRow()->nominal ?? 0;
        $totalKeluar = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Keluar')->get()->getRow()->nominal ?? 0;
        $saldoKas = $totalMasuk - $totalKeluar;

        // 5. Ambil 5 Transaksi Kas Terakhir
        $transaksiTerakhir = $arusKasModel->orderBy('id_kas', 'DESC')->limit(5)->find();

        // 6. Siapkan Data Grafik (6 Bulan Terakhir)
        $grafikBulan = []; $grafikMasuk = []; $grafikKeluar = [];
        $namaBulanSingkat = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        for ($i = 11; $i >= 0; $i--) {
            $bulanAngka = date('m', strtotime("-$i months"));
            $tahunAngka = date('Y', strtotime("-$i months"));
            
            $grafikBulan[] = $namaBulanSingkat[(int)$bulanAngka] . ' ' . $tahunAngka;
            
            $masukPerBulan = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Masuk')->where('MONTH(tanggal)', $bulanAngka)->where('YEAR(tanggal)', $tahunAngka)->get()->getRow()->nominal ?? 0;
            $grafikMasuk[] = $masukPerBulan;

            $keluarPerBulan = $db->table('arus_kas')->selectSum('nominal')->where('jenis_kas', 'Keluar')->where('MONTH(tanggal)', $bulanAngka)->where('YEAR(tanggal)', $tahunAngka)->get()->getRow()->nominal ?? 0;
            $grafikKeluar[] = $keluarPerBulan;
        }

        // 7. AMBIL DATA KOMPOSISI SIMPANAN
        $simpananGrup = $db->table('simpanan')->select('jenis_simpanan.nama_simpanan, SUM(simpanan.nominal) as total')->join('jenis_simpanan', 'jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan')->groupBy('jenis_simpanan.id_jenis_simpanan')->get()->getResultArray();
        
        $pieLabels = []; $pieData = [];
        foreach($simpananGrup as $sg) { $pieLabels[] = $sg['nama_simpanan']; $pieData[] = $sg['total']; }

        // 8. HITUNG RASIO KESEHATAN PERPUTARAN DANA
        $danaTersalurkan = $db->table('pinjaman')->selectSum('nominal_pinjaman')->where('status_pinjaman', 'Aktif')->get()->getRow()->nominal_pinjaman ?? 0;
        $totalAsetDana = $saldoKas + $danaTersalurkan;
        $persenTersalurkan = ($totalAsetDana > 0) ? round(($danaTersalurkan / $totalAsetDana) * 100, 1) : 0;
        $persenMengendap = 100 - $persenTersalurkan;

        // 9. AMBIL 5 ANGGOTA TERBARU
        $anggotaBaru = $anggotaModel->orderBy('id_anggota', 'DESC')->limit(5)->find();
        
        // 10. FITUR BARU: DAFTAR TAGIHAN VIA WA (CLICK-TO-CHAT) DENGAN GROUPING
        $bulanIni = (int)date('m');
        $tahunIni = (int)date('Y');
        
        // Array sementara untuk mengelompokkan tagihan berdasarkan ID Anggota
        $groupedTagihan = [];

        // A. Cek Tunggakan Angsuran (Tambahkan a.id_anggota pada SELECT)
        $sqlTagihanAngsuran = "
            SELECT a.id_anggota, p.id_pinjaman, p.angsuran_pokok, p.bunga_persen, p.nominal_pinjaman, a.nama_anggota, a.no_hp, jp.nama_pinjaman
            FROM pinjaman p
            JOIN anggota a ON a.id_anggota = p.id_anggota
            JOIN jenis_pinjaman jp ON jp.id_jenis_pinjaman = p.id_jenis_pinjaman
            WHERE p.status_pinjaman = 'Aktif'
            AND NOT EXISTS (
                SELECT 1 FROM angsuran ans 
                WHERE ans.id_pinjaman = p.id_pinjaman 
                AND MONTH(ans.tanggal_bayar) = $bulanIni 
                AND YEAR(ans.tanggal_bayar) = $tahunIni
            )
        ";
        $tagihanAngsuran = $db->query($sqlTagihanAngsuran)->getResultArray();

        foreach($tagihanAngsuran as $ta) {
            $id = $ta['id_anggota'];
            $estBunga = ($ta['nominal_pinjaman'] * $ta['bunga_persen']) / 100;
            $nominal = $ta['angsuran_pokok'] + $estBunga;
            $jenis = 'Angsuran ' . $ta['nama_pinjaman'];

            // Jika anggota belum ada di array, buatkan wadahnya
            if (!isset($groupedTagihan[$id])) {
                $groupedTagihan[$id] = [
                    'id_anggota' => $id, // <--- TAMBAHKAN BARIS INI
                    'nama' => $ta['nama_anggota'], // (Gunakan $ts['nama_anggota'] untuk loop simpanan)
                    'no_hp' => $ta['no_hp'], 
                    'jenis' => [], 'rincian_wa' => [], 'total' => 0
                ];
            }
            // Masukkan data tagihan ke dalam wadah anggota tersebut
            $groupedTagihan[$id]['jenis'][] = $jenis;
            $groupedTagihan[$id]['rincian_wa'][] = "- " . $jenis . " (Rp " . number_format($nominal, 0, ',', '.') . ")";
            $groupedTagihan[$id]['total'] += $nominal;
        }

        // B. Cek Tunggakan Simpanan Wajib (Tambahkan a.id_anggota pada SELECT dan hapus LIMIT agar grouping akurat)
        $sqlTagihanSimpanan = "
            SELECT a.id_anggota, a.nama_anggota, a.no_hp, js.nama_simpanan, js.nominal_default
            FROM anggota a
            CROSS JOIN jenis_simpanan js
            WHERE a.status_aktif = 'Aktif' 
            AND a.role = 'Anggota'
            AND js.skema_simpanan = 'Per Bulan'
            AND (js.peruntukan_jabatan = 'Semua' OR FIND_IN_SET(a.jabatan, js.peruntukan_jabatan) > 0)
            AND NOT EXISTS (
                SELECT 1 FROM simpanan s 
                WHERE s.id_anggota = a.id_anggota 
                AND s.id_jenis_simpanan = js.id_jenis_simpanan 
                AND s.periode_bulan = $bulanIni 
                AND s.periode_tahun = $tahunIni
            )
        ";
        $tagihanSimpanan = $db->query($sqlTagihanSimpanan)->getResultArray();

        foreach($tagihanSimpanan as $ts) {
            $id = $ts['id_anggota'];
            $nominal = $ts['nominal_default'];
            $jenis = $ts['nama_simpanan'];

            // Jika anggota belum ada di array, buatkan wadahnya
            if (!isset($groupedTagihan[$id])) {
                $groupedTagihan[$id] = [
                    'id_anggota' => $id, // <--- INI YANG KURANG BAPAK
                    'nama' => $ts['nama_anggota'], 
                    'no_hp' => $ts['no_hp'], 
                    'jenis' => [], 
                    'rincian_wa' => [], 
                    'total' => 0
                ];
            }
            // Masukkan data tagihan simpanan ke wadah yang sama
            $groupedTagihan[$id]['jenis'][] = $jenis;
            $groupedTagihan[$id]['rincian_wa'][] = "- " . $jenis . " (Rp " . number_format($nominal, 0, ',', '.') . ")";
            $groupedTagihan[$id]['total'] += $nominal;
        }

        // C. Susun Array Final untuk Tabel Dashboard & Teks WA
        $daftarTagihan = [];
        foreach($groupedTagihan as $gt) {
            // Format Nomor HP
            $noHp = $gt['no_hp'];
            if(substr($noHp, 0, 1) == '0') { $noHp = '62' . substr($noHp, 1); }

            // Gabungkan nama tagihan untuk di tabel (Contoh: "Angsuran Reguler, Simpanan Wajib")
            $strJenis = implode(", ", $gt['jenis']);
            
            // Gabungkan rincian tagihan dengan enter (%0A) untuk pesan WA
            $strRincianWa = implode("%0A", $gt['rincian_wa']);
            $strTotal = number_format($gt['total'], 0, ',', '.');

            // Format Pesan WA yang sangat Rapi & Profesional
            $pesanWa = "Om Swastiastu, Halo Bapak/Ibu *" . $gt['nama'] . "*,%0A%0AIni adalah pesan pengingat dari Pengurus *KPN Sri Utama*.%0AKami menginformasikan bahwa Anda memiliki rincian tagihan bulan ini yang belum diselesaikan:%0A%0A" . $strRincianWa . "%0A%0A*Total Tagihan: Rp " . $strTotal . "*%0A%0AMohon kesediaannya agar dapat segera melakukan penyetoran. Terima kasih.%0A%0A_Abaikan pesan ini jika Anda sudah melakukan pembayaran hari ini._";

            if (!empty($noHp)) {
                $daftarTagihan[] = [
                    'id_anggota' => $gt['id_anggota'], // <--- TAMBAHKAN BARIS INI
                    'nama'    => $gt['nama'],
                    'jenis'   => $strJenis,
                    'nominal' => $gt['total'], 
                    'link_wa' => "https://wa.me/" . $noHp . "?text=" . $pesanWa
                ];
            }
        }

        $data = [
            'title'             => 'Dashboard Koperasi',
            'total_anggota'     => $totalAnggota,
            'pinjaman_pending'  => $pinjamanPending,
            'pinjaman_aktif'    => $pinjamanAktif,
            'saldo_kas'         => $saldoKas,
            'transaksi_terakhir'=> $transaksiTerakhir,
            'chart_labels'      => json_encode($grafikBulan),
            'chart_masuk'       => json_encode($grafikMasuk),
            'chart_keluar'      => json_encode($grafikKeluar),
            'pie_labels'        => json_encode($pieLabels),
            'pie_data'          => json_encode($pieData),
            'dana_tersalurkan'  => $danaTersalurkan,
            'total_aset_dana'   => $totalAsetDana,
            'persen_tersalurkan'=> $persenTersalurkan,
            'persen_mengendap'  => $persenMengendap,
            'anggota_baru'      => $anggotaBaru,
            'daftar_tagihan'    => $daftarTagihan
        ];

        return view('dashboard/index', $data);
    }
}