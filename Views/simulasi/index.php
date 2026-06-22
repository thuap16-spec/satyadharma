<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<style>
    /* Desain Header Mobile */
    .simulasi-header-mobile {
        background: linear-gradient(135deg, #00529C 0%, #003B70 100%);
        padding: 45px 20px 60px 20px;
        border-radius: 0 0 30px 30px;
        color: white;
        margin: -24px -24px 0 -24px;
    }
    .simulasi-card {
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        border: none;
        background: #fff;
        padding: 25px 20px;
        margin-top: -35px;
        position: relative;
        z-index: 10;
    }
    .form-control-mobile {
        border-radius: 10px;
        background-color: #f8f9fc;
        border: 1px solid #eaecf4;
        font-size: 0.9rem;
        font-weight: bold;
    }
    .result-box {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        border-radius: 15px;
        color: white;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(28, 200, 138, 0.3);
    }
</style>

<div class="simulasi-header-mobile text-center">
    <div class="d-flex align-items-center justify-content-between mb-2">
        <a href="/" class="text-white text-decoration-none"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
        <h6 class="font-weight-bold m-0">Simulasi Pinjaman</h6>
        <div style="width: 60px;"></div> 
    </div>
</div>

<div class="px-2 mb-5">
    
    <div class="result-box mb-4" style="margin-top: -30px; position: relative; z-index: 11;">
        <p class="text-white-50 text-xs text-uppercase mb-1 font-weight-bold">Estimasi Angsuran per Bulan</p>
        <h2 class="font-weight-bold mb-2" id="hasil_angsuran">Rp 0</h2>
        <div class="d-flex justify-content-between text-xs mt-3 border-top pt-2" style="border-color: rgba(255,255,255,0.2) !important;">
            <span>Pokok: <b id="hasil_pokok">Rp 0</b></span>
            <span>Bunga: <b id="hasil_bunga">Rp 0</b></span>
        </div>
    </div>

    <div class="card simulasi-card" style="margin-top: 0;">
        <h6 class="font-weight-bold text-primary mb-3 border-bottom pb-2"><i class="fas fa-sliders-h mr-2"></i>Atur Parameter Pinjaman</h6>
        
        <div class="form-group mb-3">
            <label class="text-xs font-weight-bold text-gray-600 mb-1">Rencana Pinjaman (Rp)</label>
            <input type="text" class="form-control form-control-mobile border-left-primary text-primary" id="sim_nominal" placeholder="Contoh: 10.000.000" autocomplete="off">
        </div>

        <div class="row">
            <div class="col-6 form-group mb-3 pr-1">
                <label class="text-xs font-weight-bold text-gray-600 mb-1">Lama Tenor</label>
                <div class="input-group">
                    <input type="number" class="form-control form-control-mobile border-left-primary text-center" id="sim_tenor" placeholder="0" min="1">
                    <div class="input-group-append">
                        <span class="input-group-text text-xs font-weight-bold" style="border-radius: 0 10px 10px 0;">Bln</span>
                    </div>
                </div>
            </div>
            <div class="col-6 form-group mb-3 pl-1">
                <label class="text-xs font-weight-bold text-gray-600 mb-1">Bunga per Tahun</label>
                <div class="input-group">
                    <input type="number" class="form-control form-control-mobile border-left-danger text-center" id="sim_bunga" placeholder="0" value="12">
                    <div class="input-group-append">
                        <span class="input-group-text text-xs font-weight-bold" style="border-radius: 0 10px 10px 0;">%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group mb-4">
            <label class="text-xs font-weight-bold text-gray-600 mb-1">Sistem Perhitungan Bunga</label>
            <select class="form-control form-control-mobile border-left-info" id="sim_tipe_bunga">
                <option value="Flat">Bunga Tetap (Flat)</option>
                <option value="Menurun">Bunga Menurun (Efektif)</option>
            </select>
        </div>

        <div class="alert alert-light text-xs text-muted border mb-0 text-justify" id="sim_keterangan">
            <i class="fas fa-info-circle text-info mr-1"></i> Silakan masukkan nominal dan tenor untuk melihat simulasi. Perhitungan ini adalah estimasi.
        </div>
        
        <a href="/pinjaman/create" class="btn btn-outline-primary btn-block mt-3 shadow-sm font-weight-bold" style="border-radius: 12px;">
            <i class="fas fa-paper-plane mr-1"></i> Lanjut Ajukan Pinjaman
        </a>
    </div>

</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    $(document).ready(function() {
        // Auto format rupiah saat mengetik
        $('#sim_nominal').on('keyup', function(e){
            this.value = formatRupiah(this.value);
            hitungSimulasi();
        });

        // Hitung otomatis jika parameter lain diubah
        $('#sim_tenor, #sim_bunga, #sim_tipe_bunga').on('keyup change', function() {
            hitungSimulasi();
        });

        function hitungSimulasi() {
            let nominalStr = $('#sim_nominal').val().replace(/[^,\d]/g, '');
            let nominal = parseInt(nominalStr) || 0;
            let tenor = parseInt($('#sim_tenor').val()) || 0;
            let bungaTahun = parseFloat($('#sim_bunga').val()) || 0;
            let tipeBunga = $('#sim_tipe_bunga').val();

            if (nominal > 0 && tenor > 0) {
                let pokokPerBulan = nominal / tenor;
                let bungaPerBulan = 0;
                let bungaBulanPerPersen = (bungaTahun / 12) / 100; // Persen bunga per bulan

                if (tipeBunga === 'Flat') {
                    // Bunga Flat: (Plafon * Bunga%) / 12 bulan
                    bungaPerBulan = nominal * bungaBulanPerPersen;
                    $('#sim_keterangan').html('<i class="fas fa-info-circle text-info mr-1"></i> Pada sistem <b>Flat</b>, besaran angsuran pokok dan bunga akan <b>selalu tetap/sama</b> dari bulan pertama hingga lunas.');
                } else if (tipeBunga === 'Menurun') {
                    // Bunga Menurun: Bunga dihitung dari sisa pinjaman. Kita tampilkan bulan pertama.
                    bungaPerBulan = nominal * bungaBulanPerPersen;
                    $('#sim_keterangan').html('<i class="fas fa-info-circle text-warning mr-1"></i> Pada sistem <b>Menurun</b>, total angsuran di atas adalah untuk <b>Bulan Ke-1</b>. Beban bunga akan semakin mengecil di bulan-bulan berikutnya seiring berkurangnya sisa hutang.');
                }

                let totalCicilan = pokokPerBulan + bungaPerBulan;

                $('#hasil_angsuran').text(formatRupiahFull(Math.round(totalCicilan)));
                $('#hasil_pokok').text(formatRupiahFull(Math.round(pokokPerBulan)));
                $('#hasil_bunga').text(formatRupiahFull(Math.round(bungaPerBulan)));
            } else {
                $('#hasil_angsuran, #hasil_pokok, #hasil_bunga').text('Rp 0');
                $('#sim_keterangan').html('<i class="fas fa-info-circle text-info mr-1"></i> Silakan masukkan nominal dan tenor untuk melihat simulasi.');
            }
        }

        function formatRupiahFull(angka) {
            return "Rp " + new Intl.NumberFormat('id-ID').format(angka);
        }

        function formatRupiah(angka) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split   = number_string.split(','),
            sisa    = split[0].length % 3,
            rupiah  = split[0].substr(0, sisa),
            ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            return rupiah;
        }
    });
</script>
<?= $this->endSection(); ?>