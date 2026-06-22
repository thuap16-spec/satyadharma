<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-4 text-gray-800">Pengaturan Jenis Simpanan</h1>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4 border-bottom-primary">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list mr-2"></i>Daftar Jenis Simpanan</h6>
                <?php if(session()->get('role') == 'Administrator'): ?>
                <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambah">
                    <i class="fas fa-plus mr-1"></i> Tambah Simpanan
                </button>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="bg-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Simpanan</th>
                                <th>Tahun Berlaku</th>
                                <th>Skema Simpanan</th> <th>Peruntukan</th>
                                <th>Warna Label</th> <th>Nominal Default (Rp)</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($jenis_simpanan as $row) : ?>
                            <tr>
                                <td class="text-center"><?= $i++; ?></td>
                                <td class="font-weight-bold text-gray-800"><?= $row['nama_simpanan']; ?></td>
                                <td class="text-center font-weight-bold text-info"><?= $row['tahun_berlaku']; ?></td>
                                <td class="font-regular text-gray-800"><?= $row['skema_simpanan']; ?></td>
                                <td class="font-weight-bold text-dark"><?= $row['peruntukan_jabatan'] ?? 'Semua'; ?></td>
                                <td class="text-center">
                                    <span class="badge <?= $row['warna_badge']; ?> px-3 py-2 shadow-sm">
                                        <?= $row['nama_simpanan']; ?>
                                    </span>
                                </td>
                                <td class="text-right font-weight-bold text-success">
                                    Rp <?= number_format($row['nominal_default'], 0, ',', '.'); ?>
                                </td>
                                <td class="text-center">
                                    <?php if(session()->get('role') == 'Administrator'): ?>
                                        <button class="btn btn-warning btn-sm text-dark font-weight-bold shadow-sm" data-toggle="modal" data-target="#modalEdit<?= $row['id_jenis_simpanan']; ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        
                                        <a href="/jenis-simpanan/delete/<?= $row['id_jenis_simpanan']; ?>" class="btn btn-danger btn-sm shadow-sm btn-hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small font-italic"><i class="fas fa-lock mr-1"></i> Terkunci</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalEdit<?= $row['id_jenis_simpanan']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content border-0 shadow-lg">
                                        <div class="modal-header bg-warning text-dark">
                                            <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-2"></i> Edit Jenis Simpanan</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <form action="/jenis-simpanan/update/<?= $row['id_jenis_simpanan']; ?>" method="post">
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Nama Simpanan *</label>
                                                    <input type="text" class="form-control" name="nama_simpanan" value="<?= $row['nama_simpanan']; ?>" required>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Tahun Berlaku *</label>
                                                    <input type="text" class="form-control" name="tahun_berlaku" value="<?= isset($row) ? $row['tahun_berlaku'] : 'Semua'; ?>" placeholder="Contoh: 2025, 2026, atau Semua" required>
                                                    <small class="text-muted">Ketik "Semua" jika nominal ini berlaku selamanya (seperti Simpanan Pokok).</small>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Skema Pembayaran *</label>
                                                    <select name="skema_simpanan" class="form-control" required>
                                                        <option value="Per Bulan" <?= isset($row) && $row['skema_simpanan'] == 'Per Bulan' ? 'selected' : '' ?>>Rutin Per Bulan</option>
                                                        <option value="Satu Kali" <?= isset($row) && $row['skema_simpanan'] == 'Satu Kali' ? 'selected' : '' ?>>Hanya 1 Kali</option>
                                                        <option value="Bebas" <?= isset($row) && $row['skema_simpanan'] == 'Bebas' ? 'selected' : '' ?>>Bebas Sewaktu-waktu</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Peruntukan Jabatan *</label>
                                                    <?php $arrPeruntukan = explode(',', $row['peruntukan_jabatan'] ?? 'Semua'); ?>
                                                    <select name="peruntukan_jabatan[]" class="form-control select2-multiple" multiple="multiple" required style="width: 100%;">
                                                        <option value="Semua" <?= in_array('Semua', $arrPeruntukan) ? 'selected' : ''; ?>>Berlaku Untuk Semua Jabatan</option>
                                                        <option value="Pengawas Sekolah" <?= in_array('Pengawas Sekolah', $arrPeruntukan) ? 'selected' : ''; ?>>Khusus Pengawas Sekolah</option>
                                                        <option value="Kepala Sekolah" <?= in_array('Kepala Sekolah', $arrPeruntukan) ? 'selected' : ''; ?>>Khusus Kepala Sekolah</option>
                                                        <option value="Guru" <?= in_array('Guru', $arrPeruntukan) ? 'selected' : ''; ?>>Khusus Guru</option>
                                                        <option value="Pegawai Dinas" <?= in_array('Pegawai Dinas', $arrPeruntukan) ? 'selected' : ''; ?>>Khusus Pegawai Dinas</option>
                                                        <option value="Pensiunan" <?= in_array('Pensiunan', $arrPeruntukan) ? 'selected' : ''; ?>>Khusus Pensiunan</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label class="font-weight-bold">Warna Label (Badge) *</label>
                                                    <select name="warna_badge" class="form-control" required>
                                                        <option value="badge-primary" <?= ($row['warna_badge'] == 'badge-primary') ? 'selected' : ''; ?>>Biru Tua (Primary)</option>
                                                        <option value="badge-info" <?= ($row['warna_badge'] == 'badge-info') ? 'selected' : ''; ?>>Biru Muda (Info)</option>
                                                        <option value="badge-success" <?= ($row['warna_badge'] == 'badge-success') ? 'selected' : ''; ?>>Hijau (Success)</option>
                                                        <option value="badge-warning text-dark" <?= ($row['warna_badge'] == 'badge-warning text-dark') ? 'selected' : ''; ?>>Kuning/Oranye (Warning)</option>
                                                        <option value="badge-danger" <?= ($row['warna_badge'] == 'badge-danger') ? 'selected' : ''; ?>>Merah (Danger)</option>
                                                        <option value="badge-secondary" <?= ($row['warna_badge'] == 'badge-secondary') ? 'selected' : ''; ?>>Abu-abu (Secondary)</option>
                                                        <option value="badge-dark" <?= ($row['warna_badge'] == 'badge-dark') ? 'selected' : ''; ?>>Hitam (Dark)</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label class="font-weight-bold">Nominal Default (Rp) *</label>
                                                    <input type="text" class="form-control input-rupiah" name="nominal_default" value="<?= number_format($row['nominal_default'], 0, '', '.'); ?>" required>
                                                    <small class="text-muted">Isi dengan 0 jika nominal bersifat sukarela/bebas.</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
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
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-plus-circle mr-2"></i> Tambah Simpanan Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form action="/jenis-simpanan/save" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Nama Simpanan *</label>
                        <input type="text" class="form-control" name="nama_simpanan" placeholder="Contoh: Simpanan Hari Raya" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Tahun Berlaku *</label>
                        <input type="text" class="form-control" name="tahun_berlaku" value="<?= isset($row) ? $row['tahun_berlaku'] : 'Semua'; ?>" placeholder="Contoh: 2025, 2026, atau Semua" required>
                        <small class="text-muted">Ketik "Semua" jika nominal ini berlaku selamanya (seperti Simpanan Pokok).</small>
                    </div>
                    
                    <div class="form-group">
                        <label class="font-weight-bold">Skema Pembayaran *</label>
                        <select name="skema_simpanan" class="form-control" required>
                            <option value="Per Bulan" <?= isset($row) && $row['skema_simpanan'] == 'Per Bulan' ? 'selected' : '' ?>>Rutin Per Bulan</option>
                            <option value="Satu Kali" <?= isset($row) && $row['skema_simpanan'] == 'Satu Kali' ? 'selected' : '' ?>>Hanya 1 Kali</option>
                            <option value="Bebas" <?= isset($row) && $row['skema_simpanan'] == 'Bebas' ? 'selected' : '' ?>>Bebas Sewaktu-waktu</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="font-weight-bold">Peruntukan Jabatan *</label>
                        <select name="peruntukan_jabatan[]" class="form-control select2-multiple" multiple="multiple" required style="width: 100%;">
                            <option value="Semua">Berlaku Untuk Semua Jabatan</option>
                            <option value="Pengawas Sekolah">Khusus Pengawas Sekolah</option>
                            <option value="Kepala Sekolah">Khusus Kepala Sekolah</option>
                            <option value="Guru">Khusus Guru</option>
                            <option value="Pegawai Dinas">Khusus Pegawai Dinas</option>
                            <option value="Pensiunan">Khusus Pensiunan</option>
                        </select>
                            <small class="text-muted">Pilih satu atau lebih jabatan.</small>
                    </div>
                    
                    <div class="form-group">
                        <label class="font-weight-bold">Warna Label (Badge) *</label>
                        <select name="warna_badge" class="form-control" required>
                            <option value="badge-secondary">Abu-abu (Secondary) - Default</option>
                            <option value="badge-primary">Biru Tua (Primary)</option>
                            <option value="badge-info">Biru Muda (Info)</option>
                            <option value="badge-success">Hijau (Success)</option>
                            <option value="badge-warning text-dark">Kuning/Oranye (Warning)</option>
                            <option value="badge-danger">Merah (Danger)</option>
                            <option value="badge-dark">Hitam (Dark)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Nominal Default (Rp) *</label>
                        <input type="text" class="form-control input-rupiah" name="nominal_default" placeholder="Contoh: 50.000" required>
                        <small class="text-muted">Isi dengan 0 jika nominal bersifat sukarela/bebas.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary shadow-sm"><i class="fas fa-save mr-1"></i> Simpan Data</button>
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

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" },
            "pageLength": 10,
            "info": false,
            "lengthChange": false
        });

        // Script Format Rupiah Otomatis saat mengetik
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
        
        // Inisialisasi Select2 untuk Multiple Select
        $('.select2-multiple').select2({
            theme: 'bootstrap4',
            placeholder: "Klik untuk memilih jabatan..."
        });
        
    });

    // Notifikasi Sukses
    <?php if(session()->getFlashdata('pesan')): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('pesan'); ?>', showConfirmButton: false, timer: 2000 });
    <?php endif; ?>

    // Notifikasi Error
    <?php if(session()->getFlashdata('error')): ?>
        Swal.fire({ icon: 'error', title: 'Akses Ditolak!', text: '<?= session()->getFlashdata('error'); ?>', confirmButtonColor: '#e74a3b' });
    <?php endif; ?>

    // Konfirmasi Hapus
    document.addEventListener('click', function(e) {
        const btnHapus = e.target.closest('.btn-hapus');
        if (btnHapus) {
            e.preventDefault(); 
            const href = btnHapus.getAttribute('href'); 
            Swal.fire({
                title: 'Hapus Jenis Simpanan?',
                text: "Data ini akan dihapus dari sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74a3b',
                cancelButtonColor: '#858796',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) { window.location.href = href; }
            });
        }
    });
</script>
<?= $this->endSection(); ?>