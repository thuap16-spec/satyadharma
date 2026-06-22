<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Slip SHU - KPN Sri Utama <?= $tahun_aktif; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', Times, serif; background: #e9ecef; color: #000; }
        
        /* Desain Kotak Slip */
        .slip-container {
            background: #fff;
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 25px 40px;
            border: 2px solid #333;
            border-radius: 10px;
            page-break-inside: avoid; /* Anti terpotong halaman */
            margin-bottom: 25px;
        }
        
        /* Garis Gunting (Cut Line) */
        .garis-potong {
            text-align: center;
            border-top: 2px dashed #888;
            margin: 20px auto 35px auto;
            color: #666;
            font-size: 13px;
            max-width: 800px;
            position: relative;
        }
        .garis-potong i { position: absolute; top: -11px; left: 50%; transform: translateX(-50%); background: #e9ecef; padding: 0 10px; }

        @media print {
            body { background: #fff; }
            .d-print-none { display: none !important; }
            .slip-container { border: 1px solid #000; box-shadow: none; margin: 10mm auto; border-radius: 0; }
            .garis-potong i { background: #fff; }
        }
    </style>
</head>
<body>
    <div class="text-center my-4 d-print-none">
        <button onclick="window.print()" class="btn btn-primary shadow-sm btn-lg"><i class="fas fa-print"></i> Cetak Semua Slip ke Printer</button>
        <button onclick="window.close()" class="btn btn-secondary shadow-sm btn-lg ml-2">Tutup Halaman</button>
    </div>

    <?php foreach($rekap_shu as $row): ?>
        <div class="slip-container shadow-sm">
            <div class="text-center border-bottom pb-2 mb-3">
                <h4 class="font-weight-bold mb-1 text-uppercase" style="letter-spacing: 1px;">Slip Bukti Penerimaan SHU</h4>
                <h5 class="mb-0">KPN Sri Utama Denpasar Utara</h5>
                <span class="text-muted">Tahun Buku <?= $tahun_aktif; ?></span>
            </div>
            
            <div class="row mb-3">
                <div class="col-8">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><td width="35%" class="pb-0">Nama Anggota</td><td width="5%" class="pb-0">:</td><td class="font-weight-bold pb-0" style="font-size: 1.1rem;"><?= $row['nama_anggota']; ?></td></tr>
                        <tr><td class="pt-0">Nomor Induk / NIP</td><td class="pt-0">:</td><td class="pt-0"><?= $row['nip'] ?: '-'; ?></td></tr>
                    </table>
                </div>
                <div class="col-4 text-right">
                    <small>Dicetak: <?= date('d M Y'); ?></small>
                </div>
            </div>

            <table class="table table-bordered table-sm text-dark mb-4">
                <thead class="bg-light">
                    <tr>
                        <th class="align-middle">Keterangan Sumber SHU</th>
                        <th class="text-right align-middle" width="35%">Nominal Dibagikan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="pl-3">1. Jasa Modal (Simpanan)</td>
                        <td class="text-right">Rp <?= number_format($row['jasa_modal'], 2, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <td class="pl-3">2. Jasa Anggota (Partisipasi Pinjaman)</td>
                        <td class="text-right">Rp <?= number_format($row['jasa_anggota'], 2, ',', '.'); ?></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr style="border-top: 2px solid #000;">
                        <td class="text-right font-weight-bold text-uppercase py-2" style="font-size: 1.1rem;">Total Bersih Diterima:</td>
                        <td class="text-right font-weight-bold py-2" style="font-size: 1.2rem; background-color: #f8f9fa;">Rp <?= number_format($row['total_shu'], 2, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>

            <div class="row mt-2">
                <div class="col-6 text-center">
                    <p class="mb-5">Tanda Terima Anggota,</p>
                    <p class="font-weight-bold mb-0" style="text-decoration: underline;">( <?= $row['nama_anggota']; ?> )</p>
                </div>
                <div class="col-6 text-center">
                    <p class="mb-5">Denpasar, ...................... <?= date('Y'); ?><br>Ketua / Bendahara Koperasi,</p>
                    <p class="font-weight-bold mb-0" style="text-decoration: underline;">( .......................................... )</p>
                </div>
            </div>
        </div>
        
        <div class="garis-potong d-print-block"><i>✂️ Gunting di sini ✂️</i></div>
    <?php endforeach; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>
</body>
</html>