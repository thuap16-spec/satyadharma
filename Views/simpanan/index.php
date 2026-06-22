<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php if(session()->get('role') == 'Anggota'): ?>
    <?php
        // LOGIKA AMAN: Memilah dan menjumlahkan total saldo berdasarkan jenis simpanan
        $rekap_simpanan = [];
        $total_simpanan_mobile = 0;
        if(!empty($simpanan)) {
            foreach($simpanan as $row) {
                $jenis = $row['nama_simpanan'];
                if(!isset($rekap_simpanan[$jenis])) {
                    $rekap_simpanan[$jenis] = 0;
                }
                $rekap_simpanan[$jenis] += $row['nominal'];
                $total_simpanan_mobile += $row['nominal'];
            }
        }
    ?>

    <style>
        /* KELAS STICKY (Berdiri sendiri) */
        .sticky-top-mobile {
            position: -webkit-sticky;
            position: sticky;
            top: 0;
            z-index: 1050;
            background: #00529C; 
            padding: 20px 24px;
            margin-top: -24px; 
            margin-left: -24px; 
            margin-right: -24px; 
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        /* HEADER MELENGKUNG */
        .simpanan-header-mobile {
            background: linear-gradient(135deg, #00529C 0%, #003B70 100%);
            padding: 35px 20px 90px 20px;
            border-bottom-left-radius: 35px;
            border-bottom-right-radius: 35px;
            color: white;
            margin-left: -24px; 
            margin-right: -24px; 
            margin-top: -1px;
            box-shadow: 0 4px 15px rgba(0,82,156,0.3);
        }
        .jenis-card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border: none;
            background: #fff;
            height: 100%;
        }
        .icon-circle {
            width: 45px; height: 45px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background-color: #e3f2fd; color: #00529C;
            font-size: 1.2rem; margin-bottom: 10px;
        }
    </style>

    <div class="sticky-top-mobile d-flex justify-content-between align-items-center shadow-sm">
        <div class="font-weight-bold text-white d-flex align-items-center" style="font-size: 1.1rem; letter-spacing: 1px;">
            <a href="/" class="text-white text-decoration-none mr-3"><i class="fas fa-arrow-left"></i></a>
            Data Simpanan
        </div>
    </div>

    <div class="simpanan-header-mobile text-center">
        <p class="mb-1 text-white-50 small text-uppercase">Total Simpanan Tampil</p>
        <h2 class="font-weight-bold mb-0">Rp <?= number_format($total_simpanan_mobile, 0, ',', '.'); ?></h2>
    </div>

    <div class="px-2" style="margin-top: -45px; position: relative; z-index: 10;">
        <div class="row mx-0">
            <?php 
                $ada_simpanan = false;
                if(!empty($rekap_simpanan)): 
                    foreach($rekap_simpanan as $nama_jenis => $total): 
                        // LOGIKA PENYEMBUNYIAN: Hanya tampilkan jika total lebih dari 0
                        if($total > 0):
                            $ada_simpanan = true;
            ?>
                <div class="col-6 px-2 mb-3">
                    <div class="jenis-card p-3 d-flex flex-column align-items-center text-center">
                        <div class="icon-circle"><i class="fas fa-wallet"></i></div>
                        <div class="font-weight-bold text-gray-700 mb-1" style="font-size: 0.75rem; line-height:1.2;"><?= $nama_jenis; ?></div>
                        <div class="font-weight-bold text-success text-truncate w-100" style="font-size: 0.95rem;">
                            Rp <?= number_format($total, 0, ',', '.'); ?>
                        </div>
                    </div>
                </div>
            <?php 
                        endif;
                    endforeach; 
                endif; 
                
                // Jika setelah dilooping ternyata semua saldonya 0
                if(!$ada_simpanan):
            ?>
                <div class="col-12 text-center text-muted small py-3 bg-white rounded shadow-sm">Belum ada data simpanan pada periode ini.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="px-2 mt-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3 ml-1">
            <h6 class="font-weight-bold text-gray-800 m-0">Riwayat Transaksi</h6>
            <a href="#" data-toggle="modal" data-target="#filterModalMobile" class="badge badge-primary px-3 py-2 shadow-sm" style="border-radius: 12px; font-size: 0.75rem;">
                <i class="fas fa-filter mr-1"></i> Filter Periode
            </a>
        </div>
        
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="list-group list-group-flush" id="mobileTransactionList">
                
                <?php 
                    $countTrx = 0; 
                    // Cek apakah ada SATU SAJA filter yang aktif
                    $isFiltered = ($bulan_pilih != '' || $tahun_pilih != '' || $sekolah_pilih != '' || $jenis_pilih != ''); 
                ?>
                
                <?php if(empty($simpanan)): ?>
                    <div class="list-group-item text-center text-muted text-xs py-4 border-0" style="border-radius: 15px;">Belum ada riwayat transaksi pada periode ini.</div>
                <?php else: ?>
                    <?php foreach($simpanan as $row): ?>
                        <?php 
                            // Jika TIDAK difilter dan data sudah >= 5, gunakan d-none. Jika tidak, gunakan d-flex
                            $displayClass = (!$isFiltered && $countTrx >= 5) ? 'd-none' : 'd-flex'; 
                        ?>
                        <div class="list-group-item <?= $displayClass; ?> justify-content-between align-items-center p-3 trx-item">
                            <div class="d-flex align-items-center flex-grow-1 overflow-hidden pr-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mr-3 flex-shrink-0" style="width: 40px; height: 40px; background-color: #e8f5e9; color: #1cc88a;">
                                    <i class="fas fa-arrow-down"></i>
                                </div>
                                <div class="text-truncate">
                                    <div class="font-weight-bold text-gray-800 text-sm text-truncate"><?= $row['nama_simpanan']; ?></div>
                                    <div class="text-xs text-muted"><?= date('d M Y', strtotime($row['tanggal_transaksi'])); ?></div>
                                </div>
                            </div>
                            <div class="font-weight-bold text-success text-sm flex-shrink-0">
                                + <?= number_format($row['nominal'], 0, ',', '.'); ?>
                            </div>
                        </div>
                        <?php $countTrx++; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <?php if(!$isFiltered && count($simpanan) > 5): ?>
            <div class="text-center p-3 border-top-light" id="loadMoreContainer">
                <button class="btn btn-sm btn-outline-primary font-weight-bold" id="loadMoreBtn" style="border-radius: 15px; padding: 5px 20px;">
                    Lihat Semua Transaksi <i class="fas fa-chevron-down ml-1"></i>
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="filterModalMobile" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="align-items: flex-end; margin: 0; min-height: 100%;">
            <div class="modal-content w-100" style="border-radius: 25px 25px 0 0; border: none; padding-bottom: 20px;">
                <div class="modal-header border-0 pb-1 pt-4 px-4">
                    <h6 class="modal-title font-weight-bold text-gray-800">Filter Periode Transaksi</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" class="text-danger">&times;</span>
                    </button>
                </div>
                <div class="modal-body px-4">
                    <form action="" method="get">
                        <div class="form-group mb-3">
                            <label class="text-xs font-weight-bold text-primary mb-1">Pilih Bulan</label>
                            <?php $namaBulanSingkat = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; ?>
                            <select name="bulan" class="form-control form-control-sm shadow-sm" style="border-radius: 10px; background-color: #f8f9fc;">
                                <option value="">-- Semua Bulan --</option>
                                <?php for($m=1; $m<=12; $m++): ?>
                                    <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT); ?>" <?= ($bulan_pilih == str_pad($m, 2, '0', STR_PAD_LEFT)) ? 'selected' : ''; ?>>
                                        <?= $namaBulanSingkat[$m]; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group mb-4">
                            <label class="text-xs font-weight-bold text-primary mb-1">Pilih Tahun</label>
                            <select name="tahun" class="form-control form-control-sm shadow-sm" style="border-radius: 10px; background-color: #f8f9fc;">
                                <option value="">-- Semua Tahun --</option>
                                <?php 
                                $tahunSekarang = date('Y');
                                for($t = 2024; $t <= $tahunSekarang + 1; $t++): ?>
                                    <option value="<?= $t; ?>" <?= ($tahun_pilih == $t) ? 'selected' : ''; ?>><?= $t; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block shadow-sm" style="border-radius: 12px; font-weight: bold;">Terapkan Filter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>

<h1 class="h3 mb-4 text-gray-800">Dashboard Simpanan Masuk</h1>

<div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-2">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Target Anggota Aktif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_anggota; ?> Orang</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-2">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Tunggakan Simpanan Pokok</div>
                        <div class="row no-gutters align-items-center">
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= $belum_pokok; ?> Orang</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto"><i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-2">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <?php $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; ?>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Tunggakan Wajib (<?= $bulan_pilih != '' ? $namaBulan[(int)$bulan_pilih] . ' ' . $tahun_pilih : 'PILIH BULAN'; ?>)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $belum_wajib; ?> Orang</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-calendar-times fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list mr-2"></i>Riwayat Simpanan Masuk</h6>
        <div>
            <a href="/simpanan/export?bulan=<?= $bulan_pilih; ?>&tahun=<?= $tahun_pilih; ?>&sekolah=<?= urlencode($sekolah_pilih); ?>&jenis=<?= $jenis_pilih; ?>" class="btn btn-success btn-sm shadow-sm mr-1">
                <i class="fas fa-file-excel mr-1"></i> Export Excel
            </a>
            <?php if(session()->get('role') == 'Administrator'): ?>
            <a href="/simpanan/create" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-plus mr-1"></i> Transaksi Baru
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body">
        
        <div class="row mb-3 align-items-end">
            <div class="col-md-2 col-sm-6 mb-2">
                <label class="small font-weight-bold text-gray-700">Tampilkan:</label>
                <select id="customLength" class="form-control form-control-sm shadow-sm">
                    <option value="10">10 Baris</option>
                    <option value="25">25 Baris</option>
                    <option value="50">50 Baris</option>
                    <option value="-1">Semua</option>
                </select>
            </div>
            
            <form action="" method="get" class="col-md-7 col-sm-12 p-0">
                <div class="row m-0 align-items-end">
                    
                    <div class="col-md-2 col-sm-3 mb-2 px-1">
                        <label class="small font-weight-bold text-gray-700">Bulan:</label>
                        <?php $namaBulanSingkat = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des']; ?>
                        <select name="bulan" class="form-control form-control-sm border-left-primary shadow-sm" onchange="this.form.submit()">
                            <option value="">-- Semua --</option>
                            <?php for($m=1; $m<=12; $m++): ?>
                                <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT); ?>" <?= ($bulan_pilih == str_pad($m, 2, '0', STR_PAD_LEFT)) ? 'selected' : ''; ?>>
                                    <?= $namaBulanSingkat[$m]; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-2 col-sm-3 mb-2 px-1">
                        <label class="small font-weight-bold text-gray-700">Tahun:</label>
                        <select name="tahun" class="form-control form-control-sm border-left-success shadow-sm" onchange="this.form.submit()">
                            <option value="">-- Semua --</option>
                            <?php 
                            $tahunSekarang = date('Y');
                            for($t = 2024; $t <= $tahunSekarang + 1; $t++): ?>
                                <option value="<?= $t; ?>" <?= ($tahun_pilih == $t) ? 'selected' : ''; ?>><?= $t; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="col-md-4 col-sm-6 mb-2 px-1">
                        <label class="small font-weight-bold text-gray-700">Jenis Simpanan:</label>
                        <select name="jenis" class="form-control form-control-sm border-left-info shadow-sm" onchange="this.form.submit()">
                            <option value="">-- Semua Jenis --</option>
                            <?php foreach($jenis_list as $jl): ?>
                                <option value="<?= $jl['id_jenis_simpanan']; ?>" <?= ($jenis_pilih == $jl['id_jenis_simpanan']) ? 'selected' : ''; ?>>
                                    <?= $jl['nama_simpanan']; ?> 
                                    <?= (isset($jl['tahun_berlaku']) && $jl['tahun_berlaku'] != 'Semua') ? ' (' . $jl['tahun_berlaku'] . ')' : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-4 col-sm-12 mb-2 px-1">
                        <label class="small font-weight-bold text-gray-700">Unit Kerja:</label>
                        <div class="d-flex">
                            <select name="sekolah" class="form-control form-control-sm border-left-warning shadow-sm" onchange="this.form.submit()">
                                <option value="">-- Semua Unit --</option>
                                <?php foreach($sekolah_list as $sek): ?>
                                    <option value="<?= $sek['nama_sekolah']; ?>" <?= ($sekolah_pilih == $sek['nama_sekolah']) ? 'selected' : ''; ?>>
                                        <?= $sek['nama_sekolah']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if($bulan_pilih != date('m') || $tahun_pilih != date('Y') || $sekolah_pilih != '' || $jenis_pilih != ''): ?>
                                <a href="/simpanan" class="btn btn-danger btn-sm shadow-sm ml-1" title="Reset Filter"><i class="fas fa-times"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </form>

            <div class="col-md-3 col-sm-12 mb-2">
                <label class="small font-weight-bold text-gray-700">Pencarian Cepat:</label>
                <div class="input-group input-group-sm shadow-sm">
                    <input type="text" id="customSearch" class="form-control border-left-info" placeholder="Cari teks pada tabel...">
                    <div class="input-group-append">
                        <span class="input-group-text bg-info text-white border-info"><i class="fas fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Tanggal</th>
                        <th>Anggota (Penyetor)</th>
                        <th>Jenis Simpanan</th>
                        <th>Periode</th>
                        <th>Nominal</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($simpanan) > 0): ?>
                        <?php $i = 1; foreach ($simpanan as $row) : ?>
                        <tr>
                            <td class="text-center"><?= $i++; ?></td>
                            <td class="text-center font-weight-bold"><?= date('d/m/Y', strtotime($row['tanggal_transaksi'])); ?></td>
                            <td>
                                <div class="font-weight-bold text-gray-800"><?= $row['nama_anggota']; ?></div>
                                <div class="small text-muted">Sekolah: <?= $row['nama_sekolah']; ?></div>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $row['warna_badge']; ?> px-2 py-2 shadow-sm" style="font-size: 0.85rem;">
                                    <?= $row['nama_simpanan']; ?>
                                </span>
                            </td>
                            <td class="text-center font-weight-bold text-secondary">
                                <?php 
                                    $namaBulanSingkat = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des']; 
                                    echo $row['periode_bulan'] ? $namaBulanSingkat[(int)$row['periode_bulan']] . ' ' . $row['periode_tahun'] : '-';
                                ?>
                            </td>
                            <td class="text-right font-weight-bold text-success">
                                Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-primary btn-sm dropdown-toggle shadow-sm" type="button" id="dropdownMenuButton<?= $row['id_simpanan']; ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-cog"></i> Opsi
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuButton<?= $row['id_simpanan']; ?>">
                                        <a class="dropdown-item text-success font-weight-bold" href="/simpanan/cetak/<?= $row['id_simpanan']; ?>" target="_blank">
                                            <i class="fas fa-print fa-sm fa-fw mr-2"></i> Cetak Bukti
                                        </a>
                                        <?php if(session()->get('role') == 'Administrator'): ?>
                                        <a class="dropdown-item text-warning font-weight-bold" href="/simpanan/edit/<?= $row['id_simpanan']; ?>">
                                            <i class="fas fa-edit fa-sm fa-fw mr-2"></i> Edit Data
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item text-danger font-weight-bold btn-hapus" href="/simpanan/delete/<?= $row['id_simpanan']; ?>">
                                            <i class="fas fa-trash fa-sm fa-fw mr-2"></i> Hapus Transaksi
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php endif; ?>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Pastikan tabel ada sebelum inisialisasi DataTables
        if ($('#dataTable').length) {
            var table = $('#dataTable').DataTable({
                "dom": "<'row'<'col-sm-12't>>" +
                       "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                "language": { 
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json",
                    "emptyTable": "Tidak ada transaksi simpanan pada periode ini."
                },
                "pageLength": 10,
                "ordering": false, 
                "info": true 
            });

            // 1. Logika Custom Tampilkan Jumlah Baris
            $('#customLength').on('change', function() {
                table.page.len(this.value).draw();
            });

            // 2. Logika Custom Kotak Pencarian Cepat
            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });
        }
    });

    // Notifikasi Sukses
    <?php if(session()->getFlashdata('pesan')): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('pesan'); ?>', showConfirmButton: false, timer: 2500 });
    <?php endif; ?>

    // Notifikasi Error
    <?php if(session()->getFlashdata('error')): ?>
        Swal.fire({ icon: 'error', title: 'Peringatan!', text: '<?= session()->getFlashdata('error'); ?>', confirmButtonColor: '#e74a3b' });
    <?php endif; ?>

    // Konfirmasi Hapus
    document.addEventListener('click', function(e) {
        const btnHapus = e.target.closest('.btn-hapus');
        if (btnHapus) {
            e.preventDefault(); 
            const href = btnHapus.getAttribute('href'); 
            Swal.fire({
                title: 'Hapus Transaksi?',
                text: "Data simpanan ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74a3b',
                cancelButtonColor: '#858796',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) { window.location.href = href; }
            });
        }
    });
    
    // Script Load More Khusus Mobile (Menampilkan SEMUA transaksi saat diklik)
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    if(loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Cari semua elemen transaksi yang sedang disembunyikan (punya class d-none)
            const hiddenItems = document.querySelectorAll('.trx-item.d-none');
            
            // Tampilkan semuanya sekaligus dengan menghapus d-none dan menambah d-flex
            hiddenItems.forEach(function(item) {
                item.classList.remove('d-none');
                item.classList.add('d-flex');
            });
            
            // Sembunyikan tombol setelah diklik
            document.getElementById('loadMoreContainer').style.display = 'none';
        });
    }
    
</script>
<?= $this->endSection(); ?>