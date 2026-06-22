<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php
// Kalkulasi Total Modal dan Penyaluran Pinjaman
$totalModalSendiri = 0;
foreach($modal_sendiri as $m) { $totalModalSendiri += $m['total']; }

$totalModalTambahan = 0;
foreach($modal_tambahan as $m) { $totalModalTambahan += $m['total']; }

$totalModalKeseluruhan = $totalModalSendiri + $totalModalTambahan;

$totalPenyaluran = 0;
foreach($pinjaman_berjalan as $p) { $totalPenyaluran += $p['total']; }

// Hitung LDR (Loan to Deposit Ratio)
$ldr = ($totalModalKeseluruhan > 0) ? round(($totalPenyaluran / $totalModalKeseluruhan) * 100, 2) : 0;
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-chart-pie mr-2 text-primary"></i>Laporan Modal & Bidang Usaha</h1>
    <button onclick="window.print()" class="btn btn-sm btn-primary shadow-sm d-none d-sm-inline-block">
        <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan
    </button>
</div>

<div class="card shadow mb-4 d-print-none">
    <div class="card-body py-3">
        <form action="" method="get" class="form-inline">
            <label class="font-weight-bold text-gray-800 mr-3">Akumulasi s/d Tahun:</label>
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

<div class="card shadow mb-4 border-bottom-primary">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-primary text-center text-uppercase">Posisi Portofolio Modal & Penyaluran Dana</h6>
        <div class="text-center text-muted small mt-1">Akumulasi s/d Tahun <?= $tahun_aktif; ?></div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light text-gray-800">
                    <tr>
                        <th class="align-middle">Keterangan Portofolio</th>
                        <th class="align-middle text-right" width="25%">Jumlah (Rp)</th>
                        <th class="align-middle text-right" width="25%">Total Sub (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-light">
                        <td colspan="3" class="font-weight-bold text-gray-800"><i class="fas fa-download mr-2 text-primary"></i>1. SUMBER DANA (MODAL KOPERASI)</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="pl-4 font-weight-bold text-gray-700">A. Modal Sendiri (Pokok & Wajib)</td>
                    </tr>
                    <?php foreach($modal_sendiri as $m): ?>
                    <tr>
                        <td class="pl-5 text-gray-600">- <?= $m['nama_simpanan']; ?></td>
                        <td class="text-right text-gray-700"><?= number_format($m['total'], 2, ',', '.'); ?></td>
                        <td></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" class="pl-4 font-weight-bold text-gray-700 mt-2">B. Modal Tambahan (Sukarela / Lainnya)</td>
                    </tr>
                    <?php foreach($modal_tambahan as $m): ?>
                    <tr>
                        <td class="pl-5 text-gray-600">- <?= $m['nama_simpanan']; ?></td>
                        <td class="text-right text-gray-700"><?= number_format($m['total'], 2, ',', '.'); ?></td>
                        <td></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr style="border-top: 2px solid #d1d3e2;">
                        <td class="font-weight-bold text-right text-gray-800">Total Modal Keseluruhan:</td>
                        <td></td>
                        <td class="text-right font-weight-bold text-primary" style="font-size: 1.1rem;">Rp <?= number_format($totalModalKeseluruhan, 2, ',', '.'); ?></td>
                    </tr>

                    <tr class="bg-light mt-3">
                        <td colspan="3" class="font-weight-bold text-gray-800"><i class="fas fa-upload mr-2 text-warning"></i>2. PENYALURAN DANA (BIDANG USAHA)</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="pl-4 font-weight-bold text-gray-700">Penyaluran Piutang Pinjaman Anggota (Aktif)</td>
                    </tr>
                    <?php if(empty($pinjaman_berjalan)): ?>
                        <tr><td colspan="3" class="text-center text-muted">Belum ada pinjaman berjalan.</td></tr>
                    <?php else: ?>
                        <?php foreach($pinjaman_berjalan as $p): ?>
                        <tr>
                            <td class="pl-5 text-gray-600">- <?= $p['nama_pinjaman']; ?></td>
                            <td class="text-right text-gray-700"><?= number_format($p['total'], 2, ',', '.'); ?></td>
                            <td></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr style="border-top: 2px solid #d1d3e2;">
                        <td class="font-weight-bold text-right text-gray-800">Total Dana Tersalurkan:</td>
                        <td></td>
                        <td class="text-right font-weight-bold text-warning" style="font-size: 1.1rem;">Rp <?= number_format($totalPenyaluran, 2, ',', '.'); ?></td>
                    </tr>
                    
                    <tr class="bg-light mt-3">
                        <td colspan="3" class="font-weight-bold text-gray-800"><i class="fas fa-tachometer-alt mr-2 text-info"></i>3. INDIKATOR KESEHATAN</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="pl-4 font-weight-bold text-gray-700">Rasio Perputaran Likuiditas (LDR) <br><small class="text-muted text-normal">(Dana Tersalurkan dibagi Total Modal x 100%)</small></td>
                        <td class="text-right font-weight-bold align-middle <?= $ldr > 70 ? 'text-success' : 'text-danger'; ?>" style="font-size: 1.1rem;"><?= $ldr; ?> %</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        .card, .card * { visibility: visible; }
        .card { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none !important; border: none !important;}
        .card-header { border-bottom: 2px solid #000 !important; }
    }
</style>

<?= $this->endSection(); ?>