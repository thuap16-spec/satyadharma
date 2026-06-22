<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Courier New', Courier, monospace; /* Font ala struk kasir/bank */
            background-color: #525659;
            color: #000;
        }
        .kwitansi-box {
            background-color: #fff;
            width: 210mm; /* Lebar A4 */
            min-height: 100mm; /* Setengah A4 (Kwitansi) */
            margin: 40px auto;
            padding: 30px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.4);
            position: relative;
            border: 1px solid #ddd;
        }
        .kop-kwitansi {
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .tabel-info td {
            padding: 5px 10px;
            vertical-align: top;
            font-size: 14px;
        }
        .tabel-info td.label {
            font-weight: bold;
            width: 25%;
        }
        .nominal-box {
            background-color: #f8f9fa;
            border: 2px solid #000;
            padding: 10px 20px;
            font-size: 20px;
            font-weight: bold;
            display: inline-block;
            letter-spacing: 2px;
        }
        .stempel-lunas {
            position: absolute;
            top: 50%;
            left: 60%;
            transform: translate(-50%, -50%) rotate(-15deg);
            font-size: 60px;
            color: rgba(220, 53, 69, 0.2);
            border: 5px solid rgba(220, 53, 69, 0.2);
            padding: 10px 20px;
            font-weight: 900;
            letter-spacing: 5px;
            pointer-events: none; /* Agar tidak menghalangi klik teks */
            z-index: 0;
        }
        .area-tombol {
            text-align: center;
            margin-top: 20px;
            margin-bottom: -20px;
        }
        @media print {
            body { background-color: #fff; }
            .kwitansi-box { margin: 0; box-shadow: none; border: none; width: 100%; }
            .area-tombol { display: none; }
            @page { size: A4 portrait; margin: 1cm; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="area-tombol">
    <button class="btn btn-primary shadow font-weight-bold px-4 py-2" onclick="window.print()">
        <i class="fas fa-print mr-2"></i> Cetak Kwitansi
    </button>
</div>

<div class="kwitansi-box">
    
    <div class="stempel-lunas">TERBAYAR</div>

    <div class="row kop-kwitansi align-items-center" style="position: relative; z-index: 1;">
        <div class="col-2 text-center">
            <img src="/uploads/logo-koperasi.png" alt="Logo Koperasi" style="width: 70px;">
        </div>
        <div class="col-6">
            <h5 class="mb-0 font-weight-bold">KPN SRI UTAMA</h5>
            <small>Jl. Mulawarman No. 5 Denpasar Utara</small><br>
            <small>Tlp: (0361) 123456</small>
        </div>
        <div class="col-4 text-right">
            <h5 class="mb-0 font-weight-bold" style="text-decoration: underline;">BUKTI PEMBAYARAN</h5>
            <small>No. Ref: TRX-ANG/<?= date('ymd', strtotime($angsuran['tanggal_bayar'])); ?>/<?= str_pad($angsuran['id_angsuran'], 4, '0', STR_PAD_LEFT); ?></small>
        </div>
    </div>

    <div class="row" style="position: relative; z-index: 1;">
        <div class="col-12">
            <table class="table-borderless w-100 tabel-info">
                <tr>
                    <td class="label">Telah Terima Dari</td>
                    <td width="2%">:</td>
                    <td style="font-size: 16px; font-weight: bold;"><?= strtoupper($angsuran['nama_anggota']); ?> <small>(NIK: <?= $angsuran['nik']; ?>)</small></td>
                </tr>
                <tr>
                    <td class="label">Untuk Pembayaran</td>
                    <td>:</td>
                    <td>Angsuran <strong>Bulan Ke-<?= $angsuran['angsuran_ke']; ?></strong> - Program <?= $angsuran['nama_pinjaman']; ?></td>
                </tr>
                <tr>
                    <td class="label">Tanggal Bayar</td>
                    <td>:</td>
                    <td><?= date('d/m/Y', strtotime($angsuran['tanggal_bayar'])); ?></td>
                </tr>
                <?php if($angsuran['denda'] > 0): ?>
                <tr>
                    <td class="label">Keterlambatan / Denda</td>
                    <td>:</td>
                    <td class="text-danger">Rp <?= number_format($angsuran['denda'], 2, ',', '.'); ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td class="label">Sisa Hutang Saat Ini</td>
                    <td>:</td>
                    <td class="font-weight-bold">Rp <?= number_format($sisa_hutang, 2, ',', '.'); ?></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="row mt-4 align-items-end" style="position: relative; z-index: 1;">
        <div class="col-6">
            <div class="nominal-box shadow-sm">
                Rp <?= number_format($angsuran['jumlah_bayar'] + $angsuran['denda'], 2, ',', '.'); ?>
            </div>
            <div class="mt-2 ml-2 small font-italic text-muted">*Kwitansi ini sah jika telah ditandatangani oleh kasir/petugas koperasi.</div>
        </div>
        <div class="col-6 text-center">
            <p class="mb-4">Kasir / Petugas Penerima</p>
            <br>
            <p class="font-weight-bold mb-0"><u><?= $angsuran['nama_petugas'] ? $angsuran['nama_petugas'] : 'Administrator'; ?></u></p>
        </div>
    </div>

</div>

</body>
</html>