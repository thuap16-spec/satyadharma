<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-chart-pie mr-2 text-primary"></i>Master Alokasi SHU</h1>
    <?php if(session()->get('role') == 'Administrator'): ?>
    <button class="btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#modalTambah">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Alokasi Baru
    </button>
    <?php endif; ?>
</div>

<?php if(session()->getFlashdata('pesan')): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('pesan'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
<?php endif; ?>

<?php if($total_persen != 100): ?>
    <div class="alert alert-warning shadow-sm border-left-warning d-flex align-items-center">
        <i class="fas fa-exclamation-triangle fa-2x mr-3 text-warning"></i>
        <div>
            <h6 class="font-weight-bold mb-0 text-warning">Peringatan Proporsi!</h6>
            <span>Total persentase alokasi saat ini adalah <strong><?= $total_persen; ?>%</strong>. Idealnya, total alokasi harus genap <strong>100%</strong> agar SHU terbagi habis.</span>
        </div>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Proporsi Pembagian SHU</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light text-gray-800">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th>Pos Alokasi Dana</th>
                        <th width="20%" class="text-center">Persentase (%)</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($alokasi as $row): ?>
                    <tr>
                        <td class="text-center align-middle"><?= $no++; ?></td>
                        <td class="align-middle font-weight-bold text-gray-700"><?= $row['nama_alokasi']; ?></td>
                        <td class="text-center align-middle font-weight-bold text-primary" style="font-size: 1.1rem;"><?= rtrim(rtrim(number_format($row['persentase'], 2, ',', '.'), '0'), ','); ?> %</td>
                        <td class="text-center">
                            <?php if(session()->get('role') == 'Administrator'): ?>
                                <button class="btn btn-warning btn-sm shadow-sm" data-toggle="modal" data-target="#modalEdit<?= $row['id_alokasi']; ?>" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="/alokasi-shu/<?= $row['id_alokasi']; ?>" method="post" class="d-inline">
                                    <?= csrf_field(); ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus alokasi ini?');" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small font-italic"><i class="fas fa-lock mr-1"></i> Terkunci</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEdit<?= $row['id_alokasi']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Alokasi SHU</h5>
                                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                </div>
                                <form action="/alokasi-shu/update/<?= $row['id_alokasi']; ?>" method="post">
                                    <?= csrf_field(); ?>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label>Nama Pos Alokasi <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_alokasi" class="form-control" value="<?= $row['nama_alokasi']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Persentase Pembagian (%) <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" name="persentase" class="form-control" value="<?= $row['persentase']; ?>" required>
                                            <small class="text-muted">Gunakan titik (.) untuk desimal. Contoh: 22.5</small>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="bg-light">
                    <tr>
                        <th colspan="2" class="text-right font-weight-bold text-gray-900">Total Persentase Keseluruhan:</th>
                        <th class="text-center font-weight-bold <?= $total_persen == 100 ? 'text-success' : 'text-danger'; ?>" style="font-size: 1.2rem;"><?= $total_persen; ?> %</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i>Tambah Pos Alokasi SHU</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form action="/alokasi-shu/save" method="post">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Pos Alokasi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_alokasi" class="form-control" placeholder="Contoh: Dana Cadangan" required>
                    </div>
                    <div class="form-group">
                        <label>Persentase Pembagian (%) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="persentase" class="form-control" placeholder="Contoh: 20" required>
                        <small class="text-muted">Gunakan titik (.) untuk desimal. Contoh: 22.5</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>