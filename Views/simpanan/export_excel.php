<?php
    // LOGIKA PERIODE CERDAS UNTUK KOP SURAT
    if ($bulan_pilih == '' && $tahun_pilih == '') {
        $teksPeriode = 'Semua Periode Transaksi';
    } elseif ($bulan_pilih == '') {
        $teksPeriode = 'Semua Bulan pada Tahun ' . $tahun_pilih;
    } elseif ($tahun_pilih == '') {
        $teksPeriode = 'Bulan ' . $namaBulan[(int)$bulan_pilih] . ' untuk Semua Tahun';
    } else {
        $teksPeriode = $namaBulan[(int)$bulan_pilih] . ' ' . $tahun_pilih;
    }

    $teksSekolah = $sekolah_pilih != '' ? 'Unit Kerja: ' . $sekolah_pilih : 'Semua Unit Kerja';
    $waktuUnduh = date('d F Y H:i') . ' WITA';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export Data Simpanan</title>
    <style>
        /* Gaya CSS ini akan otomatis dibaca oleh Microsoft Excel */
        table { border-collapse: collapse; width: 100%; font-family: Calibri, sans-serif; }
        th, td { border: 1px solid #000000; padding: 5px; }
        .bg-primary { background-color: #4169E1; color: #ffffff; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .title { font-weight: bold; font-size: 14pt; text-align: center; }
        .subtitle { font-weight: bold; font-size: 12pt; text-align: center; }
        .info { font-style: italic; font-size: 10pt; text-align: center; }
        /* Trik khusus agar NIK (angka panjang) tidak berubah menjadi rumus eksponen di Excel */
        .text-nik { mso-number-format: "\@"; } 
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="10" class="title">LAPORAN DATA SIMPANAN KPN SRI UTAMA KECAMATAN DENPASAR UTARA</td>
        </tr>
        <tr>
            <td colspan="10" class="subtitle">Jalan Mulawarman Nomor 5 Denpasar Utara, Kota Denpasar, Bali</td>
        </tr>
        <tr>
            <td colspan="10" class="info">
                Periode Transaksi: <?= $teksPeriode; ?> | Filter: <?= $teksSekolah; ?> | Diunduh pada: <?= $waktuUnduh; ?>
            </td>
        </tr>
        <tr>
            <td colspan="10"></td> </tr>
        <tr>
            <th class="bg-primary">No</th>
            <th class="bg-primary">Tanggal Transaksi</th>
            <th class="bg-primary">NIK</th>
            <th class="bg-primary">Nama Anggota</th>
            <th class="bg-primary">Unit Kerja</th>
            <th class="bg-primary">Jenis Simpanan</th>
            <th class="bg-primary">Periode Alokasi</th>
            <th class="bg-primary">Nominal (Rp)</th>
            <th class="bg-primary">Keterangan</th>
            <th class="bg-primary">Petugas Kasir</th>
        </tr>
        
        <?php if(empty($simpanan)): ?>
        <tr>
            <td colspan="10" class="text-center">Tidak ada transaksi pada periode ini.</td>
        </tr>
        <?php else: ?>
            <?php 
                $no = 1; 
                $totalNominal = 0;
                foreach ($simpanan as $row) : 
                    // Logika format teks periode
                    $periode = '-';
                    if ($row['periode_bulan'] && $row['periode_tahun']) {
                        $periode = $namaBulan[(int)$row['periode_bulan']] . ' ' . $row['periode_tahun'];
                    }
                    $totalNominal += $row['nominal'];
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal_transaksi'])); ?></td>
                <td class="text-nik"><?= $row['nik']; ?></td>
                <td><?= $row['nama_anggota']; ?></td>
                <td><?= $row['nama_sekolah']; ?></td>
                <td><?= $row['nama_simpanan']; ?></td>
                <td class="text-center"><?= $periode; ?></td>
                <td class="text-right"><?= $row['nominal']; ?></td>
                <td><?= $row['keterangan'] ? $row['keterangan'] : '-'; ?></td>
                <td class="text-center"><?= $row['nama_petugas'] ? $row['nama_petugas'] : 'Sistem'; ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="7" class="text-right" style="font-weight: bold;">TOTAL SIMPANAN MASUK:</td>
                <td class="text-right" style="font-weight: bold; background-color: #f2f2f2;"><?= number_format($totalNominal, 2, '.', ''); ?></td>
                <td colspan="2"></td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>