<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<style>
    /* Pembatas agar di layar komputer tetap terlihat seperti layar HP di tengah */
    .mobile-container {
        max-width: 480px;
        margin: 0 auto;
        padding-bottom: 30px;
    }
    
    /* KELAS STICKY (Dikeluarkan dari app-header) */
    .sticky-top-mobile {
        position: -webkit-sticky; /* Dukungan untuk Safari */
        position: sticky;
        top: 0;
        z-index: 1050; /* Memastikan selalu di atas elemen lain */
        background: #00529C; /* Warna solid menyamai warna atas app-header */
        padding: 20px 24px; /* Padding dalam */
        
        /* Margin negatif ini KUNCI agar FULL WIDTH merobek padding template */
        margin-top: -24px; 
        margin-left: -24px; 
        margin-right: -24px; 
        
        border-bottom: 1px solid rgba(255,255,255,0.05); /* Garis batas sangat tipis */
    }

    /* Header Melengkung Khas M-Banking */
    .app-header {
        background: linear-gradient(135deg, #00529C 0%, #003B70 100%);
        padding: 40px 24px 80px 24px; 
        border-bottom-left-radius: 35px;
        border-bottom-right-radius: 35px;
        color: white;
        
        /* Margin negatif KUNCI untuk FULL WIDTH */
        margin-left: -24px; 
        margin-right: -24px; 
        margin-top: -1px; /* Mencegah munculnya garis putih 1px antara sticky dan header */
        
        box-shadow: 0 4px 15px rgba(0,82,156,0.3);
    }

    /* Kartu Saldo Mengambang */
    .balance-card {
        margin-top: -50px;
        border-radius: 20px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        border: none;
    }
    
    /* Animasi Notifikasi Berdenyut */
    @keyframes pulse-border {
        0% { box-shadow: 0 0 0 0 rgba(231, 74, 59, 0.4); }
        70% { box-shadow: 0 0 0 6px rgba(231, 74, 59, 0); }
        100% { box-shadow: 0 0 0 0 rgba(231, 74, 59, 0); }
    }

    /* Ikon Menu Bulat */
    .menu-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: #555;
        margin-bottom: 20px;
        transition: transform 0.2s;
    }
    .menu-box:hover { text-decoration: none; transform: scale(1.05); }
    
    .menu-icon {
        width: 55px;
        height: 55px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .menu-text { font-size: 0.75rem; font-weight: 700; text-align: center; }

    /* Warna Menu */
    .bg-icon-primary { background: #e3f2fd; color: #4e73df; }
    .bg-icon-success { background: #e8f5e9; color: #1cc88a; }
    .bg-icon-warning { background: #fff8e1; color: #f6c23e; }
    .bg-icon-info    { background: #e0f7fa; color: #36b9cc; }
    .bg-icon-danger  { background: #fce4e4; color: #e74a3b; }
    .bg-icon-purple  { background: #f3e5f5; color: #6f42c1; }
</style>

<div class="mobile-container">
    
    <div class="sticky-top-mobile d-flex justify-content-between align-items-center shadow-sm">
        <div class="font-weight-bold text-white d-flex align-items-center" style="font-size: 1.1rem; letter-spacing: 1px;">
            <img src="/uploads/logo-koperasi.png" alt="Logo Koperasi" class="mr-2" style="width: 30px; height: 30px; object-fit: contain;">
            KPN Sri Utama
        </div>

        <div class="dropdown">
            <a href="#" class="text-white" style="text-decoration:none;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bars fa-lg"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in mt-2" style="border-radius: 12px; border: none; position: absolute; z-index: 1060;">
                <a class="dropdown-item py-2" href="/profil">
                    <i class="fas fa-user-circle fa-sm fa-fw mr-2 text-primary"></i> Profil Saya
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item py-2 text-danger font-weight-bold" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i> Keluar
                </a>
            </div>
        </div>
    </div>
    <div class="app-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <?php 
                    $waktu = date('H');
                    $sapaan = ($waktu < 11) ? 'Selamat Pagi' : (($waktu < 15) ? 'Selamat Siang' : (($waktu < 19) ? 'Selamat Sore' : 'Selamat Malam'));
                ?>
                <p class="mb-0 text-white-50 small font-weight-bold"><?= $sapaan; ?>,</p>
                <h5 class="mb-0 font-weight-bold text-white text-truncate" style="max-width: 250px;">
                    <?= session()->get('nama_lengkap'); ?>
                </h5>
            </div>
            <?php 
                $foto = session()->get('foto') ?? 'default.svg';
                $pathFoto = ($foto == 'default.svg') ? 'https://startbootstrap.github.io/startbootstrap-sb-admin-2/img/undraw_profile.svg' : '/uploads/profil/' . $foto;
            ?>
            <img src="<?= $pathFoto; ?>" class="rounded-circle border border-white shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
        </div>
    </div>
    <div class="card balance-card bg-white mx-3 p-4">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="text-muted font-weight-bold text-xs text-uppercase">Total Simpanan Saya</span>
            <i class="fas fa-eye text-primary cursor-pointer" id="toggleSaldo" style="cursor: pointer;"></i>
        </div>
        <h3 class="font-weight-bold text-gray-900 mb-0" id="saldoAmount" data-saldo="Rp <?= number_format($total_simpanan, 2, ',', '.'); ?>">
            Rp •••••••
        </h3>
        <hr class="mt-3 mb-2">
        <div class="text-center">
            <a href="/simpanan" class="text-xs font-weight-bold text-primary text-decoration-none">
                Lihat Detail Rincian Simpanan <i class="fas fa-chevron-right ml-1"></i>
            </a>
        </div>
    </div>
    
    <?php if(!empty($notifikasi)): ?>
    <div class="mt-4 px-3">
        <?php foreach($notifikasi as $notif): ?>
            <div class="alert alert-<?= $notif['warna']; ?> border-0 shadow-sm mb-3" role="alert" style="border-radius: 15px; <?= ($notif['warna'] == 'danger') ? 'animation: pulse-border 2s infinite;' : ''; ?>">
                <div class="d-flex align-items-center mb-1">
                    <i class="fas <?= $notif['ikon']; ?> fa-lg mr-2"></i> 
                    <strong style="font-size: 0.9rem;"><?= $notif['judul']; ?></strong>
                </div>
                <p class="mb-2" style="font-size: 0.8rem; color: #444;"><?= $notif['pesan']; ?></p>
                <a href="<?= $notif['link']; ?>" class="btn btn-sm btn-<?= $notif['warna']; ?> font-weight-bold shadow-sm" style="border-radius: 8px;">
                    Cek & Bayar <i class="fas fa-arrow-right ml-1" style="font-size: 0.7rem;"></i>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="mt-4 px-3">
        <h6 class="font-weight-bold text-gray-800 mb-3">Menu Koperasi</h6>
        <div class="row">
            <div class="col-4 px-1">
                <a href="/profil" class="menu-box">
                    <div class="menu-icon bg-icon-primary"><i class="fas fa-user-edit"></i></div>
                    <span class="menu-text">Profil Saya</span>
                </a>
            </div>
            <div class="col-4 px-1">
                <a href="/simpanan" class="menu-box">
                    <div class="menu-icon bg-icon-success"><i class="fas fa-wallet"></i></div>
                    <span class="menu-text">Simpanan</span>
                </a>
            </div>
            <div class="col-4 px-1">
                <a href="/pinjaman" class="menu-box">
                    <div class="menu-icon bg-icon-danger"><i class="fas fa-hand-holding-usd"></i></div>
                    <span class="menu-text">Pinjaman</span>
                </a>
            </div>
            <div class="col-4 px-1">
                <a href="/angsuran" class="menu-box">
                    <div class="menu-icon bg-icon-warning"><i class="fas fa-file-invoice-dollar"></i></div>
                    <span class="menu-text">Angsuran</span>
                </a>
            </div>
            <div class="col-4 px-1">
                <a href="/simulasi" class="menu-box">
                    <div class="menu-icon bg-icon-info"><i class="fas fa-calculator"></i></div>
                    <span class="menu-text">Simulasi</span>
                </a>
            </div>
            <div class="col-4 px-1">
                <a href="/shu" class="menu-box">
                    <div class="menu-icon bg-icon-purple"><i class="fas fa-chart-line"></i></div>
                    <span class="menu-text">Info SHU</span>
                </a>
            </div>
        </div>
    </div>

    <?php if(!empty($pinjaman_aktif)): ?>
        <?php foreach($pinjaman_aktif as $pa): ?>
        <div class="mt-2 px-3">
            <div class="card border-0 shadow-sm rounded-lg border-left-danger mb-4">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="font-weight-bold text-gray-800 text-sm">Pinjaman Aktif</div>
                        <span class="badge <?= $pa['warna_badge']; ?>"><?= $pa['nama_pinjaman']; ?></span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-end mb-1">
                        <div class="text-xs text-muted">Sisa Pokok:</div>
                        <div class="text-xs font-weight-bold text-gray-800">Rp <?= number_format($pa['sisa_pokok'], 2, ',', '.'); ?></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-end mb-1 border-bottom pb-2">
                        <div class="text-xs text-muted">Bunga Berjalan:</div>
                        <div class="text-xs font-weight-bold text-warning">Rp <?= number_format($pa['bunga_berjalan'], 2, ',', '.'); ?></div>
                    </div>
                    
                    <div class="text-xs text-muted mb-1 mt-2">Total Kewajiban (Jika Lunas Hari Ini):</div>
                    <div class="h5 font-weight-bold text-danger mb-2">Rp <?= number_format($pa['sisa_hutang'], 2, ',', '.'); ?></div>
                    
                    <div class="d-flex justify-content-between align-items-end text-xs mb-1">
                        <span class="text-success font-weight-bold">Pelunasan Pokok: <?= $pa['persentase']; ?>%</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $pa['persentase']; ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="mt-2 px-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="font-weight-bold text-gray-800 mb-0">Transaksi Terakhir</h6>
            <a href="/mutasi" class="text-xs font-weight-bold text-primary">Lihat Semua</a>
        </div>
        
        <div class="card border-0 shadow-sm rounded-lg mb-5">
            <div class="list-group list-group-flush">
                <?php if(empty($histori_transaksi)): ?>
                    <div class="list-group-item text-center text-muted text-xs py-4 border-0">Belum ada riwayat transaksi.</div>
                <?php else: ?>
                    <?php foreach($histori_transaksi as $trx): 
                        // Tentukan Warna dan Ikon berdasarkan Tipe Transaksi
                        if ($trx['tipe'] == 'Angsuran') {
                            $warna = 'warning';
                            $ikon = 'fa-file-invoice-dollar';
                            $tanda = '-';
                        } elseif ($trx['jenis_transaksi'] == 'Tarik') {
                            $warna = 'danger';
                            $ikon = 'fa-arrow-up';
                            $tanda = '-';
                        } else {
                            $warna = 'success';
                            $ikon = 'fa-arrow-down';
                            $tanda = '+';
                        }
                    ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center p-2 py-3 border-bottom-light">
                            <div class="d-flex align-items-center">
                                <div class="bg-icon-<?= $warna; ?> rounded-circle d-flex align-items-center justify-content-center mr-2" style="width: 35px; height: 35px; font-size: 0.85rem;">
                                    <i class="fas <?= $ikon; ?> text-<?= $warna; ?>"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold text-gray-800" style="font-size: 0.80rem; line-height: 1.2;">
                                        <?= ($trx['tipe'] == 'Angsuran') ? 'Angsuran ' : ''; ?><?= $trx['keterangan']; ?>
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 0.70rem;"><?= date('d M Y', strtotime($trx['tanggal'])); ?></div>
                                </div>
                            </div>
                            <div class="font-weight-bold text-<?= $warna; ?> text-right" style="font-size: 0.80rem; white-space: nowrap;">
                                <?= $tanda; ?> Rp <?= number_format($trx['nominal'], 2, ',', '.'); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    // Fitur Buka/Tutup Saldo ala M-Banking
    const btnToggle = document.getElementById('toggleSaldo');
    const txtSaldo = document.getElementById('saldoAmount');
    let isHidden = true;

    btnToggle.addEventListener('click', function() {
        if (isHidden) {
            txtSaldo.innerText = txtSaldo.getAttribute('data-saldo');
            btnToggle.classList.remove('fa-eye');
            btnToggle.classList.add('fa-eye-slash');
            isHidden = false;
        } else {
            txtSaldo.innerText = 'Rp •••••••';
            btnToggle.classList.remove('fa-eye-slash');
            btnToggle.classList.add('fa-eye');
            isHidden = true;
        }
    });
</script>
<?= $this->endSection(); ?>