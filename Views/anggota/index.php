<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<h1 class="h3 mb-4 text-gray-800">Manajemen Data Anggota</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Anggota Koperasi</h6>
        <div>
            <?php if(session()->get('role') == 'Administrator'): ?>
            <a href="#" class="btn btn-success btn-sm shadow-sm" data-toggle="modal" data-target="#importModal"><i class="fas fa-file-import"></i> Import Data</a>
            <?php endif; ?>

            <a href="/anggota/export" class="btn btn-info btn-sm shadow-sm mx-1"><i class="fas fa-file-excel"></i> Export Excel</a>

            <?php if(session()->get('role') == 'Administrator'): ?>
            <a href="/anggota/create" class="btn btn-primary btn-sm shadow-sm"><i class="fas fa-plus"></i> Tambah Anggota</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        
        <div class="row mb-3 align-items-end">
            <div class="col-md-2 col-sm-6 mb-2">
                <label class="small font-weight-bold text-gray-700">Tampilkan:</label>
                <select id="customLength" class="form-control form-control-sm shadow-sm">
                    <option value="10">10 Baris</option>
                    <option value="25">25 Baris</option>
                    <option value="50">50 Baris</option>
                    <option value="-1">Semua</option>
                </select>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-2">
                <label class="small font-weight-bold text-gray-700">Saring Jabatan:</label>
                <select id="filterJabatan" class="form-control form-control-sm border-left-primary shadow-sm">
                    <option value="">-- Semua Jabatan --</option>
                    <option value="Pengawas Sekolah">Pengawas Sekolah</option>
                    <option value="Kepala Sekolah">Kepala Sekolah</option>
                    <option value="Guru">Guru</option>
                    <option value="Pegawai Dinas">Pegawai Dinas</option>
                    <option value="Pensiunan">Pensiunan</option>
                </select>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-2">
                <label class="small font-weight-bold text-gray-700">Saring Status:</label>
                <select id="filterStatus" class="form-control form-control-sm border-left-success shadow-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Non-Aktif">Non-Aktif</option>
                </select>
            </div>
            
            <div class="col-md-4 col-sm-12 mb-2">
                <label class="small font-weight-bold text-gray-700">Pencarian Cepat:</label>
                <div class="input-group input-group-sm shadow-sm">
                    <input type="text" id="customSearch" class="form-control border-left-info" placeholder="Cari NIK, Nama, Sekolah...">
                    <div class="input-group-append">
                        <span class="input-group-text bg-info text-white border-info"><i class="fas fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-light">
                  <tr>
                      <th>No</th>
                      <th>NIK</th>
                      <th>Nama Anggota</th>
                      <th>Unit Kerja</th>
                      <th>Jabatan</th>
                      <th>Role</th>
                      <th>Status</th>
                      <th>Aksi</th>
                  </tr>
              </thead>
                <tbody>
                    <?php $i = 1; foreach ($anggota as $row) : ?>
                  <tr>
                      <td><?= $i++; ?></td>
                      <td><?= $row['nik'] ? $row['nik'] : '-'; ?></td>
                      <td><?= $row['nama_anggota']; ?></td>
                      <td><?= $row['nama_sekolah'] ? $row['nama_sekolah'] : '-'; ?></td>
                      <td><?= $row['jabatan']; ?></td> 
                      <td>
                          <?php if($row['role'] == 'Administrator'): ?>
                              <span class="badge badge-danger">Administrator</span>
                          <?php elseif($row['role'] == 'Pengurus'): ?>
                              <span class="badge badge-warning text-dark">Pengurus</span>
                          <?php else: ?>
                              <span class="badge badge-secondary">Anggota</span>
                          <?php endif; ?>
                      </td>
                      <td>
                          <?php if($row['status_aktif'] == 'Aktif'): ?>
                              <span class="badge badge-success">Aktif</span>
                          <?php else: ?>
                              <span class="badge badge-danger">Non-Aktif</span>
                          <?php endif; ?>
                      </td>
                      <td>
                            <div class="dropdown">
                                <button class="btn btn-primary btn-sm dropdown-toggle shadow-sm" type="button" id="dropdownMenuButton<?= $row['id_anggota']; ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-cog"></i> Opsi
                                </button>
                                <div class="dropdown-menu shadow animated--fade-in" aria-labelledby="dropdownMenuButton<?= $row['id_anggota']; ?>">
                                    <a class="dropdown-item text-info font-weight-bold" href="/anggota/detail/<?= $row['id_anggota']; ?>"><i class="fas fa-eye fa-sm fa-fw mr-2"></i> Detail Profil</a>

                                    <?php if(session()->get('role') == 'Administrator'): ?>
                                    <a class="dropdown-item text-warning font-weight-bold" href="/anggota/edit/<?= $row['id_anggota']; ?>"><i class="fas fa-edit fa-sm fa-fw mr-2"></i> Edit Data</a>
                                    <?php endif; ?>

                                    <div class="dropdown-divider"></div>

                                    <a class="dropdown-item text-primary font-weight-bold btn-reset" href="/anggota/reset-password/<?= $row['id_anggota']; ?>"><i class="fas fa-key fa-sm fa-fw mr-2"></i> Reset Password</a>

                                    <?php if(session()->get('role') == 'Administrator'): ?>
                                    <a class="dropdown-item text-danger font-weight-bold btn-hapus" href="/anggota/delete/<?= $row['id_anggota']; ?>"><i class="fas fa-trash fa-sm fa-fw mr-2"></i> Hapus Permanen</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
            </table>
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
        // Inisialisasi DataTables dengan dom kustom
        var table = $('#dataTable').DataTable({
            "dom": "<'row'<'col-sm-12't>>" +
                   "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            },
            "pageLength": 10, 
            "ordering": true, 
            "info": true 
        });

        // 1. Logika Custom Tampilkan Jumlah Baris
        $('#customLength').on('change', function() {
            table.page.len(this.value).draw();
        });

        // 2. Logika Custom Kotak Pencarian Cepat
        $('#customSearch').on('keyup', function() {
            table.search(this.value).draw();
        });

        // 3. Logika Custom Filter Dropdown Jabatan (Indeks 4)
        $('#filterJabatan').on('change', function() {
            table.column(4).search(this.value).draw();
        });

        // 4. Logika Custom Filter Dropdown Status (Indeks 6)
        $('#filterStatus').on('change', function() {
            table.column(6).search(this.value).draw();
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Notifikasi Sukses Otomatis
    <?php if(session()->getFlashdata('pesan')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('pesan'); ?>',
            showConfirmButton: false,
            timer: 2000
        });
    <?php endif; ?>

    // 2. Notifikasi Error Otomatis (Warna Merah) - INI TAMBAHANNYA
    <?php if(session()->getFlashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Peringatan Sistem!',
            text: '<?= session()->getFlashdata('error'); ?>',
            confirmButtonColor: '#e74a3b',
            confirmButtonText: 'Tutup'
        });
    <?php endif; ?>
    
    // 2. Popup Konfirmasi Hapus Data (Vanilla JS kebal DataTables)
    document.addEventListener('click', function(e) {
        const btnHapus = e.target.closest('.btn-hapus');
        
        if (btnHapus) {
            e.preventDefault(); 
            const href = btnHapus.getAttribute('href'); 

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data anggota beserta transaksinya akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74a3b',
                cancelButtonColor: '#858796',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        }
    });
    
    // 3. Popup Konfirmasi Reset Password
    document.addEventListener('click', function(e) {
        const btnReset = e.target.closest('.btn-reset');
        if (btnReset) {
            e.preventDefault(); 
            const href = btnReset.getAttribute('href'); 

            Swal.fire({
                title: 'Reset Password?',
                text: "Kata sandi anggota ini akan dikembalikan ke NIK bawaannya.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4e73df',
                cancelButtonColor: '#858796',
                confirmButtonText: '<i class="fas fa-key"></i> Ya, Reset!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        }
    });
</script>

    <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold" id="importModalLabel"><i class="fas fa-file-import mr-2"></i> Import Data Anggota</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="/anggota/import" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="alert alert-info small shadow-sm" style="border-left: 4px solid #36b9cc;">
                            <h6 class="font-weight-bold mb-2"><i class="fas fa-info-circle mr-1"></i> Panduan Import:</h6>
                            <ol class="pl-3 mb-2">
                                <li>Sistem hanya menerima file <strong>.CSV (Comma Separated Values)</strong>.</li>
                                <li>Pastikan urutan kolom sesuai dengan standar sistem.</li>
                                <li>Baris pertama (judul kolom) akan diabaikan oleh sistem.</li>
                                <li class="text-danger font-weight-bold">WAJIB: Ketik tanda petik satu (') di depan NIK, NIP, dan No HP agar angka tidak dirusak Excel (contoh: <code>'5171...</code>).</li>
                            </ol>
                            <a href="/anggota/template-import" class="btn btn-sm btn-info font-weight-bold text-white shadow-sm mt-1">
                                <i class="fas fa-download mr-1"></i> Unduh Format Template CSV
                            </a>
                        </div>
                        
                        <div class="form-group mt-4">
                            <label class="font-weight-bold text-gray-800">Pilih File Data (.csv) *</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="file_excel" name="file_excel" accept=".csv" required>
                                <label class="custom-file-label border-success" for="file_excel">Pilih file CSV dari komputer Anda...</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success shadow-sm"><i class="fas fa-upload mr-1"></i> Mulai Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.custom-file-input').addEventListener('change', function(e) {
            var fileName = document.getElementById("file_excel").files[0].name;
            var nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });
    </script>

<?= $this->endSection(); ?>