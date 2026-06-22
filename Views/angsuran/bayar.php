<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php 
    // Kalkulasi bantuan untuk View
    $pokok_terbayar = $pinjaman['nominal_pinjaman'] - $sisa_pokok;
    $kewajiban_pelunasan = $sisa_pokok + $tagihan_bunga; // Total jika ingin lunas hari ini
?>

<?php if(session()->get('role') == 'Anggota'): ?>
    <style>
        .bayar-header-mobile {
            background: linear-gradient(135deg, #00529C 0%, #003B70 100%);
            padding: 55px 20px 60px 20px; 
            border-radius: 0 0 30px 30px;
            color: white;
            margin: -24px -24px 0 -24px;
        }
        .info-card-mobile {
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            border: none;
            background: #fff;
            padding: 20px;
            margin-top: -35px;
            position: relative;
            z-index: 10;
        }
        .riwayat-card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border: none;
        }
    </style>

    <div class="bayar-header-mobile text-center">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <a href="/angsuran" class="text-white text-decoration-none"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
            <h6 class="font-weight-bold m-0">Detail Tagihan</h6>
            <div style="width: 60px;"></div> 
        </div>
        <p class="mb-1 text-white-50 small text-uppercase">Sisa Pokok Pinjaman</p>
        <h2 class="font-weight-bold mb-0">Rp <?= number_format($sisa_pokok, 2, ',', '.'); ?></h2>
    </div>

    <div class="px-2 mb-4">
        <div class="info-card-mobile mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                <h6 class="font-weight-bold text-primary m-0"><i class="fas fa-info-circle mr-2"></i>Informasi Pinjaman</h6>
                <span class="badge <?= $pinjaman['warna_badge'] ?? 'badge-primary'; ?> px-2 py-1"><?= $pinjaman['nama_pinjaman']; ?></span>
            </div>
            
            <div class="d-flex justify-content-between mb-2">
                <span class="text-gray-600 text-sm">Plafon Awal</span>
                <span class="font-weight-bold text-gray-800 text-sm">Rp <?= number_format($pinjaman['nominal_pinjaman'], 2, ',', '.'); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-gray-600 text-sm">Pokok Terbayar</span>
                <span class="font-weight-bold text-success text-sm">Rp <?= number_format($pokok_terbayar, 2, ',', '.'); ?></span>
            </div>
            <div class="d-flex justify-content-between border-top pt-2 mt-2">
                <span class="text-gray-600 text-sm font-weight-bold">Tagihan Bulan Ini (Pokok+Bunga)</span>
                <span class="font-weight-bold text-danger text-sm">Rp <?= number_format($tagihan_bulan_ini, 2, ',', '.'); ?></span>
            </div>
        </div>

        <h6 class="font-weight-bold text-gray-800 mb-3 px-1">Riwayat Pembayaran</h6>
        
        <div class="card riwayat-card border-0 shadow-sm mb-5">
            <div class="list-group list-group-flush">
                <?php if(empty($riwayat)): ?>
                    <div class="list-group-item text-center text-muted text-xs py-4 border-0" style="border-radius: 15px;">Belum ada riwayat pembayaran.</div>
                <?php else: ?>
                    <?php foreach($riwayat as $r): ?>
                        <div class="list-group-item p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="font-weight-bold text-gray-800 text-sm">Angsuran Ke-<?= $r['angsuran_ke']; ?></div>
                                <div class="text-xs text-muted"><?= date('d M Y', strtotime($r['tanggal_bayar'])); ?></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <div class="font-weight-bold text-success" style="font-size: 1.1rem;">Rp <?= number_format($r['jumlah_bayar'], 2, ',', '.'); ?></div>
                                    <div class="text-xs text-muted mt-1">Pokok: Rp <?= number_format($r['bayar_pokok'] ?? 0, 2, ',', '.'); ?> | Bunga: Rp <?= number_format($r['bayar_bunga'] ?? 0, 2, ',', '.'); ?></div>
                                </div>
                                <a href="/angsuran/cetak-kwitansi/<?= $r['id_angsuran']; ?>" target="_blank" class="btn btn-sm btn-outline-primary shadow-sm" style="border-radius: 10px; font-weight: bold; font-size: 0.7rem;">
                                    <i class="fas fa-print mr-1"></i> Struk
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php else: ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Loket Setoran Angsuran Dinamis</h1>
    <a href="/angsuran" class="btn btn-secondary btn-sm shadow-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
</div>

<div class="row">
    <div class="col-lg-5">
        <div class="card shadow mb-4 border-left-primary">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-circle mr-2"></i>Informasi Peminjam</h6>
            </div>
            <div class="card-body bg-light">
                <div class="text-center border-bottom pb-3 mb-3">
                    <h5 class="font-weight-bold text-gray-800 mb-1"><?= $pinjaman['nama_anggota']; ?></h5>
                    <span class="badge badge-primary px-3 py-1"><?= $pinjaman['nama_pinjaman']; ?></span>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-gray-600">Plafon Cair</span>
                    <span class="font-weight-bold">Rp <?= number_format($pinjaman['nominal_pinjaman'], 2, ',', '.'); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2 border-bottom pb-2">
                    <span class="text-gray-600">Pokok Terbayar</span>
                    <span class="font-weight-bold text-success">Rp <?= number_format($pokok_terbayar, 2, ',', '.'); ?></span>
                </div>
                
                <div class="d-flex justify-content-between mb-2 mt-2">
                    <span class="text-gray-600">SISA POKOK</span>
                    <span class="font-weight-bold text-danger">Rp <?= number_format($sisa_pokok, 2, ',', '.'); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-gray-600">Bunga Berjalan (<?= $selisih_bulan; ?> Bln)</span>
                    <span class="font-weight-bold text-warning">Rp <?= number_format($tagihan_bunga, 2, ',', '.'); ?></span>
                </div>
                <div class="d-flex justify-content-between border-top pt-2 mt-2">
                    <span class="text-gray-600 font-weight-bold">TOTAL JIKA LUNAS HARI INI</span>
                    <span class="font-weight-bold text-danger" style="font-size: 1.1rem;">Rp <?= number_format($kewajiban_pelunasan, 2, ',', '.'); ?></span>
                </div>
                
                <div class="mt-4 text-center">
                    <div class="progress mb-1" style="height: 10px;">
                        <?php 
                            $persenSelesai = ($pinjaman['nominal_pinjaman'] > 0) ? ($pokok_terbayar / $pinjaman['nominal_pinjaman']) * 100 : 0;
                        ?>
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $persenSelesai; ?>%" aria-valuenow="<?= $persenSelesai; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small class="text-muted font-weight-bold">Progress Pelunasan Pokok: <?= round($persenSelesai, 1); ?>%</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
    <?php if (session()->get('role') == 'Administrator') : ?>
        <div class="card shadow mb-4 border-bottom-success">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-cash-register mr-2"></i>Formulir Pembayaran Bulan Ini</h6>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info py-2 px-3 mb-4">
                    <small class="font-weight-bold d-block mb-1"><i class="fas fa-info-circle mr-1"></i> Rincian Tagihan Bulan Ini:</small>
                    <div class="d-flex justify-content-between text-sm">
                        <span>Angsuran Pokok:</span>
                        <span class="font-weight-bold">Rp <?= number_format($tagihan_pokok, 2, ',', '.'); ?></span>
                    </div>
                    <div class="d-flex justify-content-between text-sm border-bottom border-info pb-1 mb-1">
                        <span>Bunga (<?= $pinjaman['bunga_persen']; ?>% x <?= $selisih_bulan; ?> bln tertunda):</span>
                        <span class="font-weight-bold">Rp <?= number_format($tagihan_bunga, 2, ',', '.'); ?></span>
                    </div>
                    <div class="d-flex justify-content-between text-sm text-primary">
                        <span class="font-weight-bold">Total Disarankan:</span>
                        <span class="font-weight-bold">Rp <?= number_format($tagihan_bulan_ini, 2, ',', '.'); ?></span>
                    </div>
                </div>

                <form action="/angsuran/save" method="post" id="formBayar">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_pinjaman" value="<?= $pinjaman['id_pinjaman']; ?>">
                    <input type="hidden" name="angsuran_ke" value="<?= $angsuran_ke; ?>">
                    <input type="hidden" id="max_bayar" value="<?= number_format($kewajiban_pelunasan, 2, '.', ''); ?>">
                    
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-gray-700">Tanggal Bayar *</label>
                            <input type="date" class="form-control" name="tanggal_bayar" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold text-gray-700">Pembayaran Transaksi Ke-</label>
                            <input type="text" class="form-control font-weight-bold bg-light" value="<?= $angsuran_ke; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group mt-2">
                        <label class="font-weight-bold text-gray-700">Setoran Anggota (Uang Masuk) *</label>
                        <input type="text" class="form-control input-rupiah font-weight-bold text-primary" name="jumlah_bayar" value="<?= number_format($tagihan_bulan_ini, 2, ',', '.'); ?>" required style="font-size: 1.3rem;">
                        <small class="text-muted">Setoran otomatis memotong Bunga lebih dulu, sisanya memotong Pokok.</small>
                    </div>

                    <div class="form-group border-top pt-3 mt-3">
                        <label class="font-weight-bold text-danger">Biaya Denda Ekstra (Opsional)</label>
                        <input type="text" class="form-control input-rupiah" name="denda" placeholder="0">
                    </div>

                    <hr class="mt-4 mb-4">
                    <button type="button" class="btn btn-success btn-block shadow font-weight-bold py-2" onclick="konfirmasiBayar()">
                        <i class="fas fa-save mr-2"></i> Proses Pembayaran
                    </button>
                </form>
            </div>
        </div>

    <?php else : ?>
        <div class="card shadow mb-4 border-left-warning">
            <div class="card-header py-3 bg-white d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-warning"><i class="fas fa-info-circle mr-2"></i>Info Tagihan Berjalan</h6>
                <span class="badge badge-warning">Mode Baca</span>
            </div>
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Status Hak Akses</div>
                    <div class="h6 mb-0 font-weight-bold text-gray-800">Login sebagai: Pengurus</div>
                    <p class="small text-muted mt-2">Anda tidak memiliki otoritas untuk melakukan entri setoran uang. Data di bawah adalah rincian tagihan sistem saat ini.</p>
                </div>

                <div class="bg-light p-3 rounded" style="border: 1px dashed #f6c23e;">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-gray-700">Tagihan Pokok:</span>
                        <span class="font-weight-bold">Rp <?= number_format($tagihan_pokok, 2, ',', '.'); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-gray-700">Tagihan Bunga:</span>
                        <span class="font-weight-bold">Rp <?= number_format($tagihan_bunga, 2, ',', '.'); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between text-primary font-weight-bold h5 mb-0">
                        <span>Total Tagihan:</span>
                        <span>Rp <?= number_format($tagihan_bulan_ini, 2, ',', '.'); ?></span>
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-secondary btn-block disabled py-2" disabled>
                        <i class="fas fa-lock mr-2"></i> Loket Bayar Terkunci
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-dark text-white">
        <h6 class="m-0 font-weight-bold"><i class="fas fa-history mr-2"></i>Riwayat Setoran Pinjaman Ini</h6>
    </div>
    <div class="card-body">
        <?php if(empty($riwayat)): ?>
            <div class="text-center p-3 text-muted">
                <i class="fas fa-receipt fa-3x mb-3 opacity-50"></i>
                <p>Belum ada riwayat pembayaran untuk pinjaman ini.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center">
                    <thead class="bg-light">
                        <tr>
                            <th>Trx Ke-</th>
                            <th>Tanggal Bayar</th>
                            <th>Total Setoran</th>
                            <th>Bayar Pokok</th>
                            <th>Bayar Bunga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($riwayat as $r): ?>
                        <tr>
                            <td class="font-weight-bold text-primary">Ke-<?= $r['angsuran_ke']; ?></td>
                            <td><?= date('d/m/Y', strtotime($r['tanggal_bayar'])); ?></td>
                            <td class="font-weight-bold text-success">Rp <?= number_format($r['jumlah_bayar'], 2, ',', '.'); ?></td>
                            <td>Rp <?= number_format($r['bayar_pokok'] ?? 0, 2, ',', '.'); ?></td>
                            <td>Rp <?= number_format($r['bayar_bunga'] ?? 0, 2, ',', '.'); ?></td>
                            <td class="align-middle">
                                <a href="/angsuran/cetak-kwitansi/<?= $r['id_angsuran']; ?>" target="_blank" class="btn btn-outline-primary btn-sm shadow-sm" title="Cetak Kwitansi">
                                    <i class="fas fa-print"></i>
                                </a>
                                <?php if (session()->get('role') == 'Administrator') : ?>
                                <button type="button" class="btn btn-outline-danger btn-sm shadow-sm" onclick="konfirmasiHapus(<?= $r['id_angsuran']; ?>, <?= $r['angsuran_ke']; ?>)" title="Batalkan Transaksi">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php endif; ?>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Format Rupiah di input
    var rupiahInputs = document.querySelectorAll('.input-rupiah');
    rupiahInputs.forEach(function(el) {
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

    // Konfirmasi SweetAlert Kasir
    function konfirmasiBayar() {
        let inputNominal = document.getElementsByName('jumlah_bayar')[0].value;
        
        // Bersihkan titik ribuan dan ubah koma menjadi titik desimal standar
        let angkaBersih = inputNominal.replace(/\./g, '').replace(',', '.');
        let jumlahBayar = parseFloat(angkaBersih) || 0;
        
        // Ambil max_bayar yang sudah berformat standar dari PHP
        let maxBayar = parseFloat(document.getElementById('max_bayar').value) || 0;

        // Fungsi khusus untuk merapikan angka Float kembali ke teks Rupiah (hanya untuk Notif Alert)
        function formatNotifAlert(floatAngka) {
            let parts = floatAngka.toFixed(2).split('.');
            let ribuan = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            return ribuan + ',' + parts[1];
        }

        // Validasi: Tambahkan sedikit toleransi (0.01) untuk mencegah bug presisi kalkulasi mesin (Floating Point)
        if (jumlahBayar > (maxBayar + 0.01)) {
            Swal.fire({
                icon: 'error',
                title: 'Transaksi Ditolak!',
                text: 'Setoran (Rp ' + formatNotifAlert(jumlahBayar) + ') melebihi total seluruh kewajiban pelunasan (Rp ' + formatNotifAlert(maxBayar) + ').'
            });
            return; 
        }

        if (jumlahBayar <= 0) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Nominal setoran tidak boleh kosong.' });
            return;
        }

        Swal.fire({
            title: 'Proses Pembayaran?',
            text: "Pastikan nominal setoran kasir sudah sesuai.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1cc88a',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Simpan Setoran!',
            cancelButtonText: 'Cek Ulang'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formBayar').submit();
            }
        });
    }
    
    function konfirmasiHapus(idAngsuran, angsuranKe) {
        Swal.fire({
            title: 'Batalkan Transaksi ke-' + angsuranKe + '?',
            text: "Setoran beserta jurnal pokok & bunga akan dibatalkan secara sistematis.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Hapus Data!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/angsuran/delete/' + idAngsuran;
            }
        });
    }

    <?php if(session()->getFlashdata('pesan')): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('pesan'); ?>', showConfirmButton: false, timer: 3000 });
    <?php endif; ?>
    
    <?php if(session()->getFlashdata('error')): ?>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: '<?= session()->getFlashdata('error'); ?>' });
    <?php endif; ?>
</script>
<?= $this->endSection(); ?>