<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php if(session()->get('role') == 'Anggota'): ?>
    <style>
        .create-header-mobile {
            background: linear-gradient(135deg, #00529C 0%, #003B70 100%);
            padding: 45px 20px 60px 20px; 
            border-radius: 0 0 30px 30px;
            color: white;
            margin: -24px -24px 0 -24px;
        }
        .form-card-mobile {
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
            font-size: 0.85rem;
        }
    </style>

    <div class="create-header-mobile text-center">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <a href="/pinjaman" class="text-white text-decoration-none"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
            <h6 class="font-weight-bold m-0">Pengajuan Pinjaman</h6>
            <div style="width: 60px;"></div> 
        </div>
    </div>

    <div class="px-2 mb-5">
        <div class="form-card-mobile mb-4">
            <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-edit mr-2"></i>Formulir Pinjaman</h6>
            <form action="/pinjaman/save" method="POST">
                <input type="hidden" name="tanggal_pengajuan" value="<?= date('Y-m-d'); ?>">
                
                <div class="form-group mb-3">
                    <label class="text-xs font-weight-bold text-gray-500 mb-1">Nama Pemohon</label>
                    <input type="text" class="form-control form-control-sm form-control-mobile bg-light text-gray-700" value="<?= session()->get('nama_lengkap'); ?>" readonly>
                    <input type="hidden" name="id_anggota" value="<?= session()->get('id_anggota'); ?>">
                </div>

                <div class="form-group mb-3">
                    <label class="text-xs font-weight-bold text-primary mb-1">Program Pinjaman</label>
                    <select name="id_jenis_pinjaman" id="jenis_pinjaman" class="form-control form-control-sm form-control-mobile border-left-primary shadow-sm" required>
                        <option value="">-- Pilih Program --</option>
                        <?php foreach($jenis_pinjaman as $jp): ?>
                            <option value="<?= $jp['id_jenis_pinjaman']; ?>" 
                                    data-bunga="<?= $jp['bunga_persen']; ?>" 
                                    data-tipe="<?= $jp['tipe_bunga']; ?>"
                                    data-tenor="<?= $jp['max_tenor']; ?>"
                                    data-admin="<?= $jp['biaya_admin']; ?>"
                                    data-provisi="<?= $jp['biaya_provisi_persen']; ?>">
                                <?= $jp['nama_pinjaman']; ?> (Bunga: <?= str_replace('.', ',', $jp['bunga_persen']); ?>%)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-danger font-weight-bold mt-1 d-none" id="alert_tenor"><i class="fas fa-exclamation-circle"></i> Max Tenor: <span id="text_max_tenor">0</span> Bln.</small>
                </div>

                <div class="form-group mb-3">
                    <label class="text-xs font-weight-bold text-primary mb-1">Nominal Pengajuan (Rp)</label>
                    <input type="text" class="form-control form-control-sm form-control-mobile border-left-primary shadow-sm font-weight-bold" name="nominal_pinjaman" id="nominal" placeholder="0" required autocomplete="off">
                </div>

                <div class="form-group mb-3">
                    <label class="text-xs font-weight-bold text-primary mb-1">Lama Tenor (Bulan)</label>
                    <input type="number" class="form-control form-control-sm form-control-mobile border-left-primary shadow-sm" name="lama_tenor" id="tenor" placeholder="Berapa bulan dicicil?" required min="1">
                </div>

                <div class="form-group mb-4">
                    <label class="text-xs font-weight-bold text-primary mb-1">Tujuan / Keterangan</label>
                    <textarea class="form-control form-control-sm form-control-mobile border-left-info shadow-sm" name="keterangan" rows="2" placeholder="Tuliskan tujuan penggunaan dana..." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block py-2 shadow-sm font-weight-bold" id="btnSubmit" style="border-radius: 12px;">
                    <i class="fas fa-paper-plane mr-1"></i> Kirim Pengajuan
                </button>
            </form>
        </div>

        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-header py-3 bg-dark text-white d-flex justify-content-between align-items-center" style="border-radius: 15px 15px 0 0;">
                <h6 class="m-0 font-weight-bold" style="font-size: 0.85rem;"><i class="fas fa-calculator mr-2"></i>Kalkulator Simulasi</h6>
                <span class="badge badge-light text-dark" id="badge_tipe_bunga" style="font-size: 0.7rem;">Belum Dipilih</span>
            </div>
            <div class="card-body bg-light p-3" style="border-radius: 0 0 15px 15px;">
                
                <div class="mb-3">
                    <h6 class="font-weight-bold text-gray-800 border-bottom pb-2" style="font-size: 0.8rem;">Rincian Pencairan</h6>
                    <div class="d-flex justify-content-between mb-1" style="font-size: 0.8rem;">
                        <span class="text-gray-600">Plafon Pinjaman</span>
                        <span class="font-weight-bold" id="calc_plafon">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" style="font-size: 0.8rem;">
                        <span class="text-gray-600">Biaya Admin</span>
                        <span class="text-danger" id="calc_admin">- Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size: 0.8rem;">
                        <span class="text-gray-600">Provisi (<span id="calc_persen_provisi">0</span>%)</span>
                        <span class="text-danger" id="calc_provisi">- Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2">
                        <span class="font-weight-bold text-success" style="font-size: 0.85rem;">Diterima Bersih</span>
                        <span class="font-weight-bold text-success" id="calc_bersih" style="font-size: 1rem;">Rp 0</span>
                    </div>
                </div>

                <div class="mb-2 mt-4">
                    <h6 class="font-weight-bold text-gray-800 border-bottom pb-2" style="font-size: 0.8rem;">Simulasi Angsuran per Bulan</h6>
                    <div class="d-flex justify-content-between mb-1" style="font-size: 0.8rem;">
                        <span class="text-gray-600">Angsuran Pokok</span>
                        <span class="font-weight-bold" id="calc_angsuran_pokok">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size: 0.8rem;">
                        <span class="text-gray-600">Bunga (<span id="calc_persen_bunga">0</span>%)</span>
                        <span class="font-weight-bold text-warning" id="calc_angsuran_bunga">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2 bg-white p-2 rounded shadow-sm border mt-3">
                        <span class="font-weight-bold text-primary align-self-center" style="font-size: 0.8rem; line-height: 1.2;">Total Cicilan<br><small class="text-muted" id="calc_note_cicilan">Bulan Pertama</small></span>
                        <span class="font-weight-bold text-primary align-self-center" id="calc_total_cicilan" style="font-size: 1.15rem;">Rp 0</span>
                    </div>
                </div>

            </div>
        </div>
        </div>

<?php else: ?>

<h1 class="h3 mb-4 text-gray-800">Pengajuan Pinjaman Baru</h1>

<div class="row">
    <div class="col-lg-7">
        <div class="card shadow mb-4 border-left-primary">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-file-invoice-dollar mr-2"></i>Formulir Data Pinjaman</h6>
            </div>
            <div class="card-body p-4">
                <form action="/pinjaman/save" method="post" id="formPinjaman">
                    
                    <div class="form-group">
                        <label class="font-weight-bold text-gray-700">Tanggal Pengajuan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="tanggal_pengajuan" value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group mt-3 border-top pt-3">
                        <label class="font-weight-bold text-gray-700">Pilih Anggota Pemohon <span class="text-danger">*</span></label>
                        <select name="id_anggota" class="form-control select2-anggota" required style="width: 100%;">
                            <option value="">-- Ketik Nama atau NIK Anggota --</option>
                            <?php foreach ($anggota as $a) : ?>
                                <option value="<?= $a['id_anggota']; ?>"><?= $a['nik']; ?> - <?= $a['nama_anggota']; ?> (<?= $a['nama_sekolah']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row mt-3 border-top pt-3">
                        <div class="col-md-12 mb-3">
                            <label class="font-weight-bold text-gray-700">Pilih Program Pinjaman <span class="text-danger">*</span></label>
                            <select name="id_jenis_pinjaman" id="jenis_pinjaman" class="form-control" required>
                                <option value="">-- Pilih Jenis Pinjaman --</option>
                                <?php foreach ($jenis_pinjaman as $jp) : ?>
                                    <option value="<?= $jp['id_jenis_pinjaman']; ?>" 
                                            data-bunga="<?= $jp['bunga_persen']; ?>" 
                                            data-tipe="<?= $jp['tipe_bunga']; ?>"
                                            data-tenor="<?= $jp['max_tenor']; ?>"
                                            data-admin="<?= $jp['biaya_admin']; ?>"
                                            data-provisi="<?= $jp['biaya_provisi_persen']; ?>">
                                        <?= $jp['nama_pinjaman']; ?> (Sistem: <?= $jp['tipe_bunga']; ?> | Bunga: <?= str_replace('.', ',', $jp['bunga_persen']); ?>%)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-danger font-weight-bold mt-1 d-none" id="alert_tenor"><i class="fas fa-exclamation-circle"></i> Tenor maksimal untuk program ini adalah <span id="text_max_tenor">0</span> Bulan.</small>
                        </div>

                        <div class="col-md-8">
                            <label class="font-weight-bold text-gray-700">Nominal Pinjaman (Rp) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control input-rupiah font-weight-bold text-primary" id="nominal" name="nominal_pinjaman" placeholder="0" required autocomplete="off" style="font-size: 1.2rem;">
                        </div>
                        <div class="col-md-4">
                            <label class="font-weight-bold text-gray-700">Lama Tenor <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control font-weight-bold text-center" id="tenor" name="lama_tenor" placeholder="0" required min="1">
                                <div class="input-group-append">
                                    <span class="input-group-text">Bulan</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3 border-top pt-3">
                        <label class="font-weight-bold text-gray-700">Keterangan / Tujuan Pinjaman</label>
                        <textarea class="form-control" name="keterangan" rows="2" placeholder="Contoh: Renovasi rumah / Biaya pendidikan anak..."></textarea>
                    </div>

                    <hr class="mt-4 mb-4">
                    <button type="submit" class="btn btn-primary btn-block shadow-sm font-weight-bold py-2" id="btnSubmit"><i class="fas fa-paper-plane mr-2"></i> Ajukan Pinjaman</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-dark text-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold"><i class="fas fa-calculator mr-2"></i>Kalkulator Simulasi</h6>
                <span class="badge badge-light text-dark" id="badge_tipe_bunga">Belum Dipilih</span>
            </div>
            <div class="card-body bg-light">
                
                <div class="mb-3">
                    <h6 class="font-weight-bold text-gray-800 border-bottom pb-2">Rincian Pencairan</h6>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-gray-600">Plafon Pinjaman</span>
                        <span class="font-weight-bold" id="calc_plafon">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-gray-600">Biaya Admin</span>
                        <span class="text-danger" id="calc_admin">- Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-gray-600">Biaya Provisi (<span id="calc_persen_provisi">0</span>%)</span>
                        <span class="text-danger" id="calc_provisi">- Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2">
                        <span class="font-weight-bold text-success">Diterima Bersih</span>
                        <span class="font-weight-bold text-success" id="calc_bersih" style="font-size: 1.1rem;">Rp 0</span>
                    </div>
                </div>

                <div class="mb-2 mt-4">
                    <h6 class="font-weight-bold text-gray-800 border-bottom pb-2">Simulasi Angsuran per Bulan</h6>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-gray-600">Angsuran Pokok</span>
                        <span class="font-weight-bold" id="calc_angsuran_pokok">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-gray-600">Jasa / Bunga (<span id="calc_persen_bunga">0</span>%) <i class="fas fa-info-circle text-info" title="Estimasi Bulan Pertama untuk Bunga Menurun"></i></span>
                        <span class="font-weight-bold text-warning" id="calc_angsuran_bunga">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2 bg-white p-2 rounded shadow-sm border">
                        <span class="font-weight-bold text-primary align-self-center">Total Cicilan<br><small class="text-muted" id="calc_note_cicilan">Bulan Pertama</small></span>
                        <span class="font-weight-bold text-primary align-self-center" id="calc_total_cicilan" style="font-size: 1.3rem;">Rp 0</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php endif; ?>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi Pencarian Anggota
        $('.select2-anggota').select2({ theme: 'bootstrap4' });

        // Trigger Kalkulator setiap ada perubahan di input Nominal, Tenor, atau Pilihan Jenis Pinjaman
        $('#nominal, #tenor, #jenis_pinjaman').on('keyup change', function() {
            kalkulasiPinjaman();
        });

        // Script Format Rupiah
        var rupiah = document.getElementById('nominal');
        rupiah.addEventListener('keyup', function(e) {
            rupiah.value = formatRupiah(this.value, '');
        });

        // FUNGSI UTAMA KALKULATOR CERDAS
        function kalkulasiPinjaman() {
            let nominalStr = $('#nominal').val().replace(/[^,\d]/g, '');
            let nominal = parseInt(nominalStr) || 0;
            let tenor = parseInt($('#tenor').val()) || 0;
            
            let selectedOption = $('#jenis_pinjaman').find(':selected');
            
            // Hentikan proses jika Jenis Pinjaman belum dipilih
            if (selectedOption.val() === '') {
                resetKalkulator();
                return;
            }

            // Ambil Snapshot Data dari Atribut HTML
            let bungaPersen = parseFloat(selectedOption.data('bunga')) || 0;
            let tipeBunga = selectedOption.data('tipe');
            let maxTenor = parseInt(selectedOption.data('tenor')) || 0;
            let biayaAdmin = parseFloat(selectedOption.data('admin')) || 0;
            let provisiPersen = parseFloat(selectedOption.data('provisi')) || 0;

            // 1. Validasi Tenor Maksimal
            if (tenor > maxTenor) {
                $('#alert_tenor').removeClass('d-none');
                $('#text_max_tenor').text(maxTenor);
                $('#btnSubmit').prop('disabled', true);
            } else {
                $('#alert_tenor').addClass('d-none');
                $('#btnSubmit').prop('disabled', false);
            }

            // Update Label Tipe Bunga di pojok kanan atas
            $('#badge_tipe_bunga').text("Sistem: Bunga " + tipeBunga);
            $('#calc_persen_provisi').text(provisiPersen.toString().replace('.', ','));
            $('#calc_persen_bunga').text(bungaPersen.toString().replace('.', ','));

            if (nominal > 0 && tenor > 0) {
                // 2. Kalkulasi Rincian Pencairan
                let nominalProvisi = (nominal * provisiPersen) / 100;
                let diterimaBersih = nominal - biayaAdmin - nominalProvisi;

                $('#calc_plafon').text(formatRupiahFull(nominal));
                $('#calc_admin').text("- " + formatRupiahFull(biayaAdmin));
                $('#calc_provisi').text("- " + formatRupiahFull(nominalProvisi));
                $('#calc_bersih').text(formatRupiahFull(diterimaBersih));

                // 3. Kalkulasi Angsuran
                let pokokPerBulan = nominal / tenor;
                let bungaPerBulan = 0;

                if (tipeBunga === 'Flat') {
                    // Flat: Bunga dihitung dari Plafon Awal dikali persen bunga
                    bungaPerBulan = (nominal * bungaPersen) / 100;
                    $('#calc_note_cicilan').text("TETAP selama " + tenor + " Bulan");
                } else if (tipeBunga === 'Menurun') {
                    // Menurun: Di form ini, kita tampilkan proyeksi bunga BULAN PERTAMA saja
                    bungaPerBulan = (nominal * bungaPersen) / 100;
                    $('#calc_note_cicilan').text("Bulan ke-1 (Makin turun tiap bulan)");
                }

                let totalCicilan = pokokPerBulan + bungaPerBulan;

                $('#calc_angsuran_pokok').text(formatRupiahFull(Math.round(pokokPerBulan)));
                $('#calc_angsuran_bunga').text(formatRupiahFull(Math.round(bungaPerBulan)));
                $('#calc_total_cicilan').text(formatRupiahFull(Math.round(totalCicilan)));
            } else {
                // Jika Nominal atau Tenor masih 0, bersihkan angka kalkulator, biarkan label persen tampil
                $('#calc_plafon, #calc_admin, #calc_provisi, #calc_bersih, #calc_angsuran_pokok, #calc_angsuran_bunga, #calc_total_cicilan').text("Rp 0");
                $('#calc_note_cicilan').text("Belum ada nominal");
            }
        }

        // Fungsi Membersihkan Layar Kalkulator
        function resetKalkulator() {
            $('#badge_tipe_bunga').text("Belum Dipilih");
            $('#calc_persen_provisi, #calc_persen_bunga').text("0");
            $('#calc_plafon, #calc_admin, #calc_provisi, #calc_bersih, #calc_angsuran_pokok, #calc_angsuran_bunga, #calc_total_cicilan').text("Rp 0");
            $('#alert_tenor').addClass('d-none');
            $('#btnSubmit').prop('disabled', false);
            $('#calc_note_cicilan').text("Belum ada nominal");
        }

        // Fungsi Bantuan Pemformat Rupiah murni untuk kalkulator
        function formatRupiahFull(angka) {
            return "Rp " + new Intl.NumberFormat('id-ID').format(angka);
        }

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
    
</script>
<?= $this->endSection(); ?>