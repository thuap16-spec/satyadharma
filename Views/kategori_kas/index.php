<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-4 text-gray-800">Master Data Kategori Kas</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-tags mr-2"></i>Daftar Kategori Jurnal</h6>
        <?php if(session()->get('role') == 'Administrator'): ?>
        <button class="btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#tambahModal">
            <i class="fas fa-plus mr-1"></i> Tambah Kategori
        </button>
        <?php endif; ?>
    </div>
    <div class="card-body">
        
        <?php if(session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('pesan'); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kategori</th>
                        <th width="20%">Jenis Kas</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($kategori as $k) : ?>
                    <tr>
                        <td class="text-center align-middle"><?= $no++; ?></td>
                        <td class="align-middle font-weight-bold"><?= $k['nama_kategori']; ?></td>
                        <td class="text-center align-middle">
                            <?php if($k['jenis_kas'] == 'Masuk'): ?>
                                <span class="badge badge-success px-3 py-2"><i class="fas fa-arrow-down mr-1"></i> Masuk (Pendapatan)</span>
                            <?php else: ?>
                                <span class="badge badge-danger px-3 py-2"><i class="fas fa-arrow-up mr-1"></i> Keluar (Pengeluaran)</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center align-middle">
                            <?php if(session()->get('role') == 'Administrator'): ?>
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal<?= $k['id_kategori']; ?>" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="/kategori-kas/delete/<?= $k['id_kategori']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Data kas yang sudah menggunakan kategori ini tidak akan terhapus, namun kategori ini akan hilang dari pilihan form.');" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-muted small font-italic"><i class="fas fa-lock mr-1"></i> Terkunci</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <div class="modal fade" id="editModal<?= $k['id_kategori']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header bg-warning text-dark">
                                    <h5 class="modal-title font-weight-bold">Edit Kategori Kas</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="/kategori-kas/update/<?= $k['id_kategori']; ?>" method="post">
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nama Kategori Pengeluaran/Pendapatan</label>
                                            <input type="text" class="form-control" name="nama_kategori" value="<?= $k['nama_kategori']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold">Jenis Arus Kas</label>
                                            <select name="jenis_kas" class="form-control" required>
                                                <option value="Masuk" <?= ($k['jenis_kas'] == 'Masuk') ? 'selected' : ''; ?>>Kas Masuk (Pendapatan)</option>
                                                <option value="Keluar" <?= ($k['jenis_kas'] == 'Keluar') ? 'selected' : ''; ?>>Kas Keluar (Pengeluaran)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-warning font-weight-bold text-dark"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold">Tambah Kategori Kas Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="/kategori-kas/save" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Kategori Pengeluaran/Pendapatan</label>
                        <input type="text" class="form-control" name="nama_kategori" placeholder="Contoh: Beban Servis AC" required>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Jenis Arus Kas</label>
                        <select name="jenis_kas" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Masuk">Kas Masuk (Pendapatan)</option>
                            <option value="Keluar">Kas Keluar (Pengeluaran Beban)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" }
        });
    });
</script>
<?= $this->endSection(); ?>