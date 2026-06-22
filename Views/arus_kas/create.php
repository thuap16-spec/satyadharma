<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Input Jurnal Kas Manual</h1>
    <a href="/arus-kas" class="btn btn-secondary btn-sm shadow-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Buku Besar</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-edit mr-2"></i>Formulir Transaksi Kasir</h6>
            </div>
            <div class="card-body p-4">
                <form action="/arus-kas/save" method="post">
                    
                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Tanggal Transaksi</label>
                        <div class="col-sm-9">
                            <input type="date" class="form-control" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Jenis Transaksi</label>
                        <div class="col-sm-9">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="kasKeluar" name="jenis_kas" class="custom-control-input" value="Keluar" required onchange="ubahKategori('Keluar')">
                                <label class="custom-control-label text-danger font-weight-bold" for="kasKeluar">Kas Keluar (Pengeluaran)</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="kasMasuk" name="jenis_kas" class="custom-control-input" value="Masuk" required onchange="ubahKategori('Masuk')">
                                <label class="custom-control-label text-success font-weight-bold" for="kasMasuk">Kas Masuk (Pendapatan)</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Pilih Kategori</label>
                        <div class="col-sm-9">
                            <select name="kategori" id="pilihanKategori" class="form-control" required disabled>
                                <option value="">-- Pilih Jenis Transaksi Terlebih Dahulu --</option>
                            </select>
                            <small class="text-muted">Kategori dapat disetting di menu Pengaturan Kategori Kas.</small>
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Nominal (Rp)</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control font-weight-bold text-primary input-rupiah" name="nominal" placeholder="Contoh: 150.000" required style="font-size: 1.2rem;">
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Keterangan / Rincian</label>
                        <div class="col-sm-9">
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Tuliskan keterangan rinci (Cth: Pembayaran listrik bulan Februari dan beli air minum)" required></textarea>
                        </div>
                    </div>

                    <hr>
                    <div class="text-right">
                        <button type="submit" class="btn btn-primary shadow"><i class="fas fa-save mr-2"></i> Simpan ke Buku Besar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    // Data Kategori dari Database (dilempar via PHP ke Array JavaScript)
    const kategoriMasuk = [
        <?php foreach($kategori_masuk as $km): ?> "<?= $km['nama_kategori']; ?>", <?php endforeach; ?>
    ];
    const kategoriKeluar = [
        <?php foreach($kategori_keluar as $kk): ?> "<?= $kk['nama_kategori']; ?>", <?php endforeach; ?>
    ];

    // Fungsi untuk mengubah isi Dropdown sesuai Radio Button
    function ubahKategori(jenis) {
        const selectBox = document.getElementById('pilihanKategori');
        selectBox.disabled = false;
        selectBox.innerHTML = '<option value="">-- Pilih Kategori --</option>'; // Reset
        
        let data = (jenis === 'Masuk') ? kategoriMasuk : kategoriKeluar;
        
        data.forEach(function(item) {
            let opsi = document.createElement('option');
            opsi.value = item;
            opsi.text = item;
            selectBox.add(opsi);
        });
    }

    // Format Rupiah di input (Menggunakan script yang sama dengan halaman angsuran)
    var rupiahInputs = document.querySelectorAll('.input-rupiah');
    rupiahInputs.forEach(function(el) {
        el.addEventListener('keyup', function(e) {
            var number_string = this.value.replace(/[^,\d]/g, '').toString(),
            split   = number_string.split(','),
            sisa    = split[0].length % 3,
            rupiah  = split[0].substr(0, sisa),
            ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            this.value = rupiah;
        });
    });
</script>
<?= $this->endSection(); ?>