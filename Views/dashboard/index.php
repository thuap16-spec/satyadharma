<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pusat Kendali Koperasi</h1>
    <a href="/laporan/shu" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-file-invoice-dollar fa-sm text-white-50 mr-1"></i> Lihat Laporan SHU
    </a>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Anggota Aktif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_anggota; ?> Orang</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Saldo Kas</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($saldo_kas, 2, ',', '.'); ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-wallet fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pinjaman Berjalan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $pinjaman_aktif; ?> Anggota</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-hand-holding-usd fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-<?= ($pinjaman_pending > 0) ? 'danger' : 'warning'; ?> shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-<?= ($pinjaman_pending > 0) ? 'danger' : 'warning'; ?> text-uppercase mb-1">Menunggu Persetujuan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $pinjaman_pending; ?> Pengajuan</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-file-signature fa-2x text-<?= ($pinjaman_pending > 0) ? 'danger' : 'gray-300'; ?>"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white border-bottom-primary">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chart-bar mr-2"></i>Grafik Arus Kas (12 Bulan Terakhir)</h6>
            </div>
            <div class="card-body d-flex flex-column">
                <div class="chart-bar mt-2 flex-grow-1 w-100" style="position: relative; min-height: 300px;">
                    <canvas id="myBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5 mb-4 d-flex flex-column">
        
        <?php if(session()->get('role') == 'Administrator'): ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white border-bottom-success">
                <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-bolt mr-2"></i>Akses Cepat Kasir</h6>
            </div>
            <div class="card-body text-center p-3">
                <a href="/simpanan/create" class="btn btn-success btn-sm btn-block shadow-sm mb-2 font-weight-bold py-2"><i class="fas fa-plus-circle mr-1"></i> Input Simpanan Masuk</a>
                <a href="/angsuran" class="btn btn-danger btn-sm btn-block shadow-sm font-weight-bold py-2"><i class="fas fa-money-bill-wave mr-1"></i> Terima Bayar Angsuran</a>
            </div>
        </div>
        <?php endif; ?>

        <div class="card shadow flex-fill">
            <div class="card-header py-3 bg-white border-bottom-info">
                <h6 class="m-0 font-weight-bold text-info"><i class="fas fa-history mr-2"></i>Aktivitas Kas Terakhir</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if(empty($transaksi_terakhir)): ?>
                        <div class="list-group-item text-center text-muted font-italic py-3">Belum ada transaksi.</div>
                    <?php else: ?>
                        <?php foreach($transaksi_terakhir as $log): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-2" style="font-size: 0.85rem;">
                                <div>
                                    <div class="font-weight-bold text-gray-800"><?= $log['kategori']; ?></div>
                                    <small class="text-muted"><?= date('d/m/Y', strtotime($log['tanggal'])); ?> | <?= substr($log['keterangan'], 0, 25); ?>...</small>
                                </div>
                                <?php if($log['jenis_kas'] == 'Masuk'): ?>
                                    <span class="text-success font-weight-bold">+ Rp<?= number_format($log['nominal'], 2, ',', '.'); ?></span>
                                <?php else: ?>
                                    <span class="text-danger font-weight-bold">- Rp<?= number_format($log['nominal'], 2, ',', '.'); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-footer bg-light text-center py-2 border-top-0">
                <a href="/arus-kas" class="text-xs font-weight-bold text-info">Lihat Seluruh Buku Kas &rarr;</a>
            </div>
        </div>

    </div>
</div>

<div class="row">
    
    <div class="col-xl-4 col-lg-4 mb-4">
        <div class="card shadow h-100 border-bottom-warning">
            <div class="card-header py-3 bg-white d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-warning"><i class="fas fa-chart-pie mr-2 text-warning"></i>Komposisi Simpanan</h6>
            </div>
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="chart-pie pt-2 pb-2">
                    <canvas id="myPieChart"></canvas>
                </div>
                <div class="mt-4 text-center small text-muted font-italic">
                    Distribusi dana berdasarkan jenis simpanan yang masuk dari anggota.
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-4 mb-4">
        <div class="card shadow h-100 border-bottom-primary">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-tachometer-alt mr-2"></i>Kesehatan Perputaran Dana</h6>
            </div>
            <div class="card-body">
                <h4 class="small font-weight-bold">Total Aset Tunai & Piutang <span class="float-right text-dark">Rp <?= number_format($total_aset_dana, 2, ',', '.'); ?></span></h4>
                <hr>
                
                <h4 class="small font-weight-bold text-success">Dana Produktif (Disalurkan) <span class="float-right"><?= $persen_tersalurkan; ?>%</span></h4>
                <div class="progress mb-4" style="height: 12px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: <?= $persen_tersalurkan; ?>%" aria-valuenow="<?= $persen_tersalurkan; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="text-xs text-muted mb-3 mt-n3 font-weight-bold">Nominal: Rp <?= number_format($dana_tersalurkan, 2, ',', '.'); ?></div>
                
                <h4 class="small font-weight-bold text-info">Dana Mengendap (Saldo Kas) <span class="float-right"><?= $persen_mengendap; ?>%</span></h4>
                <div class="progress mb-4" style="height: 12px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: <?= $persen_mengendap; ?>%" aria-valuenow="<?= $persen_mengendap; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="text-xs text-muted mb-4 mt-n3 font-weight-bold">Nominal: Rp <?= number_format($saldo_kas, 2, ',', '.'); ?></div>
                
                <p class="mb-0 text-xs text-muted text-justify">
                    *Idealnya, semakin besar persentase <strong>Dana Produktif</strong>, semakin sehat perputaran karena menghasilkan jasa untuk SHU.
                </p>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-4 mb-4">
        <div class="card shadow h-100 border-bottom-secondary">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-secondary"><i class="fas fa-user-plus mr-2"></i>Anggota Baru Bergabung</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if(empty($anggota_baru)): ?>
                        <div class="list-group-item text-center text-muted font-italic py-4 border-bottom-0">Belum ada anggota.</div>
                    <?php else: ?>
                        <?php foreach($anggota_baru as $ab): ?>
                            <?php 
                                $fotoAB = $ab['foto'] ?? 'default.svg';
                                $pathFotoAB = ($fotoAB == 'default.svg') ? 'https://startbootstrap.github.io/startbootstrap-sb-admin-2/img/undraw_profile.svg' : '/uploads/profil/' . $fotoAB;
                            ?>
                            <a href="/anggota/detail/<?= $ab['id_anggota']; ?>" class="list-group-item list-group-item-action d-flex align-items-center px-3 py-3 border-bottom">
                                <img class="rounded-circle border shadow-sm mr-3" src="<?= $pathFotoAB; ?>" style="width: 45px; height: 45px; object-fit: cover;">
                                <div>
                                    <div class="font-weight-bold text-gray-800" style="font-size: 0.95rem;"><?= $ab['nama_anggota']; ?></div>
                                    <div class="text-xs text-muted"><?= $ab['nama_sekolah'] ?: $ab['jabatan']; ?></div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-lg-12 mb-4">
        <div class="card shadow mb-4 border-bottom-danger">
            <div class="card-header py-3 bg-white d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-danger"><i class="fab fa-whatsapp mr-2 text-success" style="font-size: 1.2rem;"></i>Asisten Penagihan Bulan Ini</h6>
                <span class="badge badge-danger"><?= count($daftar_tagihan); ?> Perlu Ditagih</span>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                    <table class="table table-hover table-striped mb-0" id="tableTagihan" width="100%">
                        <thead class="bg-light text-center" style="position: sticky; top: 0; z-index: 10;">
                            <tr>
                                <th width="5%">No</th>
                                <th width="25%">Nama Anggota</th>
                                <th width="35%">Jenis Tagihan (Bulan Ini)</th>
                                <th width="20%">Est. Nominal</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($daftar_tagihan)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted font-italic py-4">
                                        <i class="fas fa-check-circle text-success fa-2x mb-2 d-block"></i>
                                        Luar Biasa! Semua anggota sudah membayar tagihan bulan ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach($daftar_tagihan as $tagihan): ?>
                                <tr>
                                    <td class="text-center align-middle"><?= $no++; ?></td>
                                    <td class="font-weight-bold text-gray-800 align-middle"><?= $tagihan['nama']; ?></td>
                                    <td class="align-middle">
                                        <span class="text-danger font-weight-bold"><i class="fas fa-exclamation-circle mr-1"></i> <?= $tagihan['jenis']; ?></span>
                                    </td>
                                    <td class="text-right align-middle text-primary font-weight-bold">
                                        Rp <?= number_format($tagihan['nominal'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <a href="<?= $tagihan['link_wa']; ?>" target="_blank" class="btn btn-sm btn-success shadow-sm btn-tagih" data-id="<?= $tagihan['id_anggota']; ?>" style="border-radius: 8px; min-width: 90px;">
                                            <i class="fab fa-whatsapp mr-1"></i> Tagih
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white text-center text-muted small py-2">
                    <i>*Sistem otomatis memantau anggota yang belum membayar kewajiban pada bulan berjalan. Klik tombol <b>Tagih</b> untuk mengirim pesan WA yang sudah ditulis otomatis.</i>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Konfigurasi Default Font
    Chart.defaults.font.family = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
    Chart.defaults.color = '#858796';

    // ================= DOUGHNUT CHART (KOMPOSISI SIMPANAN) =================
    var pieLabels = <?= $pie_labels; ?>;
    var pieData = <?= $pie_data; ?>;
    
    var pieColors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'];
    var pieHoverColors = ['#2e59d9', '#17a673', '#2c9faf', '#dda20a', '#be2617', '#6e707e'];

    var ctxPie = document.getElementById("myPieChart");
    var myPieChart = new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: pieLabels,
            datasets: [{
                data: pieData,
                backgroundColor: pieColors.slice(0, pieData.length),
                hoverBackgroundColor: pieHoverColors.slice(0, pieData.length),
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: { boxWidth: 12, padding: 15 }
                },
                tooltip: {
                    backgroundColor: "rgb(255,255,255)",
                    titleColor: "#6e707e",
                    bodyColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    padding: 15,
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            if (label) { label += ': '; }
                            label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.raw);
                            return label;
                        }
                    }
                }
            },
            cutout: '75%',
        },
    });

    // ================= BAR CHART (GRAFIK ARUS KAS) =================
    var labelBulan = <?= $chart_labels; ?>;
    var dataMasuk = <?= $chart_masuk; ?>;
    var dataKeluar = <?= $chart_keluar; ?>;

    var ctxBar = document.getElementById("myBarChart");
    var myBarChart = new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: labelBulan,
            datasets: [
                {
                    label: "Kas Masuk (Rp)",
                    backgroundColor: "#1cc88a",
                    hoverBackgroundColor: "#17a673",
                    data: dataMasuk,
                    borderRadius: 3
                },
                {
                    label: "Kas Keluar (Rp)",
                    backgroundColor: "#e74a3b",
                    hoverBackgroundColor: "#be2617",
                    data: dataKeluar,
                    borderRadius: 3
                }
            ],
        },
        options: {
            maintainAspectRatio: false,
            layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
            scales: {
                x: { grid: { display: false, drawBorder: false }},
                y: {
                    ticks: {
                        maxTicksLimit: 5, padding: 10,
                        callback: function(value) {
                            if(value >= 1000000) return 'Rp ' + (value / 1000000) + ' Jt';
                            else if(value >= 1000) return 'Rp ' + (value / 1000) + ' Rb';
                            return 'Rp ' + value;
                        }
                    },
                    grid: { color: "rgb(234, 236, 244)", drawBorder: false, borderDash: [2] }
                }
            },
            plugins: {
                legend: { display: true, position: 'top' },
                tooltip: {
                    backgroundColor: "rgb(255,255,255)",
                    titleColor: "#6e707e",
                    bodyColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    padding: 15,
                    callbacks: {
                        label: function(context) {
                            var label = context.dataset.label || '';
                            if (label) { label += ': '; }
                            label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.raw);
                            return label;
                        }
                    }
                }
            }
        }
    });
    
    // =========================================================================
    // FITUR DATATABLES & MEMORI TOMBOL TERKIRIM (LOCALSTORAGE)
    // =========================================================================
    $(document).ready(function() {
        if ($('#tableTagihan').length) {
            // 1. Inisialisasi Tabel
            var tableTagihan = $('#tableTagihan').DataTable({
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json" },
                "pageLength": 5, // Tampilkan 5 baris agar tidak kepanjangan
                "lengthMenu": [[5, 10, 25, -1], [5, 10, 25, "Semua"]],
                "ordering": false // Matikan sorting agar urutan prioritas tetap
            });

            // 2. Kunci Memori (Berdasarkan Bulan & Tahun saat ini)
            var currentMonthYear = "<?= date('Y-m'); ?>"; 
            
            // Fungsi Cek Status Memori
            function checkBilledStatus() {
                $('.btn-tagih').each(function() {
                    var idAnggota = $(this).data('id');
                    var storageKey = 'wa_billed_' + idAnggota + '_' + currentMonthYear;
                    
                    // Jika ada di memori browser, ubah tombol jadi abu-abu
                    if (localStorage.getItem(storageKey)) {
                        $(this).removeClass('btn-success').addClass('btn-secondary');
                        $(this).html('<i class="fas fa-check-double mr-1"></i> Terkirim');
                    }
                });
            }

            // Jalankan pengecekan
            checkBilledStatus();

            // Jalankan ulang pengecekan jika admin pindah halaman atau mencari nama
            tableTagihan.on('draw', function() {
                checkBilledStatus();
            });

            // Saat tombol tagih diklik
            $('#tableTagihan').on('click', '.btn-tagih', function() {
                var idAnggota = $(this).data('id');
                var storageKey = 'wa_billed_' + idAnggota + '_' + currentMonthYear;
                
                // Simpan ke memori browser
                localStorage.setItem(storageKey, 'true');
                
                // Ubah tampilan tombol seketika
                $(this).removeClass('btn-success').addClass('btn-secondary');
                $(this).html('<i class="fas fa-check-double mr-1"></i> Terkirim');
            });
        }
    });
</script>
<?= $this->endSection(); ?>