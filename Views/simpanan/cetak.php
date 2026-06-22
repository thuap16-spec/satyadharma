<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?> - TRX-<?= str_pad($trx['id_simpanan'], 5, '0', STR_PAD_LEFT); ?></title>
    <style>
        /* Memaksa orientasi A5 murni dan menghilangkan margin liar browser */
        @page { 
            size: 148mm 210mm; 
            margin: 0mm; 
        }

        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
        }

        body {
            font-family: 'Arial', Helvetica, sans-serif;
            font-size: 13px;
            color: #333;
            background-color: #525659; /* Background layar */
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px;
        }

        /* Ukuran container sekarang murni A5 (148 x 210 mm) */
        .struk-container {
            background-color: #fff;
            width: 148mm;  
            height: 210mm; 
            padding: 15mm; /* Margin 1.5cm diatur dari dalam kertas */
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: 1px solid #ccc;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* WATERMARK LOGO DI TENGAH */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 350px;
            height: 350px;
            background-image: url('/uploads/logo-koperasi.png');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.1; 
            z-index: 0; 
            pointer-events: none; 
        }

        .content-wrapper {
            position: relative;
            z-index: 2;
            flex: 1 1 auto; 
        }

        /* KOP SURAT RATA TENGAH */
        .header {
            text-align: center;
            border-bottom: 3px double #2c3e50;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        .header img.logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            display: block;
            margin: 0 auto 8px auto;
        }
        .header-text h3 {
            margin: 0 0 4px 0;
            font-size: 22px;
            color: #2c3e50;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .header-text p {
            margin: 0;
            font-size: 12px;
            color: #555;
            line-height: 1.3;
        }

        .title-doc {
            text-align: center;
            font-weight: bold;
            font-size: 15px;
            color: #2c3e50;
            margin: 10px 0 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* TABEL INFORMASI */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .info-table td {
            padding: 7px 0; 
            vertical-align: top;
            line-height: 1.4;
        }
        .info-table td.label {
            width: 32%;
            font-weight: bold;
            color: #444;
        }
        .info-table td.separator {
            width: 3%;
            text-align: center;
        }
        .info-table td.value {
            width: 65%;
            color: #111;
        }

        /* KOTAK NOMINAL */
        .nominal-box {
            background-color: #f8f9fa;
            border: 1px solid #27ae60;
            border-left: 5px solid #27ae60;
            padding: 12px 15px;
            margin: 15px 0 25px;
            font-size: 17px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            color: #2c3e50;
            border-radius: 4px;
        }

        /* AREA TANDA TANGAN */
        .signature-area {
            display: flex;
            justify-content: space-between;
            text-align: center;
            margin-top: 10px;
        }
        .signature-box {
            width: 45%;
            font-size: 12px;
        }
        .signature-line {
            margin-top: 55px; 
            border-bottom: 1px solid #333;
            width: 85%;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 5px;
        }

        /* FOOTER MENEMPEL DI BAWAH KERTAS */
        .footer {
            position: absolute;
            bottom: 15mm; /* Mengikuti batas padding margin 1.5cm */
            left: 15mm;
            right: 15mm;
            z-index: 2;
            text-align: center;
            font-size: 10px;
            color: #777;
            border-top: 1px dashed #ddd;
            padding-top: 10px;
        }

        /* TOMBOL CETAK MELAYANG */
        .btn-print {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #27ae60;
            color: white;
            border: none;
            padding: 15px 25px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            transition: background 0.3s;
            z-index: 999;
        }
        .btn-print:hover { background-color: #219653; }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            body { 
                background-color: transparent; 
                padding: 0; 
            }
            .struk-container { 
                box-shadow: none; 
                border: none; 
                margin: 0;
                width: 148mm !important; /* Paksa 100% A5 saat print */
                height: 210mm !important; 
            }
            .btn-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="struk-container">
        <div class="watermark"></div>

        <div class="content-wrapper">
            
            <div class="header">
                <img src="/uploads/logo-koperasi.png" alt="Logo" class="logo">
                <div class="header-text">
                    <h3>KPN SRI UTAMA</h3>
                    <p>Jalan Mulawarman Nomor 5 Denpasar Utara, Kota Denpasar</p>
                </div>
            </div>

            <div class="title-doc">
                <span>BUKTI SETORAN SIMPANAN</span>
            </div>

            <table class="info-table">
                <tr>
                    <td class="label">No. Transaksi</td>
                    <td class="separator">:</td>
                    <td class="value font-weight-bold">TRX-<?= str_pad($trx['id_simpanan'], 5, '0', STR_PAD_LEFT); ?></td>
                </tr>
                <tr>
                    <td class="label">Tanggal</td>
                    <td class="separator">:</td>
                    <td class="value"><?= date('d/m/Y', strtotime($trx['tanggal_transaksi'])); ?></td>
                </tr>
                <tr>
                    <td class="label">Penyetor</td>
                    <td class="separator">:</td>
                    <td class="value" style="font-weight: bold;"><?= strtoupper($trx['nama_anggota']); ?></td>
                </tr>
                <tr>
                    <td class="label">NIK / NIP</td>
                    <td class="separator">:</td>
                    <td class="value"><?= $trx['nik']; ?></td>
                </tr>
                <tr>
                    <td class="label">Jenis Simpanan</td>
                    <td class="separator">:</td>
                    <td class="value"><?= strtoupper($trx['nama_simpanan']); ?></td>
                </tr>
                
                <?php 
                    $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; 
                    $periodeBulan = $trx['periode_bulan'] ? $namaBulan[(int)$trx['periode_bulan']] : '-';
                    $periodeTahun = $trx['periode_tahun'] ? $trx['periode_tahun'] : '-';
                ?>
                <tr>
                    <td class="label">Periode</td>
                    <td class="separator">:</td>
                    <td class="value"><?= strtoupper($periodeBulan . ' ' . $periodeTahun); ?></td>
                </tr>
                
                <?php if($trx['keterangan']): ?>
                <tr>
                    <td class="label">Keterangan</td>
                    <td class="separator">:</td>
                    <td class="value" style="font-size: 12px; color: #555;"><?= $trx['keterangan']; ?></td>
                </tr>
                <?php endif; ?>
            </table>

            <div class="nominal-box">
                <span>TOTAL SETORAN</span>
                <span>Rp <?= number_format($trx['nominal'], 0, ',', '.'); ?></span>
            </div>

            <div class="signature-area">
                <div class="signature-box">
                    <p>Penyetor / Anggota,</p>
                    <div class="signature-line"></div>
                    <p style="margin: 0; font-weight: bold;"><?= $trx['nama_anggota']; ?></p>
                </div>
                <div class="signature-box">
                    <p>Petugas / Kasir,</p>
                    <div class="signature-line"></div>
                    <p style="margin: 0; font-weight: bold;"><?= $trx['nama_petugas'] ? $trx['nama_petugas'] : 'Sistem Admin'; ?></p>
                </div>
            </div>

        </div>

        <div class="footer">
            <p style="margin: 0 0 3px 0;">Dokumen ini adalah bukti pembayaran yang sah. Harap disimpan dengan baik.</p>
            <p style="margin: 0; font-style: italic;">Dicetak oleh sistem pada: <?= date('d/m/Y H:i:s'); ?> WITA</p>
        </div>
    </div>

    <button class="btn-print" onclick="window.print()">🖨️ Cetak Kwitansi</button>

</body>
</html>