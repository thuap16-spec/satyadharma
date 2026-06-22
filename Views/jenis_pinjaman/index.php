<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-4 text-gray-800">Pengaturan Jenis Pinjaman</h1>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4 border-bottom-danger">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                <h6 class="m-0 font-weight-bold text-danger"><i class="fas fa-hand-holding-usd mr-2"></i>Katalog Jenis Pinjaman</h6>
                <?php if(session()->get('role') == 'Administrator'): ?>
                <button class="btn btn-danger btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambah">
                    <i class="fas fa-plus mr-1"></i> Tambah Program
                </button>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="bg-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Pinjaman & Label</th>
                                <th>Bunga per Bulan</th>
                                <th>Max Tenor</th>
                                <th>Potongan Pencairan</th>
                                <th>Status</th>
                                <th width="12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($jenis_pinjaman as $row) : ?>
                            <tr>
                                <td class="text-center align-middle"><?= $i++; ?></td>
                                <td class="align-middle">
                                    <div class="font-weight-bold text-gray-800"><?= $row['nama_pinjaman']; ?></div>
                                    <span class="badge <?= $row['warna_badge']; ?> mt-1"><?= $row['nama_pinjaman']; ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="font-weight-bold text-danger"><?= str_replace('.', ',', $row['bunga_persen']); ?>%</span><br>
                                    <small class="text-muted">(Sistem <?= $row['tipe_bunga']; ?>)</small>
                                </td>
                                <td class="align-middle text-center font-weight-bold">
                                    <?= $row['max_tenor']; ?> Bulan
                                </td>
                                <td class="align-middle text-sm">
                                    <div>Admin: <span class="font-weight-bold">Rp <?= number_format($row['biaya_admin'], 0, ',', '.'); ?></span></div>
                                    <div>Provisi: <span class="font-weight-bold"><?= str_replace('.', ',', $row['biaya_provisi_persen']); ?>%</span></div>
                                </td>
                                <td class="align-middle text-center">
                                    <?php if($row['status_aktif'] == 'Aktif'): ?>
                                        <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center align-middle">
                                    <?php if(session()->get('role') == 'Administrator'): ?>
                                        <button class="btn btn-warning btn-sm text-dark font-weight-bold shadow-sm mb-1" data-toggle="modal" data-target="#modalEdit<?= $row['id_jenis_pinjaman']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="/jenis-pinjaman/delete/<?= $row['id_jenis_pinjaman']; ?>" class="btn btn-danger btn-sm shadow-sm mb-1 btn-hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small font-italic"><i class="fas fa-lock mr-1"></i> Terkunci</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalEdit<?= $row['id_jenis_pinjaman']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content border-0 shadow-lg">
                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-2"></i> Edit Program Pinjaman</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <form action="/jenis-pinjaman/update/<?= $row['id_jenis_pinjaman']; ?>" method="post">
                                            <div class="modal-body bg-light">
                                                <div class="row">
                                                    <div class="col-md-12 form-group">
                                                        <label class="font-weight-bold">Nama Program Pinjaman *</label>
                                                        <input type="text" class="form-control" name="nama_pinjaman" value="<?= $row['nama_pinjaman']; ?>" required>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label class="font-weight-bold">Suku Bunga (% per bulan) *</label>
                                                        <input type="text" class="form-control" name="bunga_persen" value="<?= str_replace('.', ',', $row['bunga_persen']); ?>" placeholder="Contoh: 1,5" required>
                                                        <small class="text-muted">Gunakan koma untuk desimal.</small>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label class="font-weight-bold">Sistem Bunga *</label>
                                                        <select name="tipe_bunga" class="form-control" required>
                                                            <option value="Flat" <?= $row['tipe_bunga'] == 'Flat' ? 'selected' : ''; ?>>Bunga Menetap (Flat)</option>
                                                            <option value="Menurun" <?= $row['tipe_bunga'] == 'Menurun' ? 'selected' : ''; ?>>Bunga Menurun (Efektif)</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12 form-group">
                                                        <label class="font-weight-bold">Maksimal Tenor / Lama Cicilan (Bulan) *</label>
                                                        <input type="number" class="form-control" name="max_tenor" value="<?= $row['max_tenor']; ?>" required>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label class="font-weight-bold">Potongan Biaya Admin (Rp)</label>
                                                        <input type="text" class="form-control input-rupiah" name="biaya_admin" value="<?= number_format($row['biaya_admin'], 0, '', '.'); ?>" placeholder="0">
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label class="font-weight-bold">Potongan Provisi (%)</label>
                                                        <input type="text" class="form-control" name="biaya_provisi_persen" value="<?= str_replace('.', ',', $row['biaya_provisi_persen']); ?>" placeholder="Contoh: 1,0">
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label class="font-weight-bold">Status Program *</label>
                                                        <select name="status_aktif" class="form-control" required>
                                                            <option value="Aktif" <?= $row['status_aktif'] == 'Aktif' ? 'selected' : ''; ?>>Aktif (Tersedia)</option>
                                                            <option value="Nonaktif" <?= $row['status_aktif'] == 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif (Ditutup)</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <label class="font-weight-bold">Warna Label *</label>
                                                        <select name="warna_badge" class="form-control" required>
                                                            <option value="badge-primary" <?= ($row['warna_badge'] == 'badge-primary') ? 'selected' : ''; ?>>Biru Tua (Reguler)</option>
                                                            <option value="badge-danger" <?= ($row['warna_badge'] == 'badge-danger') ? 'selected' : ''; ?>>Merah (Insidentil)</option>
                                                            <option value="badge-success" <?= ($row['warna_badge'] == 'badge-success') ? 'selected' : ''; ?>>Hijau</option>
                                                            <option value="badge-warning text-dark" <?= ($row['warna_badge'] == 'badge-warning text-dark') ? 'selected' : ''; ?>>Kuning</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-white border-top">
                                                <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-warning shadow-sm font-weight-bold text-dark"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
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
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-plus-circle mr-2"></i> Tambah Program Pinjaman</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form action="/jenis-pinjaman/save" method="post">
                <div class="modal-body bg-light">
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label class="font-weight-bold">Nama Program Pinjaman *</label>
                            <input type="text" class="form-control" name="nama_pinjaman" placeholder="Contoh: Pinjaman Pendidikan" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Suku Bunga (% per bulan) *</label>
                            <input type="text" class="form-control" name="bunga_persen" placeholder="Contoh: 1,5" required>
                            <small class="text-muted">Gunakan koma untuk desimal.</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Sistem Bunga *</label>
                            <select name="tipe_bunga" class="form-control" required>
                                <option value="Flat">Bunga Menetap (Flat)</option>
                                <option value="Menurun">Bunga Menurun (Efektif)</option>
                            </select>
                        </div>
                        <div class="col-md-12 form-group">
                            <label class="font-weight-bold">Maksimal Tenor / Lama Cicilan (Bulan) *</label>
                            <input type="number" class="form-control" name="max_tenor" placeholder="Contoh: 24" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Potongan Biaya Admin (Rp)</label>
                            <input type="text" class="form-control input-rupiah" name="biaya_admin" placeholder="0">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Potongan Provisi (%)</label>
                            <input type="text" class="form-control" name="biaya_provisi_persen" placeholder="Contoh: 1,0">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Status Program *</label>
                            <select name="status_aktif" class="form-control" required>
                                <option value="Aktif">Aktif (Tersedia)</option>
                                <option value="Nonaktif">Nonaktif (Ditutup)</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Warna Label *</label>
                            <select name="warna_badge" class="form-control" required>
                                <option value="badge-primary">Biru Tua</option>
                                <option value="badge-danger">Merah</option>
                                <option value="badge-success">Hijau</option>
                                <option value="badge-warning text-dark">Kuning</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white border-top">
                    <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger shadow-sm"><i class="fas fa-save mr-1"></i> Simpan Data</button>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" },
            "pageLength": 10,
            "info": false,
            "lengthChange": false
        });

        // Script Format Rupiah
        var rupiah = document.querySelectorAll('.input-rupiah');
        rupiah.forEach(function(el) {
            el.addEventListener('keyup', function(e) {
                el.value = formatRupiah(this.value, '');
            });
        });

        function formatRupiah(angka, prefix) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split   = number_string.split(','),
            sisa    = split[0].length % 3,
            rupiah  = split[0].substr(0, sisa),
            ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? rupiah : '');
        }
    });

    // Notifikasi Sukses
    <?php if(session()->getFlashdata('pesan')): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('pesan'); ?>', showConfirmButton: false, timer: 2000 });
    <?php endif; ?>

    // Notifikasi Error
    <?php if(session()->getFlashdata('error')): ?>
        Swal.fire({ icon: 'error', title: 'Perhatian!', text: '<?= session()->getFlashdata('error'); ?>', confirmButtonColor: '#e74a3b' });
    <?php endif; ?>

    // Konfirmasi Hapus
    document.addEventListener('click', function(e) {
        const btnHapus = e.target.closest('.btn-hapus');
        if (btnHapus) {
            e.preventDefault(); 
            const href = btnHapus.getAttribute('href'); 
            Swal.fire({
                title: 'Hapus Jenis Pinjaman?',
                text: "Jika sudah ada anggota yang meminjam dengan jenis ini, lebih aman mengubah statusnya menjadi NONAKTIF melalui tombol Edit.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74a3b',
                cancelButtonColor: '#858796',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus Saja!'
            }).then((result) => {
                if (result.isConfirmed) { window.location.href = href; }
            });
        }
    });
</script>
<?= $this->endSection(); ?>