<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Informasi Keuangan Koperasi">
    <meta name="author" content="ElinkTech">

    <title>Sistem Keuangan Koperasi - Dashboard</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    
    <style>
        /* 1. Pengaturan Topbar Statis */
        #content-wrapper {
            overflow-x: visible !important; 
        }
        body {
            overflow-x: hidden; 
        }
        .topbar.sticky-top {
            position: sticky;
            top: 0;
            z-index: 1020;
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(5px);
        }

        /* 2. Pengaturan Sidebar Statis & Lebar (Hanya untuk layar laptop/tablet besar) */
        @media (min-width: 768px) {
            .sidebar {
                position: sticky !important;
                top: 0;
                height: 100vh; 
                overflow-y: auto; 
                overflow-x: hidden; /* Mencegah scrollbar kiri-kanan muncul */
                width: 16.5rem !important; /* Melebarkan sidebar agar teks lebih leluasa */
                z-index: 1030;
            }
            
            /* Mempercantik Scrollbar vertikal di dalam Sidebar agar tipis dan elegan */
            .sidebar::-webkit-scrollbar {
                width: 5px;
            }
            .sidebar::-webkit-scrollbar-thumb {
                background: rgba(255, 255, 255, 0.2); 
                border-radius: 10px;
            }
            .sidebar::-webkit-scrollbar-track {
                background: transparent; 
            }
        }
        
        /* ================= PENGATURAN KERAPATAN SIDEBAR ================= */
        
        /* 1. Mengurangi jarak atas-bawah pada setiap menu utama (nav-link) */
        .sidebar .nav-item .nav-link {
            padding-top: 0.6rem !important;
            padding-bottom: 0.6rem !important;
        }

        /* 2. Mengurangi jarak pada judul kelompok menu (Data Master, Transaksi, dll) */
        .sidebar .sidebar-heading {
            margin-top: 0.5rem !important;
            margin-bottom: 0.25rem !important;
        }

        /* 3. Mengurangi jarak atas-bawah pada garis pembatas abu-abu (divider) */
        .sidebar hr.sidebar-divider {
            margin-top: 0.5rem !important;
            margin-bottom: 0.5rem !important;
        }

        /* 4. Mengurangi jarak antar sub-menu di dalam kotak putih (collapse) */
        .collapse-inner .collapse-item {
            padding-top: 0.35rem !important;
            padding-bottom: 0.35rem !important;
            margin-bottom: 0 !important;
        }
        
        /* 5. Mengubah ukuran ikon sedikit lebih proporsional dengan jarak baru */
        .sidebar .nav-item .nav-link i {
            font-size: 0.9rem !important;
        }
        /* ================= AKHIR PENGATURAN KERAPATAN ================= */

        /* ================= MULAI CSS BOTTOM NAVBAR (KHUSUS ANGGOTA) ================= */
        <?php if(session()->get('role') == 'Anggota'): ?>
        body { 
            padding-bottom: 75px !important; /* Memberi ruang agar konten tidak tertutup menu bawah */
        } 
        
        .bottom-navbar {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px; /* Lebar maksimal seukuran HP agar di PC tetap rapi di tengah */
            background-color: #ffffff;
            box-shadow: 0 -5px 15px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-around;
            padding: 10px 0 15px;
            z-index: 1030;
            border-top-left-radius: 25px;
            border-top-right-radius: 25px;
        }

        .bottom-nav-item {
            text-align: center; color: #b7b9cc; text-decoration: none !important;
            font-size: 0.7rem; display: flex; flex-direction: column; align-items: center;
            transition: 0.3s; width: 25%;
        }

        .bottom-nav-item:hover { color: #00529C; }
        .bottom-nav-item i { font-size: 1.3rem; margin-bottom: 4px; }
        .bottom-nav-item.active { color: #00529C; font-weight: 800; }
        .bottom-nav-item.active::after {
            content: ''; width: 5px; height: 5px; background-color: #00529C;
            border-radius: 50%; margin-top: 3px;
        }
        <?php endif; ?>
        /* ================= AKHIR CSS BOTTOM NAVBAR ================= */
    </style>

</head>

<body id="page-top">

    <div id="wrapper">

        <?php if(session()->get('role') != 'Anggota'): ?>
        
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/">
                <div class="sidebar-brand-icon">
                    <img src="/uploads/logo-koperasi.png" alt="Logo Koperasi" style="width: 40px; height: auto;">
                </div>
                <div class="sidebar-brand-text mx-3">Koperasi<sup>App</sup></div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item active">
                <a class="nav-link" href="/">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <hr class="sidebar-divider">

            <?php $userRole = session()->get('role'); ?>
            
            <?php if($userRole == 'Administrator' || $userRole == 'Pengurus'): ?>
            <div class="sidebar-heading">
                Data Master
            </div>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Keanggotaan</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Menu Anggota:</h6>
                        <a class="collapse-item" href="/anggota"><i class="fas fa-users mr-2"></i>Data Anggota</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-cogs"></i>
                    <span>Pengaturan</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Master Keuangan:</h6>
                        <a class="collapse-item" href="/jenis-simpanan"><i class="fas fa-money-check-alt mr-2"></i> Jenis Simpanan</a>
                        <a class="collapse-item" href="/jenis-pinjaman"><i class="fas fa-clock-rotate-left mr-2"></i> Skema Pinjaman</a>
                        <a class="collapse-item" href="/kategori-kas"><i class="fas fa-clock-rotate-left mr-2"></i> Kategori Kas</a>
                        <a class="collapse-item" href="/alokasi-shu"><i class="fas fa-chart-pie mr-2"></i> Alokasi SHU</a>
                    </div>
                </div>
            </li>
            
            <hr class="sidebar-divider">
            <?php endif; ?> 
            
            <div class="sidebar-heading">
                Transaksi
            </div>

            <li class="nav-item">
                <a class="nav-link" href="/simpanan">
                    <i class="fas fa-fw fa-wallet"></i>
                    <span>Simpanan Masuk</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePinjaman"
                    aria-expanded="true" aria-controls="collapsePinjaman">
                    <i class="fas fa-fw fa-hand-holding-usd"></i>
                    <span>Pinjaman & Kredit</span>
                </a>
                <div id="collapsePinjaman" class="collapse" aria-labelledby="headingPinjaman" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Menu Transaksi:</h6>
                        
                        <?php if($userRole == 'Administrator'): ?>
                        <a class="collapse-item font-weight-bold text-primary" href="/pinjaman/create">
                            <i class="fas fa-plus-circle mr-2"></i> Pengajuan Baru
                        </a>
                        <?php endif; ?>
                        
                        <a class="collapse-item" href="/pinjaman">
                            <i class="fas fa-list mr-2"></i> Riwayat Pinjaman
                        </a>
                        <div class="collapse-divider"></div>
                        <h6 class="collapse-header">Pembayaran:</h6>
                        <a class="collapse-item" href="/angsuran">
                            <i class="fas fa-money-bill-wave mr-2"></i> Setor Angsuran
                        </a>
                    </div>
                </div>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="/arus-kas">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Buku Kas Koperasi</span></a>
            </li>

            <hr class="sidebar-divider">
            
            <div class="sidebar-heading">
                Laporan & Rekap
            </div>
            
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan"
                    aria-expanded="true" aria-controls="collapseLaporan">
                    <i class="fas fa-fw fa-chart-pie"></i>
                    <span>Laporan Keuangan</span>
                </a>
                <div id="collapseLaporan" class="collapse" aria-labelledby="headingLaporan" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded shadow">
                        <h6 class="collapse-header">Daftar Laporan:</h6>
                        <a class="collapse-item" href="/laporan/modal-usaha">
                            <i class="fas fa-money-bill mr-2 text-primary"></i> Modal & Usaha
                        </a>
                        <a class="collapse-item" href="/laporan/neraca">
                            <i class="fas fa-balance-scale mr-2 text-info"></i> Neraca Keuangan
                        </a>
                        <a class="collapse-item" href="/laporan/perubahan_ekuitas">
                            <i class="fas fa-layer-group mr-2 text-warning"></i> Perubahan Ekuitas
                        </a>
                        <a class="collapse-item" href="/laporan/shu">
                            <i class="fas fa-chart-line mr-2 text-success"></i> SHU Akhir Tahun
                        </a>
                        <a class="collapse-item" href="/laporan/rekap-shu-anggota">
                            <i class="fas fa-users mr-2 text-warning"></i> Rekap SHU Anggota
                        </a>
                    </div>
                </div>
            </li>
            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        
        <?php endif; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <?php if(session()->get('role') != 'Anggota'): ?>
                
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 sticky-top shadow" style="z-index: 999; top: 0;">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <?php
                        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        $tanggal_indo = $hari[date('w')] . ', ' . date('j') . ' ' . $bulan[date('n')] . ' ' . date('Y');
                    ?>
                    <div class="d-none d-sm-block ml-3 mt-2">
                        <h5 class="mb-0 font-weight-bold text-primary" style="letter-spacing: 0.5px;">KPN Sri Utama Denpasar Utara</h5>
                        <p class="mb-0 text-muted small"><i class="fas fa-calendar-alt mr-1 text-primary"></i> <?= $tanggal_indo; ?> <span class="mx-2">|</span> <i class="fas fa-map-marker-alt mr-1 text-danger"></i> Jl. Mulawarman No. 5 Denpasar</p>
                    </div>

                    <ul class="navbar-nav ml-auto">

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small text-right">
                                    <strong><?= session()->get('nama_lengkap'); ?></strong><br>
                                    <small><?= session()->get('role'); ?> / <?= session()->get('jabatan'); ?></small>
                                </span>
                                
                                <?php $fotoSesi = session()->get('foto') ?? 'default.svg'; ?>
                                <?php $pathFotoSesi = ($fotoSesi == 'default.svg') ? 'https://startbootstrap.github.io/startbootstrap-sb-admin-2/img/undraw_profile.svg' : '/uploads/profil/' . $fotoSesi; ?>
                                
                                <img class="img-profile rounded-circle" style="object-fit: cover;" src="<?= $pathFotoSesi; ?>">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                
                                <a class="dropdown-item" href="/profil">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profil Saya
                                </a>
                                
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                
                <?php endif; ?>
                <div class="container-fluid">
                    <?= $this->renderSection('content'); ?>
                </div>
                
            </div> 
            
            <?php if(session()->get('role') != 'Anggota'): ?>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>&copy; CV.Elinktech Indonesia | <?= date('Y'); ?></span>
                    </div>
                </div>
            </footer>
            <?php endif; ?>

        </div> 
    </div> 

    <?php if(session()->get('role') == 'Anggota'): ?>
        <?php $uri = current_url(true); ?>
        <div class="bottom-navbar">
            <a href="/" class="bottom-nav-item <?= ($uri->getSegment(1) == '' || $uri->getSegment(1) == 'home') ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>Home
            </a>
            <a href="/simpanan" class="bottom-nav-item <?= ($uri->getSegment(1) == 'simpanan') ? 'active' : ''; ?>">
                <i class="fas fa-wallet"></i>Simpanan
            </a>
            <a href="/pinjaman" class="bottom-nav-item <?= ($uri->getSegment(1) == 'pinjaman') ? 'active' : ''; ?>">
                <i class="fas fa-hand-holding-usd"></i>Pinjaman
            </a>
            <a href="/profil" class="bottom-nav-item <?= ($uri->getSegment(1) == 'profil') ? 'active' : ''; ?>">
                <i class="fas fa-user-circle"></i>Profil
            </a>
        </div>
    <?php endif; ?>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Siap untuk Keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Logout" di bawah jika Anda yakin ingin mengakhiri sesi ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <a class="btn btn-primary" href="/logout">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    
    <?= $this->renderSection('scripts'); ?>
    
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let idleTimeout;
    // Atur waktu tunggu di sini (Contoh: 15 menit = 15 * 60 * 1000 milidetik)
    const idleDuration = 15 * 60 * 1000; 

    function resetIdleTimer() {
        // Bersihkan timer sebelumnya jika pengguna melakukan aktivitas
        clearTimeout(idleTimeout);
        
        // Buat timer hitung mundur baru
        idleTimeout = setTimeout(() => {
            // Jika waktu habis tanpa di-reset, jalankan aksi logout
            Swal.fire({
                icon: 'warning',
                title: 'Sesi Berakhir (Timeout)',
                text: 'Demi keamanan, Anda dikeluarkan karena tidak ada aktivitas selama 15 menit.',
                confirmButtonText: 'Login Kembali',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                // Arahkan ke rute fungsi logout Anda (sesuaikan jika berbeda)
                window.location.href = '/logout'; 
            });
        }, idleDuration);
    }

    // Daftar aktivitas yang dianggap "pengguna masih aktif"
    const activeEvents = ['mousemove', 'mousedown', 'keypress', 'DOMMouseScroll', 'mousewheel', 'touchmove', 'MSPointerMove'];

    // Pasang alat pendengar (listener) ke seluruh halaman
    activeEvents.forEach(function(event) {
        window.addEventListener(event, resetIdleTimer, true);
    });

    // Jalankan argo pertama kali saat halaman dimuat
    resetIdleTimer();
</script>

</body>
</html>