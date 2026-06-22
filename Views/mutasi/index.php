<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<style>
    .mobile-container { max-width: 480px; margin: 0 auto; padding-bottom: 30px; }
    .sticky-top-mobile {
        position: -webkit-sticky; position: sticky; top: 0; z-index: 1050;
        background: #00529C; padding: 20px 24px; margin-top: -24px; margin-left: -24px; margin-right: -24px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .app-header {
        background: linear-gradient(135deg, #00529C 0%, #003B70 100%);
        padding: 35px 24px 80px 24px; border-bottom-left-radius: 35px; border-bottom-right-radius: 35px;
        color: white; margin-left: -24px; margin-right: -24px; margin-top: -1px;
        box-shadow: 0 4px 15px rgba(0,82,156,0.3); text-align: center;
    }
    .rekap-card {
        margin-top: -50px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); 
        border: none; background: #fff; position: relative; z-index: 10;
    }
</style>

<div class="mobile-container">
    
    <div class="sticky-top-mobile d-flex justify-content-between align-items-center shadow-sm">
        <div class="font-weight-bold text-white d-flex align-items-center" style="font-size: 1.1rem; letter-spacing: 1px;">
            <a href="/" class="text-white text-decoration-none mr-3"><i class="fas fa-arrow-left"></i></a>
            Mutasi Rekening
        </div>
        <a href="#" data-toggle="modal" data-target="#filterModalMobile" class="text-white">
            <i class="fas fa-filter fa-lg"></i>
        </a>
    </div>

    <div class="app-header">
        <?php 
            $namaBulanSingkat = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; 
            $teksPeriode = ($bulan_pilih == '' && $tahun_pilih == '') ? 'Seluruh Periode' : (($bulan_pilih != '' ? $namaBulanSingkat[(int)$bulan_pilih] : '') . ' ' . $tahun_pilih);
        ?>
        <p class="mb-1 text-white-50 small text-uppercase font-weight-bold">Periode Transaksi</p>
        <h3 class="font-weight-bold mb-0"><?= trim($teksPeriode); ?></h3>
    </div>

    <div class="px-2 mb-4">
        <div class="card rekap-card p-3 mb-4">
            <div class="row text-center">
                <div class="col-6 border-right">
                    <div class="text-xs text-muted font-weight-bold mb-1">Uang Keluar</div>
                    <div class="font-weight-bold text-danger">Rp <?= number_format($uang_keluar, 2, ',', '.'); ?></div>
                </div>
                <div class="col-6">
                    <div class="text-xs text-muted font-weight-bold mb-1">Uang Masuk</div>
                    <div class="font-weight-bold text-success">Rp <?= number_format($uang_masuk, 2, ',', '.'); ?></div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3 px-1">
            <h6 class="font-weight-bold text-gray-800 mb-0">Detail Riwayat</h6>
            <span class="badge badge-light text-muted shadow-sm px-2 py-1"><?= $total_baris; ?> Trx</span>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="list-group list-group-flush">
                <?php if(empty($mutasi)): ?>
                    <div class="list-group-item text-center text-muted text-xs py-5 border-0" style="border-radius: 15px;">
                        <i class="fas fa-receipt fa-3x text-gray-300 mb-3 d-block"></i>
                        Tidak ada transaksi pada periode ini.
                    </div>
                <?php else: ?>
                    <?php foreach($mutasi as $trx): 
                        if ($trx['tipe'] == 'Angsuran') {
                            $warna = 'warning'; $ikon = 'fa-file-invoice-dollar'; $tanda = '-';
                        } elseif ($trx['jenis_transaksi'] == 'Tarik') {
                            $warna = 'danger'; $ikon = 'fa-arrow-up'; $tanda = '-';
                        } else {
                            $warna = 'success'; $ikon = 'fa-arrow-down'; $tanda = '+';
                        }
                    ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center p-3 border-bottom-light">
                            <div class="d-flex align-items-center flex-grow-1 overflow-hidden pr-2">
                                <div class="bg-icon-<?= $warna; ?> rounded-circle d-flex align-items-center justify-content-center mr-3 flex-shrink-0" style="width: 40px; height: 40px;">
                                    <i class="fas <?= $ikon; ?> text-<?= $warna; ?>"></i>
                                </div>
                                <div class="text-truncate">
                                    <div class="font-weight-bold text-gray-800 text-sm text-truncate">
                                        <?= ($trx['tipe'] == 'Angsuran') ? 'Angsuran ' : ''; ?><?= $trx['keterangan']; ?>
                                    </div>
                                    <div class="text-xs text-muted"><?= date('d M Y', strtotime($trx['tanggal'])); ?></div>
                                </div>
                            </div>
                            <div class="font-weight-bold text-<?= $warna; ?> text-sm flex-shrink-0">
                                <?= $tanda; ?> Rp <?= number_format($trx['nominal'], 2, ',', '.'); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if($total_pages > 1): ?>
            <div class="d-flex justify-content-between align-items-center mt-3 mb-2 px-1">
                
                <?php if($page_sekarang > 1): ?>
                    <a href="?bulan=<?= $bulan_pilih; ?>&tahun=<?= $tahun_pilih; ?>&page=<?= $page_sekarang - 1; ?>" class="btn btn-sm btn-outline-primary shadow-sm" style="border-radius: 12px; font-weight: bold;">
                        <i class="fas fa-chevron-left mr-1"></i> Kembali
                    </a>
                <?php else: ?>
                    <div style="width: 85px;"></div> <?php endif; ?>

                <span class="text-xs text-muted font-weight-bold bg-white px-3 py-2 shadow-sm" style="border-radius: 12px;">
                    Hal <?= $page_sekarang; ?> dari <?= $total_pages; ?>
                </span>

                <?php if($page_sekarang < $total_pages): ?>
                    <a href="?bulan=<?= $bulan_pilih; ?>&tahun=<?= $tahun_pilih; ?>&page=<?= $page_sekarang + 1; ?>" class="btn btn-sm btn-primary shadow-sm" style="border-radius: 12px; font-weight: bold;">
                        Lanjut <i class="fas fa-chevron-right ml-1"></i>
                    </a>
                <?php else: ?>
                    <div style="width: 85px;"></div> <?php endif; ?>
                
            </div>
        <?php endif; ?>

    </div>
</div>

<div class="modal fade" id="filterModalMobile" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="align-items: flex-end; margin: 0; min-height: 100%;">
        <div class="modal-content w-100" style="border-radius: 25px 25px 0 0; border: none; padding-bottom: 20px;">
            <div class="modal-header border-0 pb-1 pt-4 px-4">
                <h6 class="modal-title font-weight-bold text-gray-800">Filter Periode Mutasi</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="text-danger">&times;</span>
                </button>
            </div>
            <div class="modal-body px-4">
                <form action="" method="get">
                    <div class="form-group mb-3">
                        <label class="text-xs font-weight-bold text-primary mb-1">Pilih Bulan</label>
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

<?= $this->endSection(); ?>