<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php if(session()->get('role') == 'Anggota'): ?>
    <style>
        .profile-header-mobile {
            background: linear-gradient(135deg, #00529C 0%, #003B70 100%);
            /* Padding atas diubah dari 20px menjadi 45px atau 50px agar tombol turun */
            padding: 45px 20px 70px 20px; 
            border-radius: 0 0 30px 30px;
            text-align: center;
            color: white;
            margin: -24px -24px 0 -24px; 
        }
        .profile-card-mobile {
            margin-top: -50px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            border: none;
            background: #fff;
            padding: 20px;
        }
        .form-control-mobile {
            border-radius: 10px;
            background-color: #f8f9fc;
            border: 1px solid #eaecf4;
            font-size: 0.85rem;
        }
    </style>

    <div class="profile-header-mobile">
        <div class="d-flex align-items-center mb-3">
            <a href="/" class="text-white text-decoration-none"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
        </div>
        <?php $pathFoto = ($anggota['foto'] == 'default.svg') ? 'https://startbootstrap.github.io/startbootstrap-sb-admin-2/img/undraw_profile.svg' : '/uploads/profil/' . $anggota['foto']; ?>
        <img src="<?= $pathFoto; ?>" class="rounded-circle shadow-sm mb-2" style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #fff;">
        <h6 class="font-weight-bold mb-0 text-truncate"><?= $anggota['nama_anggota']; ?></h6>
        <small class="text-white-50">NIK/NIP: <?= $anggota['nik']; ?> <?= $anggota['nip'] ? '/ '.$anggota['nip'] : ''; ?></small>
    </div>

    <div class="profile-card-mobile mb-4">
        <h6 class="font-weight-bold text-primary mb-3 pb-2" style="border-bottom: 1px solid #eaecf4;">Pengaturan Akun</h6>
        
        <form action="/profil/update" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="foto_lama" value="<?= $anggota['foto']; ?>">
            
            <div class="form-group mb-3">
                <label class="text-xs font-weight-bold text-gray-600 mb-1">Unit Kerja</label>
                <input type="text" class="form-control form-control-sm form-control-mobile" value="<?= $anggota['nama_sekolah']; ?>" readonly>
            </div>
            
            <div class="form-group mb-3">
                <label class="text-xs font-weight-bold text-gray-600 mb-1">No. Handphone</label>
                <input type="text" class="form-control form-control-sm form-control-mobile border-left-primary" name="no_hp" value="<?= $anggota['no_hp']; ?>" required>
            </div>
            
            <div class="form-group mb-3">
                <label class="text-xs font-weight-bold text-gray-600 mb-1">Alamat</label>
                <textarea class="form-control form-control-sm form-control-mobile border-left-primary" name="alamat" rows="2"><?= $anggota['alamat']; ?></textarea>
            </div>
            
            <div class="form-group mb-3">
                <label class="text-xs font-weight-bold text-gray-600 mb-1">Ubah Foto Profil</label>
                <div class="custom-file custom-file-sm">
                    <input type="file" class="custom-file-input custom-file-input-sm" id="foto_mobile" name="foto" accept="image/png, image/jpeg, image/jpg">
                    <label class="custom-file-label text-xs form-control-mobile" for="foto_mobile" style="line-height: 1.5;">Pilih gambar...</label>
                </div>
            </div>
            
            <div class="form-group mb-4">
                <label class="text-xs font-weight-bold text-danger mb-1">Ubah Password</label>
                <input type="password" class="form-control form-control-sm form-control-mobile border-left-danger" name="password" placeholder="Kosongkan jika tidak diubah">
            </div>
            
            <button type="submit" class="btn btn-primary btn-block btn-sm py-2 shadow-sm font-weight-bold" style="border-radius: 10px;">
                <i class="fas fa-save mr-1"></i> Simpan Perubahan
            </button>
        </form>
    </div>

<?php else: ?>

<h1 class="h3 mb-4 text-gray-800">Profil Saya</h1>

<div class="row">
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-body text-center">
                <?php $pathFoto = ($anggota['foto'] == 'default.svg') ? 'https://startbootstrap.github.io/startbootstrap-sb-admin-2/img/undraw_profile.svg' : '/uploads/profil/' . $anggota['foto']; ?>
                
                <img src="<?= $pathFoto; ?>" alt="Foto Profil" class="img-profile rounded-circle mb-3 shadow-sm" style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #eaecf4;">
                <h5 class="font-weight-bold"><?= $anggota['nama_anggota']; ?></h5>
                <p class="text-muted"><?= $anggota['jabatan']; ?></p>
                <span class="badge badge-primary px-3 py-2"><?= $anggota['role']; ?></span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pengaturan Akun</h6>
            </div>
            <div class="card-body">
                <form action="/profil/update" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="foto_lama" value="<?= $anggota['foto']; ?>">
                    
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">NIK / NIP</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" value="<?= $anggota['nik']; ?> / <?= $anggota['nip']; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Unit Kerja</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" value="<?= $anggota['nama_sekolah']; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">No. Handphone</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="no_hp" value="<?= $anggota['no_hp']; ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Alamat</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" name="alamat" rows="2"><?= $anggota['alamat']; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Ubah Foto Profil</label>
                        <div class="col-sm-9">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/png, image/jpeg, image/jpg">
                                <label class="custom-file-label" for="foto">Pilih gambar (Max 2MB sebelum kompresi)...</label>
                            </div>
                            <small class="text-muted">Sistem otomatis memotong menjadi kotak dan menekan ukuran menjadi ± 50KB.</small>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label text-danger font-weight-bold">Ubah Password</label>
                        <div class="col-sm-9">
                            <input type="password" class="form-control border-left-danger" name="password" placeholder="Ketik kata sandi baru (Opsional)...">
                            <small class="text-muted">Biarkan kosong jika Anda tidak ingin mengubah password saat ini.</small>
                        </div>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>
<script>
    // Diubah menggunakan querySelectorAll agar nama file muncul baik saat mengedit via Desktop maupun Mobile
    document.querySelectorAll('.custom-file-input').forEach(function(input) {
        input.addEventListener('change', function(e) {
            var fileName = e.target.files[0].name;
            var nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });
    });
</script>

<?= $this->endSection(); ?>