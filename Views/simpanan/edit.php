<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-4 text-gray-800">Edit Transaksi Simpanan</h1>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4 border-left-warning">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-warning"><i class="fas fa-edit mr-2"></i>Form Edit Data Simpanan</h6>
            </div>
            <div class="card-body p-4">
                <form action="/simpanan/update/<?= $simpanan['id_simpanan']; ?>" method="post">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-700">Tanggal Transaksi <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="tanggal_transaksi" value="<?= $simpanan['tanggal_transaksi']; ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-2">
                        <label class="font-weight-bold text-gray-700">Pilih Anggota (Penyetor) <span class="text-danger">*</span></label>
                        <select name="id_anggota" class="form-control select2-anggota" required style="width: 100%;">
                            <?php foreach ($anggota as $a) : ?>
                                <option value="<?= $a['id_anggota']; ?>" data-jabatan="<?= $a['jabatan']; ?>" <?= ($a['id_anggota'] == $simpanan['id_anggota']) ? 'selected' : ''; ?>>
                                    <?= $a['nik']; ?> - <?= $a['nama_anggota']; ?> (<?= $a['nama_sekolah']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row mt-4 border-top pt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-700">Jenis Simpanan <span class="text-danger">*</span></label>
                                <select name="id_jenis_simpanan" id="jenis_simpanan" class="form-control" required>
                                    <?php foreach ($jenis_simpanan as $js) : ?>
                                        <option value="<?= $js['id_jenis_simpanan']; ?>" <?= ($js['id_jenis_simpanan'] == $simpanan['id_jenis_simpanan']) ? 'selected' : ''; ?> data-nominal="<?= (int)$js['nominal_default']; ?>" data-skema="<?= $js['skema_simpanan']; ?>" data-peruntukan="<?= $js['peruntukan_jabatan'] ?? 'Semua'; ?>">
                                            <?= $js['nama_simpanan']; ?> 
                                            <?= $js['tahun_berlaku'] != 'Semua' ? ' (Tahun ' . $js['tahun_berlaku'] . ')' : ''; ?> 
                                            - Rp <?= number_format($js['nominal_default'], 0, ',', '.'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-700">Nominal Setoran (Rp) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control input-rupiah font-weight-bold text-success" id="nominal" name="nominal" value="<?= number_format($simpanan['nominal'], 0, '', '.'); ?>" required autocomplete="off" style="font-size: 1.1rem;">
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2" id="wadah_periode">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-700">Untuk Bayar Periode (Bulan) <span class="text-danger">*</span></label>
                                <select name="periode_bulan" class="form-control shadow-sm" required>
                                    <?php 
                                        $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; 
                                        for($i=1; $i<=12; $i++): 
                                    ?>
                                        <option value="<?= $i; ?>" <?= ($simpanan['periode_bulan'] == $i) ? 'selected' : ''; ?>><?= $namaBulan[$i]; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-700">Untuk Bayar Periode (Tahun) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control shadow-sm" name="periode_tahun" value="<?= $simpanan['periode_tahun']; ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3 border-top pt-3">
                        <label class="font-weight-bold text-gray-700">Keterangan Tambahan</label>
                        <textarea class="form-control" name="keterangan" rows="2"><?= $simpanan['keterangan']; ?></textarea>
                    </div>

                    <hr class="mt-4 mb-4">

                    <div class="d-flex justify-content-between">
                        <a href="/simpanan" class="btn btn-secondary shadow-sm"><i class="fas fa-arrow-left mr-1"></i> Batal</a>
                        <button type="submit" class="btn btn-warning shadow-sm px-4 font-weight-bold text-dark"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-warning text-dark">
                <h6 class="m-0 font-weight-bold"><i class="fas fa-info-circle mr-2"></i>Panduan Edit Transaksi</h6>
            </div>
            <div class="card-body bg-light small">
                <ul class="pl-3 mb-0 text-gray-700">
                    <li class="mb-2">Gunakan kotak pencarian anggota untuk mempercepat pengisian nama penyetor.</li>
                    <li class="mb-2">Saat Anda memilih <strong>Jenis Simpanan</strong>, nominal akan terisi otomatis sesuai pengaturan master (kecuali Sukarela).</li>
                    <li class="mb-2">Anda tetap dapat mengubah angka nominal secara manual jika diperlukan (misalnya anggota menyetor langsung untuk 2 bulan).</li>
                </ul>
            </div>
        </div>
    </div>
    
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2-anggota').select2({ theme: 'bootstrap4' });

        $('#jenis_simpanan').on('change', function() {
            var selectedOption = $(this).find(':selected');
            var nominalDefault = selectedOption.data('nominal');
            var skema = selectedOption.data('skema'); // Tambahkan baris ini untuk menangkap skema
            var idJenis = $(this).val();
            
            if (nominalDefault !== undefined) {
                var nilaiFormated = nominalDefault > 0 ? formatRupiah(nominalDefault.toString(), '') : '';
                $('#nominal').val(nilaiFormated);
                if(nominalDefault == 0) $('#nominal').focus();
            } else {
                $('#nominal').val('');
            }

            // Sembunyikan Periode Berdasarkan Skema (Bukan lagi Hardcode ID)
            if (skema === 'Satu Kali' || skema === 'Bebas') {
                $('#wadah_periode').slideUp();
                $('[name="periode_bulan"]').removeAttr('required');
                $('[name="periode_tahun"]').removeAttr('required');
            } else {
                $('#wadah_periode').slideDown();
                $('[name="periode_bulan"]').attr('required', true);
                $('[name="periode_tahun"]').attr('required', true);
            }
        });

        // Trigger saat halaman edit dimuat (Sangat penting agar langsung tersembunyi jika data lamanya adalah Pokok)
        $('#jenis_simpanan').trigger('change');

        var rupiah = document.getElementById('nominal');
        rupiah.addEventListener('keyup', function(e) {
            rupiah.value = formatRupiah(this.value, '');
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
        
        // =========================================================================
        // FITUR CERDAS: MENGUNCI JENIS SIMPANAN BERDASARKAN JABATAN ANGGOTA
        // =========================================================================
        $('.select2-anggota').on('change', function() {
            var jabatanAnggota = $(this).find(':selected').data('jabatan');
            
            $('#jenis_simpanan option').each(function() {
                var peruntukan = $(this).data('peruntukan') || 'Semua';
                
                // Pecah teks "Kepala Sekolah,Guru" menjadi Array Javascript
                var arrPeruntukan = peruntukan.toString().split(',');

                // Jika peruntukan adalah 'Semua', atau jabatan anggota ada di dalam daftar Array, buka kunci
                if (arrPeruntukan.includes('Semua') || arrPeruntukan.includes(jabatanAnggota) || $(this).val() === "") {
                    $(this).prop('disabled', false);
                } else {
                    $(this).prop('disabled', true); // Kunci dropdown ini!
                }
            });
            
            // Jika jenis simpanan yang telanjur terpilih ternyata terkunci untuk anggota ini, reset dropdown-nya
            if ($('#jenis_simpanan option:selected').prop('disabled')) {
                $('#jenis_simpanan').val('').trigger('change');
            }
        });

        // Trigger otomatis 1 kali saat halaman baru selesai dimuat 
        // (Sangat penting untuk form Edit agar langsung mengunci opsi yang tidak berhak)
        if ($('.select2-anggota').val() !== '') {
            $('.select2-anggota').trigger('change');
        }
        // =========================================================================
        
    });
</script>
<?= $this->endSection(); ?>