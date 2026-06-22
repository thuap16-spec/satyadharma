<?php
// Header wajib untuk memaksa browser mengunduh file sebagai Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Buku_Besar_Kas_" . date('Y-m-d') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-weight-bold { font-weight: bold; }
        .bg-light { background-color: #f8f9fc; }
        table { border-collapse: collapse; width: 100%; font-family: sans-serif; }
        th, td { border: 1px solid #000000; padding: 6px; }
        th { background-color: #d1d3e2; color: #000; }
        /* Trik agar text angka (seperti NIK) tidak menjadi format scientific di Excel */
        .str { mso-number-format: \@; } 
    </style>
</head>
<body>

    <h2 class="text-center">LAPORAN BUKU BESAR KAS KOPERASI</h2>
    
    <p>
        <strong>Periode Tanggal:</strong> <?= (!empty($tgl_awal) && !empty($tgl_akhir)) ? date('d/m/Y', strtotime($tgl_awal)) . ' s.d ' . date('d/m/Y', strtotime($tgl_akhir)) : 'Semua Waktu'; ?><br>
        <strong>Filter Kategori:</strong> <?= (!empty($kategori) && $kategori !== 'Semua') ? $kategori : 'Semua Kategori'; ?>
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Kas Masuk (Debit)</th>
                <th>Kas Keluar (Kredit)</th>
                <th>Saldo Terakhir</th>
                <th>Petugas / User</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $no = 1;
                $saldoRunning = 0; 
                $totalDebit = 0;
                $totalKredit = 0;

                foreach ($arus_kas as $row) : 
                    // PERBAIKAN: Ubah desimal dari database menjadi integer murni agar membuang '.00'
                    $nominal = (int)$row['nominal'];

                    // Kalkulasi akuntansi menggunakan integer murni
                    if ($row['jenis_kas'] == 'Masuk') {
                        $saldoRunning += $nominal;
                        $totalDebit += $nominal;
                        $debit = $nominal;
                        $kredit = 0;
                    } else {
                        $saldoRunning -= $nominal;
                        $totalKredit += $nominal;
                        $debit = 0;
                        $kredit = $nominal;
                    }
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                <td><?= $row['kategori']; ?></td>
                <td><?= $row['keterangan']; ?></td>
                
                <td class="text-right"><?= $debit; ?></td>
                <td class="text-right"><?= $kredit; ?></td>
                <td class="text-right font-weight-bold bg-light"><?= $saldoRunning; ?></td>
                
                <td class="text-center"><?= $row['nama_petugas'] ? $row['nama_petugas'] : 'Sistem'; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-right font-weight-bold">TOTAL KESELURUHAN:</th>
                <th class="text-right font-weight-bold"><?= $totalDebit; ?></th>
                <th class="text-right font-weight-bold"><?= $totalKredit; ?></th>
                <th class="text-right font-weight-bold bg-light"><?= $saldoRunning; ?></th>
                <th></th>
            </tr>
        </tfoot>
    </table>

</body>
</html>