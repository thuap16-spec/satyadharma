<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-4 text-gray-800">Edit Data Anggota</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Formulir Perubahan Data</h6>
    </div>
    <div class="card-body">
        
        <?php $errors = session()->getFlashdata('errors'); ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terjadi Kesalahan!</strong>
                <ul class="mb-0">
                    <?php foreach ($errors as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach ?>
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        
        <form action="/anggota/update/<?= $anggota['id_anggota']; ?>" method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nomor Induk Kependudukan (NIK) *</label>
                        <input type="text" class="form-control" name="nik" id="nik" value="<?= $anggota['nik']; ?>" maxlength="16" required>
                        <small id="nik-feedback" class="form-text mt-1"></small>
                    </div>
                    <div class="form-group">
                        <label>NIP</label>
                        <input type="text" class="form-control" name="nip" value="<?= $anggota['nip']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text" class="form-control" name="nama_anggota" value="<?= $anggota['nama_anggota']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Unit Kerja / Instansi Sekolah *</label>
                        <input type="text" class="form-control" name="nama_sekolah" value="<?= $anggota['nama_sekolah']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jabatan *</label>
                        <select class="form-control" name="jabatan" required>
                            <option value="Pengawas Sekolah" <?= ($anggota['jabatan'] == 'Pengawas Sekolah') ? 'selected' : ''; ?>>Pengawas Sekolah</option>
                            <option value="Kepala Sekolah" <?= ($anggota['jabatan'] == 'Kepala Sekolah') ? 'selected' : ''; ?>>Kepala Sekolah</option>
                            <option value="Guru" <?= ($anggota['jabatan'] == 'Guru') ? 'selected' : ''; ?>>Guru</option>
                            <option value="Pegawai Dinas" <?= ($anggota['jabatan'] == 'Pegawai Dinas') ? 'selected' : ''; ?>>Pegawai Dinas</option>
                            <option value="Pensiunan" <?= ($anggota['jabatan'] == 'Pensiunan') ? 'selected' : ''; ?>>Pensiunan</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Jenis Kelamin *</label>
                        <select class="form-control" name="jenis_kelamin" required>
                            <option value="L" <?= ($anggota['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-Laki (L)</option>
                            <option value="P" <?= ($anggota['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan (P)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor WhatsApp / HP *</label>
                        <input type="text" class="form-control" name="no_hp" value="<?= $anggota['no_hp']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Status Keanggotaan *</label>
                        <select class="form-control" name="status_aktif" required>
                            <option value="Aktif" <?= ($anggota['status_aktif'] == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                            <option value="Non-Aktif" <?= ($anggota['status_aktif'] == 'Non-Aktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Hak Akses (Role) *</label>
                        <select class="form-control" name="role" required>
                            <option value="Anggota" <?= ($anggota['role'] == 'Anggota') ? 'selected' : ''; ?>>Anggota Biasa</option>
                            <option value="Pengurus" <?= ($anggota['role'] == 'Pengurus') ? 'selected' : ''; ?>>Pengurus</option>
                            <option value="Administrator" <?= ($anggota['role'] == 'Administrator') ? 'selected' : ''; ?>>Administrator</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Bergabung *</label>
                        <input type="date" class="form-control" name="tanggal_bergabung" value="<?= $anggota['tanggal_bergabung']; ?>" required>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea class="form-control" name="alamat" rows="3"><?= $anggota['alamat']; ?></textarea>
            </div>
            
            <hr>
            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Perbarui Data</button>
            <a href="/anggota" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal</a>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let btnSubmit = $('button[type="submit"]');
    let id_anggota = '<?= $anggota['id_anggota']; ?>'; // ID member yang sedang diedit

    // 1. Saat user mulai mengetik / merubah isi NIK
    $('#nik').on('input', function() {
        // Paksa hanya boleh angka
        this.value = this.value.replace(/[^0-9]/g, '');

        // Reset status dan kunci tombol
        $(this).removeClass('is-valid is-invalid');
        $('#nik-feedback').removeClass('text-success text-danger').text('');
        btnSubmit.prop('disabled', true); 
    });

    // 2. Saat user selesai mengetik dan kursor berpindah
    $('#nik').on('blur', function() {
        let nik = $(this).val();

        if(nik.length === 0) {
            $('#nik').removeClass('is-invalid is-valid');
            $('#nik-feedback').text('');
            return;
        }

        // Cek apakah persis 16 digit
        if(nik.length < 16) {
            $('#nik').removeClass('is-valid').addClass('is-invalid');
            $('#nik-feedback').removeClass('text-success').addClass('text-danger').text('❌ NIK tidak valid! Harus tepat 16 digit angka.');
            btnSubmit.prop('disabled', true);
            return;
        }

        // Jika lolos 16 digit, lakukan pengecekan AJAX
        if(nik.length === 16) {
            $('#nik-feedback').removeClass('text-danger text-success').text('⏳ Sedang mengecek ketersediaan...');

            $.ajax({
                url: '/anggota/checkNik',
                type: 'POST',
                data: { 
                    nik: nik,
                    id_anggota: id_anggota 
                },
                dataType: 'json',
                success: function(response) {
                    if(response.status === 'error') {
                        $('#nik').removeClass('is-valid').addClass('is-invalid');
                        $('#nik-feedback').removeClass('text-success').addClass('text-danger').text(response.message);
                        btnSubmit.prop('disabled', true); // Kunci tombol
                    } else {
                        $('#nik').removeClass('is-invalid').addClass('is-valid');
                        $('#nik-feedback').removeClass('text-danger').addClass('text-success').text(response.message);
                        btnSubmit.prop('disabled', false); // Buka tombol
                    }
                },
                error: function() {
                    $('#nik').addClass('is-invalid');
                    $('#nik-feedback').addClass('text-danger').text('❌ Gagal terhubung ke server.');
                }
            });
        }
    });
});
</script>

<?= $this->endSection(); ?>