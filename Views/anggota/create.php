<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-4 text-gray-800">Tambah Data Anggota Baru</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Formulir Pendaftaran Anggota</h6>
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
        
        <form action="/anggota/save" method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nomor Induk Kependudukan (NIK) *</label>
                        <input type="text" class="form-control" name="nik" id="nik" maxlength="16" required autofocus>
                        <small id="nik-feedback" class="form-text mt-1"></small>
                    </div>
                    <div class="form-group">
                        <label>NIP (Opsional)</label>
                        <input type="text" class="form-control" name="nip" placeholder="Kosongkan jika bukan ASN/PNS">
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap (Sesuai KTP) *</label>
                        <input type="text" class="form-control" name="nama_anggota" required>
                    </div>
                    <div class="form-group">
                        <label>Unit Kerja / Instansi Sekolah *</label>
                        <input type="text" class="form-control" name="nama_sekolah" placeholder="Contoh: SD Negeri 22 Dangin Puri" required>
                    </div>
                    <div class="form-group">
                        <label>Jabatan *</label>
                        <select class="form-control" name="jabatan" required>
                            <option value="">-- Pilih Jabatan --</option>
                            <option value="Pengawas Sekolah">Pengawas Sekolah</option>
                            <option value="Kepala Sekolah">Kepala Sekolah</option>
                            <option value="Guru">Guru</option>
                            <option value="Pegawai Dinas">Pegawai Dinas</option>
                            <option value="Pensiunan">Pensiunan</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Jenis Kelamin *</label>
                        <select class="form-control" name="jenis_kelamin" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L">Laki-Laki (L)</option>
                            <option value="P">Perempuan (P)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor WhatsApp / HP *</label>
                        <input type="text" class="form-control" name="no_hp" required>
                    </div>
                    <div class="form-group">
                        <label>Hak Akses (Role) Aplikasi *</label>
                        <select class="form-control" name="role" required>
                            <option value="Anggota">Anggota Biasa (Hanya lihat data pribadi)</option>
                            <option value="Pengurus">Pengurus (Hanya lihat semua data)</option>
                            <option value="Administrator">Administrator (Akses Penuh)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Bergabung *</label>
                        <input type="date" class="form-control" name="tanggal_bergabung" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea class="form-control" name="alamat" rows="3"></textarea>
            </div>
            
            <hr>
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Data</button>
            <a href="/anggota" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let btnSubmit = $('button[type="submit"]');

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
                data: { nik: nik },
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