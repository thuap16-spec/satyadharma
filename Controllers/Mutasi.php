<?php

namespace App\Controllers;

class Mutasi extends BaseController
{
    public function index()
    {
        // Pastikan hanya Anggota yang bisa mengakses halaman ini
        if (session()->get('role') != 'Anggota') {
            return redirect()->to('/');
        }

        $db = \Config\Database::connect();
        $id_anggota = session()->get('id_anggota');

        // 1. Tangkap filter bulan, tahun, dan nomor halaman
        $bulan = $this->request->getGet('bulan') ?? '';
        $tahun = $this->request->getGet('tahun') ?? '';
        $page  = (int)($this->request->getGet('page') ?? 1);
        
        if ($page < 1) $page = 1;
        $perPage = 20; // Jumlah transaksi yang ditampilkan per halaman
        $offset  = ($page - 1) * $perPage;

        // 2. Siapkan injeksi query filter
        $filterSimpanan = "";
        $filterAngsuran = "";
        $params = [$id_anggota];
        $params2 = [$id_anggota];

        if ($bulan != '') {
            $filterSimpanan .= " AND MONTH(tanggal_transaksi) = ? ";
            $filterAngsuran .= " AND MONTH(tanggal_bayar) = ? ";
            $params[] = $bulan;
            $params2[] = $bulan;
        }
        if ($tahun != '') {
            $filterSimpanan .= " AND YEAR(tanggal_transaksi) = ? ";
            $filterAngsuran .= " AND YEAR(tanggal_bayar) = ? ";
            $params[] = $tahun;
            $params2[] = $tahun;
        }

        $finalParams = array_merge($params, $params2);

        // ====================================================================
        // QUERY A: Hitung Saldo Total (Masuk & Keluar) Berdasarkan Filter
        // ====================================================================
        $sqlTotal = "
            SELECT 
                SUM(CASE WHEN tipe = 'Simpanan' AND jenis_transaksi = 'Setor' THEN nominal ELSE 0 END) as total_masuk,
                SUM(CASE WHEN tipe = 'Angsuran' OR jenis_transaksi = 'Tarik' THEN nominal ELSE 0 END) as total_keluar
            FROM (
                SELECT nominal, jenis_transaksi, 'Simpanan' as tipe 
                FROM simpanan WHERE id_anggota = ? {$filterSimpanan}
                UNION ALL 
                SELECT jumlah_bayar as nominal, 'Setor' as jenis_transaksi, 'Angsuran' as tipe 
                FROM angsuran JOIN pinjaman ON pinjaman.id_pinjaman = angsuran.id_pinjaman WHERE pinjaman.id_anggota = ? {$filterAngsuran}
            ) as gabungan
        ";
        $totalRow = $db->query($sqlTotal, $finalParams)->getRow();
        $uang_masuk = $totalRow->total_masuk ?? 0;
        $uang_keluar = $totalRow->total_keluar ?? 0;

        // ====================================================================
        // QUERY B: Hitung Total Baris Untuk Tombol Paginasi
        // ====================================================================
        $sqlCount = "
            SELECT COUNT(*) as total_baris FROM (
                SELECT id_simpanan FROM simpanan WHERE id_anggota = ? {$filterSimpanan}
                UNION ALL 
                SELECT id_angsuran FROM angsuran JOIN pinjaman ON pinjaman.id_pinjaman = angsuran.id_pinjaman WHERE pinjaman.id_anggota = ? {$filterAngsuran}
            ) as gabungan_count
        ";
        $totalBaris = $db->query($sqlCount, $finalParams)->getRow()->total_baris ?? 0;
        $totalPages = ceil($totalBaris / $perPage);

        // ====================================================================
        // QUERY C: Tarik Data Mutasi Secara Spesifik (Limit & Offset)
        // ====================================================================
        $sqlMutasi = "
            SELECT 
                id_simpanan as id_trx, tanggal_transaksi as tanggal, nominal, jenis_transaksi, jenis_simpanan.nama_simpanan as keterangan, 'Simpanan' as tipe 
            FROM simpanan 
            JOIN jenis_simpanan ON jenis_simpanan.id_jenis_simpanan = simpanan.id_jenis_simpanan 
            WHERE id_anggota = ? {$filterSimpanan}
            
            UNION ALL 
            
            SELECT 
                id_angsuran as id_trx, tanggal_bayar as tanggal, jumlah_bayar as nominal, 'Setor' as jenis_transaksi, jenis_pinjaman.nama_pinjaman as keterangan, 'Angsuran' as tipe 
            FROM angsuran 
            JOIN pinjaman ON pinjaman.id_pinjaman = angsuran.id_pinjaman 
            JOIN jenis_pinjaman ON jenis_pinjaman.id_jenis_pinjaman = pinjaman.id_jenis_pinjaman 
            WHERE pinjaman.id_anggota = ? {$filterAngsuran}
            
            ORDER BY tanggal DESC, tipe ASC, id_trx DESC
            LIMIT {$perPage} OFFSET {$offset}
        ";
        $mutasi = $db->query($sqlMutasi, $finalParams)->getResultArray();

        $data = [
            'title'         => 'Mutasi Rekening',
            'mutasi'        => $mutasi,
            'bulan_pilih'   => $bulan,
            'tahun_pilih'   => $tahun,
            'uang_masuk'    => $uang_masuk,
            'uang_keluar'   => $uang_keluar,
            'page_sekarang' => $page,
            'total_pages'   => $totalPages,
            'total_baris'   => $totalBaris
        ];

        return view('mutasi/index', $data);
    }
}