<?php
// File murni HTML yang akan dikonversi menjadi Excel oleh Browser
?>
<table border="1" width="100%">
    <thead>
        <tr>
            <th colspan="11" style="text-align: center; font-size: 16px; font-weight: bold;">
                DAFTAR ANGGOTA KPN SRI UTAMA KECAMATAN DENPASAR UTARA
            </th>
        </tr>
        <tr>
            <th colspan="11" style="text-align: center; font-size: 14px;">
                Jalan Mulawarman Nomor 5 Denpasar Utara, Kota Denpasar, Bali
            </th>
        </tr>
        <tr>
            <th colspan="11" style="text-align: center; font-size: 12px; font-style: italic;">
                Diunduh pada: <?= date('d F Y H:i'); ?> WITA
            </th>
        </tr>
        <tr>
            <th colspan="11"></th> </tr>

        <tr style="background-color: #4e73df; color: #ffffff; font-weight: bold; text-align: center;">
            <th>No</th>
            <th>NIK</th>
            <th>NIP</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Unit Kerja</th>
            <th>Jabatan</th>
            <th>Nomor HP</th>
            <th>Alamat</th>
            <th>Status</th>
            <th>Bergabung</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; foreach($anggota as $row): ?>
        <tr>
            <td style="text-align: center;"><?= $i++; ?></td>
            <td style="mso-number-format:'\@';"><?= $row['nik']; ?></td>
            <td style="mso-number-format:'\@';"><?= $row['nip'] ? $row['nip'] : '-'; ?></td>
            <td><?= $row['nama_anggota']; ?></td>
            <td><?= $row['jenis_kelamin']; ?></td>
            <td><?= $row['nama_sekolah']; ?></td>
            <td><?= $row['jabatan']; ?></td>
            <td style="mso-number-format:'\@';"><?= $row['no_hp']; ?></td>
            <td><?= $row['alamat']; ?></td>
            <td style="text-align: center;"><?= $row['status_aktif']; ?></td>
            <td style="mso-date-format:'\@';"><?= $row['tanggal_bergabung']; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>