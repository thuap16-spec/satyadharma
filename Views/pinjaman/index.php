<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php if(session()->get('role') == 'Anggota'): ?>
    <style>
        .pinjaman-header-mobile {
            background: linear-gradient(135deg, #00529C 0%, #003B70 100%);
            padding: 45px 20px 40px 20px;
            border-radius: 0 0 30px 30px;
            color: white;
            margin: -24px -24px 0 -24px;
        }
        .loan-card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border: none;
            margin-bottom: 15px;
        }
    </style>

    <div class="pinjaman-header-mobile text-center">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <a href="/" class="text-white text-decoration-none"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
            <h6 class="font-weight-bold m-0">Pinjaman Saya</h6>
            <div style="width: 60px;"></div> </div>
    </div>

    <div class="px-2" style="margin-top: -20px; position: relative; z-index: 10;">
        <a href="/pinjaman/create" class="btn btn-light btn-block font-weight-bold text-primary shadow-sm mb-4" style="border-radius: 15px; padding: 12px;">
            <i class="fas fa-plus-circle mr-2"></i> Ajukan Pinjaman Baru
        </a>

        <?php if(empty($pinjaman)): ?>
            <div class="text-center text-muted small py-4 bg-white rounded shadow-sm">Belum ada riwayat pinjaman.</div>
        <?php else: ?>
            <?php foreach($pinjaman as $row): ?>
                <div class="card loan-card">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2 border-bottom-light pb-2">
                            <span class="badge <?= $row['warna_badge']; ?> px-2 py-1"><?= $row['nama_pinjaman']; ?></span>
                            <?php
                                if($row['status_pinjaman'] == 'Pending') {
                                    echo '<span class="text-warning text-xs font-weight-bold"><i class="fas fa-clock"></i> Pending</span>';
                                } elseif($row['status_pinjaman'] == 'Disetujui') {
                                    echo '<span class="text-info text-xs font-weight-bold"><i class="fas fa-check"></i> Disetujui</span>';
                                } elseif($row['status_pinjaman'] == 'Aktif') {
                                    echo '<span class="text-success text-xs font-weight-bold"><i class="fas fa-sync fa-spin"></i> Aktif</span>';
                                } elseif($row['status_pinjaman'] == 'Ditolak') {
                                    echo '<span class="text-danger text-xs font-weight-bold"><i class="fas fa-times"></i> Ditolak</span>';
                                } else {
                                    echo '<span class="text-secondary text-xs font-weight-bold"><i class="fas fa-check-double"></i> Lunas</span>';
                                }
                            ?>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-end mt-2">
                            <div>
                                <div class="text-xs text-muted mb-1">Plafon Pinjaman</div>
                                <h5 class="font-weight-bold text-gray-800 mb-0">Rp <?= number_format($row['nominal_pinjaman'], 0, ',', '.'); ?></h5>
                            </div>
                            <a href="/pinjaman/detail/<?= $row['id_pinjaman']; ?>" class="btn btn-sm btn-outline-primary font-weight-bold" style="border-radius: 10px;">Detail <i class="fas fa-chevron-right ml-1" style="font-size:0.6rem;"></i></a>
                        </div>

                        <?php if($row['status_pinjaman'] == 'Pending'): ?>
                            <div class="mt-3 p-2 rounded" style="background-color: #fffbeb; border-left: 3px solid #f6c23e;">
                                <span class="text-xs font-weight-bold" style="color: #856404;">
                                    <i class="fas fa-info-circle mr-1"></i> Harap segera kumpulkan berkas ke Koperasi.
                                </span>
                            </div>
                        <?php endif; ?>
                        </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
<?php else: ?>

<h1 class="h3 mb-4 text-gray-800">Data Pinjaman Anggota</h1>

<div class="card shadow mb-4 border-bottom-primary">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list mr-2"></i>Daftar Pengajuan & Pinjaman Berjalan</h6>
        <a href="/pinjaman/create" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus mr-1"></i> Pengajuan Baru
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Tgl Pengajuan</th>
                        <th>Nama Pemohon</th>
                        <th>Program Pinjaman</th>
                        <th>Plafon (Rp)</th>
                        <th>Tenor</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($pinjaman as $row) : ?>
                    <tr>
                        <td class="text-center align-middle"><?= $i++; ?></td>
                        <td class="text-center align-middle"><?= date('d/m/Y', strtotime($row['tanggal_pengajuan'])); ?></td>
                        <td class="align-middle">
                            <div class="font-weight-bold text-gray-800"><?= $row['nama_anggota']; ?></div>
                            <div class="small text-muted">NIK: <?= $row['nik']; ?></div>
                        </td>
                        <td class="text-center align-middle">
                            <span class="badge <?= $row['warna_badge']; ?> px-2 py-1"><?= $row['nama_pinjaman']; ?></span>
                        </td>
                        <td class="text-right align-middle font-weight-bold text-primary">
                            <?= number_format($row['nominal_pinjaman'], 0, ',', '.'); ?>
                        </td>
                        <td class="text-center align-middle font-weight-bold">
                            <?= $row['lama_tenor']; ?> Bln
                        </td>
                        <td class="text-center align-middle">
                            <?php 
                                if($row['status_pinjaman'] == 'Pending') {
                                    echo '<span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i> Pending</span>';
                                } elseif($row['status_pinjaman'] == 'Disetujui') {
                                    echo '<span class="badge badge-info px-2 py-1"><i class="fas fa-check mr-1"></i> Disetujui</span>';
                                } elseif($row['status_pinjaman'] == 'Aktif') {
                                    echo '<span class="badge badge-success px-2 py-1"><i class="fas fa-sync fa-spin mr-1"></i> Aktif (Dicicil)</span>';
                                } elseif($row['status_pinjaman'] == 'Ditolak') {
                                    echo '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times mr-1"></i> Ditolak</span>';
                                } else {
                                    echo '<span class="badge badge-secondary px-2 py-1"><i class="fas fa-check-double mr-1"></i> Lunas</span>';
                                }
                            ?>
                        </td>
                        <td class="text-center align-middle">
                            <a href="/pinjaman/detail/<?= $row['id_pinjaman']; ?>" class="btn btn-info btn-sm shadow-sm" title="Lihat Detail & Persetujuan">
                                <i class="fas fa-search"></i> Detail
                            </a>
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
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" },
                "order": [[ 0, "asc" ]] 
            });
        }
    });

    // Peringatan Sukses
    <?php if(session()->getFlashdata('pesan')): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('pesan'); ?>', showConfirmButton: false, timer: 2500 });
    <?php endif; ?>
</script>
<?= $this->endSection(); ?>