<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php if(session()->get('role') == 'Anggota'): ?>
    <style>
        .angsuran-header-mobile {
            background: linear-gradient(135deg, #00529C 0%, #003B70 100%);
            padding: 45px 20px 60px 20px;
            border-radius: 0 0 30px 30px;
            color: white;
            margin: -24px -24px 0 -24px;
        }
        .angsuran-card {
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            border: none;
            background: #fff;
            margin-bottom: 20px;
        }
    </style>

    <div class="angsuran-header-mobile text-center">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <a href="/" class="text-white text-decoration-none"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
            <h6 class="font-weight-bold m-0">Tagihan Pinjaman</h6>
            <div style="width: 60px;"></div>
        </div>
    </div>

    <div class="px-2 mb-5" style="margin-top: -30px; position: relative; z-index: 10;">
        <?php if(empty($pinjaman_aktif)): ?>
            <div class="text-center text-muted small py-4 bg-white rounded shadow-sm">Anda tidak memiliki tagihan pinjaman yang sedang berjalan.</div>
        <?php else: ?>
            <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 12px; background-color: #e3f2fd; color: #00529C; font-size: 0.8rem;">
                <i class="fas fa-info-circle mr-2"></i> Ketuk tombol <strong>"Riwayat & Tagihan"</strong> untuk melihat sisa cicilan bulan ini.
            </div>

            <?php foreach($pinjaman_aktif as $row): ?>
                <div class="card angsuran-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <span class="badge <?= $row['warna_badge']; ?> px-3 py-2 shadow-sm" style="border-radius: 10px;"><?= $row['nama_pinjaman']; ?></span>
                        <span class="text-success font-weight-bold text-sm"><i class="fas fa-sync fa-spin mr-1"></i> Berjalan</span>
                    </div>
                    
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-1">Total Plafon Pinjaman</p>
                        <h4 class="font-weight-bold text-gray-800 mb-0">Rp <?= number_format($row['nominal_pinjaman'], 0, ',', '.'); ?></h4>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-4">
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Tenor Total</p>
                            <h6 class="font-weight-bold text-gray-700"><?= $row['lama_tenor']; ?> Bulan</h6>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500 mb-1">Pencairan</p>
                            <h6 class="font-weight-bold text-gray-700"><?= date('d M Y', strtotime($row['tanggal_pengajuan'])); ?></h6>
                        </div>
                    </div>

                    <a href="/angsuran/bayar/<?= $row['id_pinjaman']; ?>" class="btn btn-primary btn-block py-2 shadow-sm font-weight-bold" style="border-radius: 12px;">
                        Riwayat & Tagihan <i class="fas fa-chevron-right ml-1"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

<?php else: ?>

<h1 class="h3 mb-4 text-gray-800">Pembayaran Angsuran</h1>

<div class="card shadow mb-4 border-bottom-success">
    <div class="card-header py-3 bg-white d-flex align-items-center">
        <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-list-ul mr-2"></i>Daftar Pinjaman Aktif (Sedang Berjalan)</h6>
    </div>
    <div class="card-body">
        <div class="alert alert-info border-left-info shadow-sm mb-4">
            <i class="fas fa-info-circle mr-2"></i> Pilih tombol <strong>"Bayar"</strong> pada baris anggota untuk memproses setoran angsuran bulanan.
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Peminjam</th>
                        <th>Program Pinjaman</th>
                        <th>Plafon (Rp)</th>
                        <th>Tenor</th>
                        <th>Tgl Pencairan</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($pinjaman_aktif as $row) : ?>
                    <tr>
                        <td class="text-center align-middle"><?= $i++; ?></td>
                        <td class="align-middle">
                            <div class="font-weight-bold text-gray-800"><?= $row['nama_anggota']; ?></div>
                            <div class="small text-muted">NIK: <?= $row['nik']; ?></div>
                        </td>
                        <td class="text-center align-middle">
                            <span class="badge <?= $row['warna_badge']; ?> px-2 py-1"><?= $row['nama_pinjaman']; ?></span>
                        </td>
                        <td class="text-right align-middle font-weight-bold text-gray-800">
                            <?= number_format($row['nominal_pinjaman'], 0, ',', '.'); ?>
                        </td>
                        <td class="text-center align-middle font-weight-bold">
                            <?= $row['lama_tenor']; ?> Bln
                        </td>
                        <td class="text-center align-middle"><?= date('d/m/Y', strtotime($row['tanggal_pengajuan'])); ?></td>
                        <td class="text-center align-middle">
                            <?php if (session()->get('role') == 'Administrator') : ?>
                                <a href="/angsuran/bayar/<?= $row['id_pinjaman']; ?>" class="btn btn-success btn-sm shadow-sm font-weight-bold px-3">
                                    <i class="fas fa-hand-holding-usd mr-1"></i> Bayar
                                </a>
                            <?php else : ?>
                                <a href="/angsuran/bayar/<?= $row['id_pinjaman']; ?>" class="btn btn-info btn-sm shadow-sm font-weight-bold px-3">
                                    <i class="fas fa-eye mr-1"></i> Detail
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php endif; ?>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        if ($('#dataTable').length) {
            $('#dataTable').DataTable({
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" }
            });
        }
    });

    <?php if(session()->getFlashdata('pesan')): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('pesan'); ?>', showConfirmButton: false, timer: 2500 });
    <?php endif; ?>
</script>
<?= $this->endSection(); ?>