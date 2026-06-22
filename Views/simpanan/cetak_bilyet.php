<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?> - BLY-<?= str_pad($trx['id_simpanan'], 5, '0', STR_PAD_LEFT); ?></title>
    <style>
        /* Mengatur orientasi kertas ke A5 Landscape dengan margin 1cm */
        @page { 
            size: A5 landscape; 
            margin: 1cm; 
        }
        
        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            background-color: #525659;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        
        /* Kertas Sertifikat disesuaikan ke resolusi A5 dikurangi margin (190mm x 128mm) */
        .certificate-paper {
            background-color: #fff;
            width: 190mm;
            min-height: 128mm;
            padding: 5mm;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            box-sizing: border-box;
            position: relative;
            overflow: hidden; 
        }

        /* Bingkai Sertifikat */
        .certificate-border {
            border: 6px double #16a085;
            padding: 5mm 10mm;
            height: 100%;
            box-sizing: border-box;
            position: relative;
            background: radial-gradient(circle, #ffffff 40%, #f4f9f8 100%);
            z-index: 1;
        }

        /* WATERMARK LOGO KOPERASI */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px; /* Diperkecil menyesuaikan A5 */
            height: 400px;
            background-image: url('/uploads/logo-koperasi.png');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.08; 
            z-index: 0; 
            pointer-events: none; 
        }

        .header, .content, .footer-signatures {
            position: relative;
            z-index: 2;
        }

        .certificate-border::before, .certificate-border::after {
            content: ''; position: absolute; width: 30px; height: 30px; border: 2px solid #16a085;
        }
        .certificate-border::before { top: 4px; left: 4px; border-right: none; border-bottom: none; }
        .certificate-border::after { bottom: 4px; right: 4px; border-left: none; border-top: none; }

        .header {
            text-align: center;
            border-bottom: 2px solid #16a085;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h1 { margin: 0; font-size: 24px; color: #2c3e50; letter-spacing: 2px; text-transform: uppercase; }
        .header p { margin: 3px 0 0; font-size: 11px; color: #555; font-family: 'Arial', sans-serif; }
        .no-trx { position: absolute; top: 0; right: 0; font-family: 'Courier New', monospace; color: #c0392b; font-weight: bold; font-size: 13px; }

        .content { text-align: center; padding: 0 10px; }
        .content p.intro { font-size: 14px; color: #333; margin-bottom: 10px; font-style: italic; }
        .member-name { font-size: 22px; font-weight: bold; color: #2c3e50; margin: 5px 0; text-transform: uppercase; text-decoration: underline; text-decoration-color: #16a085; }
        .member-nik { font-size: 12px; color: #555; margin-bottom: 15px; font-family: 'Arial', sans-serif; }
        .details { font-size: 14px; margin-bottom: 10px; line-height: 1.5; }
        
        .nominal-box {
            background-color: #fcfcfc; border: 2px dashed #16a085; padding: 10px 40px; font-size: 24px; font-weight: bold; color: #27ae60;
            display: inline-block; border-radius: 8px; margin: 5px 0 15px; letter-spacing: 1px; box-shadow: inset 0 0 10px rgba(22, 160, 133, 0.1);
        }

        .footer-signatures { display: flex; justify-content: space-between; margin-top: 5px; text-align: center; font-family: 'Arial', sans-serif; }
        .sig-box { width: 32%; font-size: 11px; color: #333; }
        .sig-date { margin-bottom: 5px; }
        .sig-line { margin-top: 50px; border-bottom: 1px solid #333; width: 85%; margin-left: auto; margin-right: auto; margin-bottom: 5px; }
        .sig-name { font-weight: bold; margin: 0; text-transform: uppercase; }

        .editable-name {
            display: inline-block;
            min-width: 120px;
            cursor: text;
            border-bottom: 1px dashed transparent;
            transition: all 0.2s;
            padding: 0 5px;
        }
        .editable-name:hover, .editable-name:focus {
            background-color: rgba(241, 196, 15, 0.2);
            border-bottom: 1px dashed #f39c12;
            outline: none;
            border-radius: 3px;
        }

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
            font-family: 'Arial', sans-serif;
            transition: background 0.3s;
            z-index: 999;
        }
        .btn-print:hover { background-color: #219653; }
        
        .instruction-toast {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #f39c12;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            font-family: 'Arial', sans-serif;
            font-size: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            z-index: 999;
            animation: fadeOut 8s forwards;
            animation-delay: 3s;
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; visibility: hidden; }
        }

        /* PENGATURAN CETAK (Memaksa background dan resolusi) */
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            body { background-color: transparent; }
            .certificate-paper { box-shadow: none; width: 100%; margin: 0; padding: 0; }
            .btn-print, .instruction-toast { display: none !important; }
            .editable-name { border-bottom: none !important; background-color: transparent !important; }
        }
    </style>
</head>
<body>

    <div class="instruction-toast">
        💡 <strong>Tips:</strong> Klik nama Ketua Koperasi di kanan bawah untuk mengedit sebelum mencetak.
    </div>

    <div class="certificate-paper">
        <div class="certificate-border">
            
            <div class="watermark"></div> <div class="header">
                <h1>Sertifikat Bilyet Simpanan</h1>
                <p>KPN SRI UTAMA | Jalan Mulawarman Nomor 5 Denpasar Utara, Kota Denpasar</p>
                <div class="no-trx">No. BLY-<?= str_pad($trx['id_simpanan'], 5, '0', STR_PAD_LEFT); ?></div>
            </div>

            <div class="content">
                <p class="intro">Telah tercatat dalam tata usaha KPN Sri Utama, penempatan dana dari:</p>
                
                <div class="member-name"><?= strtoupper($trx['nama_anggota']); ?></div>
                <div class="member-nik">NIP / NIK: <?= $trx['nik']; ?></div>

                <div class="details">
                    Sebagai penempatan <strong><?= strtoupper($trx['nama_simpanan']); ?></strong> 
                    <?= $trx['keterangan'] ? '<br><span style="font-size: 13px; color: #555;">(' . $trx['keterangan'] . ')</span>' : ''; ?>
                    <br>dengan nilai nominal sebesar:
                </div>

                <div class="nominal-box">
                    Rp <?= number_format($trx['nominal'], 0, ',', '.'); ?>
                </div>
            </div>

            <div class="footer-signatures">
                <div class="sig-box">
                    <div class="sig-date">&nbsp;</div>
                    Penyetor / Anggota,
                    <div class="sig-line"></div>
                    <p class="sig-name"><?= strtoupper($trx['nama_anggota']); ?></p>
                </div>
                
                <div class="sig-box">
                    <div class="sig-date">&nbsp;</div>
                    Kasir / Penerima,
                    <div class="sig-line"></div>
                    <p class="sig-name"><?= $trx['nama_petugas'] ? strtoupper($trx['nama_petugas']) : 'SISTEM ADMIN'; ?></p>
                </div>

                <div class="sig-box">
                    <?php 
                        $bulanIndo = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        $tgl = date('j', strtotime($trx['tanggal_transaksi']));
                        $bln = $bulanIndo[(int)date('n', strtotime($trx['tanggal_transaksi']))];
                        $thn = date('Y', strtotime($trx['tanggal_transaksi']));
                    ?>
                    <div class="sig-date">Denpasar, <?= $tgl . ' ' . $bln . ' ' . $thn; ?></div>
                    Ketua Koperasi,
                    <div class="sig-line"></div>
                    
                    <p class="sig-name editable-name" contenteditable="true" spellcheck="false" title="Klik untuk mengedit nama">I MADE MUDIARTANA</p> 
                </div>
            </div>

        </div>
    </div>

    <button class="btn-print" onclick="window.print()">🖨️ Cetak Bilyet</button>

</body>
</html>