<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php
// Kalkulasi Total Otomatis dari Controller
$totalPendapatan = 0;
foreach($list_pendapatan as $p) { $totalPendapatan += $p['total']; }

$totalPengeluaran = 0;
foreach($list_pengeluaran as $p) { $totalPengeluaran += $p['total']; }

$shuBersih = $totalPendapatan - $totalPengeluaran;
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-chart-line mr-2 text-success"></i>Laporan Perhitungan Hasil Usaha (PHU)</h1>
    <button onclick="window.print()" class="btn btn-sm btn-primary shadow-sm d-none d-sm-inline-block">
        <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan
    </button>
</div>

<div class="card shadow mb-4 d-print-none">
    <div class="card-body py-3">
        <form action="" method="get" class="form-inline">
            <label class="font-weight-bold text-gray-800 mr-3">Pilih Tahun Buku:</label>
            <select name="tahun" class="form-control form-control-sm mr-2" style="border-radius: 8px;">
                <?php foreach($tahun_tersedia as $t): ?>
                    <option value="<?= $t['tahun']; ?>" <?= ($t['tahun'] == $tahun_aktif) ? 'selected' : ''; ?>>
                        <?= $t['tahun']; ?>
                    </option>
                <?php endforeach; ?>
                <?php if(empty($tahun_tersedia)): ?>
                    <option value="<?= date('Y'); ?>"><?= date('Y'); ?></option>
                <?php endif; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-primary shadow-sm" style="border-radius: 8px;">Tampilkan</button>
        </form>
    </div>
</div>

<div class="card shadow mb-4 border-bottom-success">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-success text-center text-uppercase">Laporan Perhitungan Hasil Usaha (SHU)</h6>
        <div class="text-center text-muted small mt-1">Tahun Buku <?= $tahun_aktif; ?></div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light text-gray-800">
                    <tr>
                        <th class="align-middle">Keterangan Akun</th>
                        <th class="align-middle text-right" width="25%">Jumlah (Rp)</th>
                        <th class="align-middle text-right" width="25%">Total (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-light">
                        <td colspan="3" class="font-weight-bold text-gray-800"><i class="fas fa-plus-circle mr-2 text-success"></i>1. PENDAPATAN OPERASIONAL</td>
                    </tr>
                    <?php if(empty($list_pendapatan)): ?>
                        <tr><td colspan="3" class="text-center text-muted">Belum ada data pendapatan.</td></tr>
                    <?php else: ?>
                        <?php foreach($list_pendapatan as $p): ?>
                        <tr>
                            <td class="pl-4"><?= $p['kategori']; ?></td>
                            <td class="text-right text-gray-700"><?= number_format($p['total'], 2, ',', '.'); ?></td>
                            <td></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr style="border-top: 2px solid #d1d3e2;">
                        <td class="font-weight-bold text-right text-gray-800">Total Pendapatan:</td>
                        <td></td>
                        <td class="text-right font-weight-bold text-success">Rp <?= number_format($totalPendapatan, 2, ',', '.'); ?></td>
                    </tr>

                    <tr class="bg-light mt-2">
                        <td colspan="3" class="font-weight-bold text-gray-800"><i class="fas fa-minus-circle mr-2 text-danger"></i>2. BEBAN OPERASIONAL</td>
                    </tr>
                    <?php if(empty($list_pengeluaran)): ?>
                        <tr><td colspan="3" class="text-center text-muted">Belum ada data pengeluaran/beban.</td></tr>
                    <?php else: ?>
                        <?php foreach($list_pengeluaran as $p): ?>
                        <tr>
                            <td class="pl-4"><?= $p['kategori']; ?></td>
                            <td class="text-right text-gray-700"><?= number_format($p['total'], 2, ',', '.'); ?></td>
                            <td></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr style="border-top: 2px solid #d1d3e2;">
                        <td class="font-weight-bold text-right text-gray-800">Total Beban Operasional:</td>
                        <td></td>
                        <td class="text-right font-weight-bold text-danger">(Rp <?= number_format($totalPengeluaran, 2, ',', '.'); ?>)</td>
                    </tr>
                </tbody>
                <tfoot style="border-top: 3px solid #1cc88a;">
                    <tr>
                        <th class="text-right font-weight-bold text-gray-900 text-uppercase" style="font-size: 1.1rem;">Sisa Hasil Usaha (SHU) Bersih:</th>
                        <th></th>
                        <th class="text-right font-weight-bold text-white bg-success" style="font-size: 1.1rem;">Rp <?= number_format($shuBersih, 2, ',', '.'); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="row mt-5">
            <div class="col-md-12">
                <h6 class="font-weight-bold text-gray-800 mb-3 text-center text-uppercase border-bottom pb-2">Rencana Alokasi Pembagian SHU (Sesuai AD/ART)</h6>
                <table class="table table-bordered table-sm text-dark table-hover shadow-sm">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%" class="text-center align-middle">No</th>
                            <th class="align-middle">Pos Alokasi Dana</th>
                            <th width="15%" class="text-center align-middle">Porsi (%)</th>
                            <th width="30%" class="text-right align-middle">Nominal Distribusi (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            // DEKLARASIKAN DI SINI AGAR AMAN DARI ERROR
                            $cekTotalPersen = 0;
                            $cekTotalNominal = 0;
                        ?>
                        <?php if(empty($rincian_alokasi)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Master Alokasi SHU belum diatur di menu Pengaturan.</td></tr>
                        <?php else: ?>
                            <?php 
                                $no = 1;
                                foreach($rincian_alokasi as $alokasi): 
                                    $cekTotalPersen += $alokasi['persentase'];
                                    $cekTotalNominal += $alokasi['nominal'];
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="pl-3"><?= $alokasi['nama_alokasi']; ?></td>
                                <td class="text-center font-weight-bold text-secondary"><?= rtrim(rtrim(number_format($alokasi['persentase'], 2, ',', '.'), '0'), ','); ?> %</td>
                                <td class="text-right font-weight-bold text-primary">Rp <?= number_format($alokasi['nominal'], 2, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <tfoot style="border-top: 2px solid #000;">
                        <tr class="bg-light">
                            <td colspan="2" class="text-right font-weight-bold text-gray-900 py-2">Total Pembagian Keseluruhan:</td>
                            <td class="text-center font-weight-bold <?= $cekTotalPersen == 100 ? 'text-success' : 'text-danger'; ?> py-2">
                                <?= $cekTotalPersen; ?> %
                            </td>
                            <td class="text-right font-weight-bold text-success py-2" style="font-size: 1.1rem;">
                                Rp <?= number_format($cekTotalNominal, 2, ',', '.'); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
                
                <?php if(isset($cekTotalPersen) && $cekTotalPersen != 100): ?>
                    <div class="text-danger text-xs text-center mt-2 d-print-none">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Peringatan: Total persentase saat ini tidak 100%. Silakan sesuaikan di menu Master Alokasi SHU.
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        .card, .card * { visibility: visible; }
        .card { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none !important; border: none !important;}
        .card-header { border-bottom: 2px solid #000 !important; }
        .bg-success { background-color: #f8f9fc !important; color: #000 !important; -webkit-print-color-adjust: exact; }
    }
</style>

<?= $this->endSection(); ?>