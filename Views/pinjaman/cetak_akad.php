<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        /* 1. Pengaturan Latar Belakang (Layar Abu-abu) */
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background-color: #525659; /* Warna abu-abu ala PDF Viewer */
            font-size: 11pt;
            line-height: 1.5;
        }
        
        /* 2. Pengaturan Kertas Simulasi (A4) */
        .kertas-a4 {
            background-color: #fff;
            width: 210mm; /* Lebar standar A4 */
            min-height: 297mm; /* Tinggi standar A4 */
            margin: 40px auto; /* Posisi di tengah layar */
            padding: 2cm; /* Margin/Jarak teks ke tepi kertas */
            box-shadow: 0 8px 16px rgba(0,0,0,0.4); /* Efek bayangan kertas */
            position: relative;
        }

        .kop-surat {
            border-bottom: 4px double #000; /* Garis bawah ganda khas surat resmi */
            margin-bottom: 25px;
            padding-bottom: 15px;
        }
        .kop-surat h4, .kop-surat h6 {
            margin: 0;
            font-weight: bold;
        }
        .kop-surat p {
            margin: 0;
            font-size: 10pt;
        }
        .judul-surat {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
            font-size: 14pt;
        }
        .table-rincian td {
            padding: 4px 8px;
            border-bottom: 1px dotted #ccc;
        }
        .ttd-area {
            margin-top: 40px;
            page-break-inside: avoid; /* Mencegah area TTD terpotong ke halaman 2 */
        }
        .materai-box {
            width: 80px;
            height: 40px;
            border: 1px dashed #000;
            text-align: center;
            line-height: 40px;
            font-size: 8pt;
            color: #666;
            margin: 0 auto;
        }

        /* Pembungkus Tombol Cetak agar di luar kertas */
        .area-tombol {
            text-align: center;
            margin-top: 20px;
            margin-bottom: -20px;
        }

        /* 3. Aturan Khusus Saat Dokumen Benar-benar Dicetak ke Printer */
        @media print {
            body { 
                background-color: #fff; /* Hilangkan abu-abu */
            }
            .kertas-a4 {
                margin: 0; 
                box-shadow: none; /* Hilangkan bayangan */
                padding: 0; /* Hilangkan padding virtual, serahkan ke margin printer */
                width: auto; 
                min-height: auto; 
            }
            .area-tombol { display: none; /* Sembunyikan tombol saat dicetak */ }
            @page { size: A4 portrait; margin: 1.5cm; } /* Margin asli kertas di printer */
        }
    </style>
</head>
<body onload="window.print()">

<div class="area-tombol">
    <button class="btn btn-primary shadow font-weight-bold px-4 py-2" onclick="window.print()">
        <i class="fas fa-print mr-2"></i> Cetak Dokumen Ke Printer
    </button>
</div>

<div class="kertas-a4">
    
    <div class="row kop-surat align-items-center">
        <div class="col-2 text-center">
            <img src="/uploads/logo-koperasi.png" alt="Logo KPN Sri Utama" style="width: 90px; max-height: 100px; object-fit: contain;">
        </div>
        
        <div class="col-8 text-center">
            <h4 class="mb-1" style="font-weight: 900; letter-spacing: 1px;">KOPERASI PEGAWAI NEGERI (KPN) SRI UTAMA</h4>
            <h6 class="mb-1" style="font-weight: bold; letter-spacing: 0.5px;">KECAMATAN DENPASAR UTARA</h6>
            <p class="mb-0">Jalan Mulawarman Nomor 5 Denpasar Utara, Kota Denpasar, Bali</p>
        </div>
        
        <div class="col-2"></div>
    </div>

    <div class="judul-surat">
        SURAT PERJANJIAN PINJAMAN (AKAD KREDIT)
    </div>

    <?php
        $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $namaBln = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $waktu = strtotime($pinjaman['tanggal_pengajuan']);
        $hariIndo = $namaHari[date('w', $waktu)];
        $tanggalIndo = date('d', $waktu) . ' ' . $namaBln[date('n', $waktu)] . ' ' . date('Y', $waktu);
    ?>
    <p class="text-justify">Pada hari ini, <strong><?= $hariIndo . ', ' . $tanggalIndo; ?></strong>, yang bertanda tangan di bawah ini:</p>

    <table class="table-borderless w-100 mb-3 ml-3">
        <tr>
            <td width="30%">Nama Lembaga</td>
            <td width="2%">:</td>
            <td><strong>KPN SRI UTAMA DENPASAR UTARA</strong></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>Jalan Mulawarman Nomor 5 Denpasar Utara</td>
        </tr>
    </table>
    <p class="ml-3 mb-3">Selanjutnya disebut sebagai <strong>PIHAK PERTAMA</strong>.</p>

    <table class="table-borderless w-100 mb-3 ml-3">
        <tr>
            <td width="30%">Nama Anggota</td>
            <td width="2%">:</td>
            <td><strong><?= $pinjaman['nama_anggota']; ?></strong></td>
        </tr>
        <tr>
            <td>NIK / NIP</td>
            <td>:</td>
            <td><?= $pinjaman['nik']; ?> / <?= $pinjaman['nip'] ? $pinjaman['nip'] : '-'; ?></td>
        </tr>
        <tr>
            <td>Unit Kerja</td>
            <td>:</td>
            <td><?= $pinjaman['nama_sekolah']; ?> (<?= $pinjaman['jabatan']; ?>)</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td><?= $pinjaman['alamat'] ? $pinjaman['alamat'] : '-'; ?></td>
        </tr>
        <tr>
            <td>No. Telepon / HP</td>
            <td>:</td>
            <td><?= $pinjaman['no_hp'] ? $pinjaman['no_hp'] : '-'; ?></td>
        </tr>
    </table>
    <p class="ml-3 mb-4">Selanjutnya disebut sebagai <strong>PIHAK KEDUA</strong>.</p>

    <p class="text-justify">Kedua belah pihak sepakat untuk mengadakan perjanjian pinjaman uang dengan rincian, syarat, dan ketentuan sebagai berikut:</p>

    <h6 class="font-weight-bold">PASAL 1: RINCIAN PINJAMAN</h6>
    <table class="table-rincian w-100 ml-3 mb-4">
        <tr>
            <td width="30%">Program Pinjaman</td>
            <td width="2%">:</td>
            <td class="font-weight-bold"><?= $pinjaman['nama_pinjaman']; ?></td>
        </tr>
        <tr>
            <td>Plafon Pinjaman (Kotor)</td>
            <td>:</td>
            <td class="font-weight-bold">Rp <?= number_format($pinjaman['nominal_pinjaman'], 2, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>Potongan Pencairan</td>
            <td>:</td>
            <td class="text-danger">Rp <?= number_format($pinjaman['potongan_pencairan'], 2, ',', '.'); ?> <small><i>(Admin: Rp <?= number_format($pinjaman['biaya_admin'], 2, ',', '.'); ?>, Provisi: <?= str_replace('.', ',', $pinjaman['biaya_provisi_persen']); ?>%)</i></small></td>
        </tr>
        <tr>
            <td><strong>Diterima Bersih</strong></td>
            <td>:</td>
            <td><strong>Rp <?= number_format($pinjaman['pencairan_bersih'], 2, ',', '.'); ?></strong></td>
        </tr>
        <tr>
            <td>Jangka Waktu (Tenor)</td>
            <td>:</td>
            <td><?= $pinjaman['lama_tenor']; ?> Bulan</td>
        </tr>
        <tr>
            <td>Sistem Bunga</td>
            <td>:</td>
            <td><?= $pinjaman['tipe_bunga']; ?> (<?= str_replace('.', ',', $pinjaman['bunga_persen']); ?>% / Bulan)</td>
        </tr>
        <tr>
            <td><strong>Angsuran Pokok per Bulan</strong></td>
            <td>:</td>
            <td><strong>Rp <?= number_format($pinjaman['angsuran_pokok'], 2, ',', '.'); ?></strong></td>
        </tr>
    </table>

    <h6 class="font-weight-bold">PASAL 2: KETENTUAN PEMBAYARAN</h6>
    <ol class="text-justify pl-4">
        <li class="mb-2">PIHAK KEDUA wajib melakukan pembayaran angsuran pokok ditambah jasa/bunga setiap bulannya sesuai dengan sistem yang telah disepakati.</li>
        <li class="mb-2">Pembayaran selambat-lambatnya dilakukan pada tanggal 10 setiap bulannya melalui Bendahara Koperasi atau transfer ke rekening resmi Koperasi.</li>
        <li class="mb-2">Apabila PIHAK KEDUA menunggak angsuran, maka bersedia dikenakan sanksi/denda sesuai dengan Peraturan/AD-ART Koperasi yang berlaku.</li>
        <li class="mb-2">PIHAK KEDUA tidak diperkenankan mengajukan pinjaman baru sebelum pinjaman ini dinyatakan Lunas.</li>
    </ol>

    <p class="text-justify mt-4">Demikian Surat Perjanjian ini dibuat dalam keadaan sadar dan tanpa paksaan dari pihak manapun, untuk dapat dipergunakan sebagaimana mestinya.</p>

    <div class="row ttd-area text-center mt-5">
        <div class="col-6">
            <p class="mb-5"><strong>PIHAK PERTAMA</strong><br>KPN Sri Utama</p>
            <br>
            <p class="mt-4 font-weight-bold"><u>( .................................................. )</u><br><small>Ketua / Pengurus Koperasi</small></p>
        </div>
        <div class="col-6">
            <p class="mb-2">Denpasar, <?= date('d') . ' ' . $namaBln[date('n')] . ' ' . date('Y'); ?><br><strong>PIHAK KEDUA</strong><br>Peminjam</p>
            <div class="materai-box">MATERAI</div>
            <p class="mt-2 font-weight-bold"><u><?= $pinjaman['nama_anggota']; ?></u><br><small>NIK: <?= $pinjaman['nik']; ?></small></p>
        </div>
    </div>

</div>
</body>
</html>