<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-balance-scale mr-2 text-info"></i>Laporan Neraca Keuangan</h1>
    <button onclick="window.print()" class="btn btn-sm btn-primary shadow-sm d-none d-sm-inline-block">
        <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan
    </button>
</div>

<div class="card shadow mb-4 d-print-none">
    <div class="card-body py-3">
        <form action="" method="get" class="form-inline">
            <label class="font-weight-bold text-gray-800 mr-3">Potret Neraca Per Tahun:</label>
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

<div class="d-print-none">
    <?php if(round($total_aktiva) === round($total_pasiva)): ?>
        <div class="alert alert-success border-left-success shadow-sm py-2 mb-4 d-flex align-items-center" style="border-radius: 10px;">
            <i class="fas fa-check-circle fa-2x mr-3"></i>
            <div>
                <h6 class="font-weight-bold mb-0">Status: SEIMBANG (BALANCED)</h6>
                <span class="text-sm">Total Harta selaras dengan Total Ekuitas. Data tervalidasi siap cetak.</span>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger border-left-danger shadow-sm py-2 mb-4" style="border-radius: 10px;">
            <i class="fas fa-exclamation-triangle mr-2"></i> Status: TIDAK SEIMBANG. Ada selisih pada Jurnal Arus Kas.
        </div>
    <?php endif; ?>
</div>

<div class="card shadow mb-4 border-bottom-info">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-info text-center text-uppercase">Neraca Laporan Posisi Keuangan</h6>
        <div class="text-center text-muted small mt-1">Per 31 Desember <?= $tahun_aktif; ?></div>
    </div>
    <div class="card-body p-0">
        <div class="row m-0">
            <div class="col-lg-6 p-0 border-right">
                <table class="table table-borderless table-hover mb-0">
                    <thead class="bg-light border-bottom">
                        <tr>
                            <th class="text-gray-900 font-weight-bold"><i class="fas fa-briefcase mr-2 text-primary"></i>AKTIVA (HARTA)</th>
                            <th class="text-right text-gray-900 font-weight-bold">Jumlah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="2" class="font-weight-bold text-gray-700 pt-3">Aktiva Lancar</td>
                        </tr>
                        <tr>
                            <td class="pl-4 text-gray-600">Kas & Bank Koperasi</td>
                            <td class="text-right text-gray-800"><?= number_format($kas, 2, ',', '.'); ?></td>
                        </tr>
                        <tr>
                            <td class="pl-4 text-gray-600">Piutang Pinjaman Anggota</td>
                            <td class="text-right text-gray-800"><?= number_format($piutang, 2, ',', '.'); ?></td>
                        </tr>
                        <tr><td colspan="2" class="py-4"></td></tr>
                    </tbody>
                    <tfoot style="border-top: 2px solid #36b9cc;">
                        <tr class="bg-light">
                            <td class="font-weight-bold text-gray-900 py-3" style="font-size: 1.1rem;">TOTAL AKTIVA</td>
                            <td class="text-right font-weight-bold text-primary py-3" style="font-size: 1.1rem;">Rp <?= number_format($total_aktiva, 2, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="col-lg-6 p-0">
                <table class="table table-borderless table-hover mb-0">
                    <thead class="bg-light border-bottom">
                        <tr>
                            <th class="text-gray-900 font-weight-bold"><i class="fas fa-layer-group mr-2 text-warning"></i>PASIVA (EKUITAS)</th>
                            <th class="text-right text-gray-900 font-weight-bold">Jumlah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="2" class="font-weight-bold text-gray-700 pt-3">Modal / Ekuitas Anggota</td>
                        </tr>
                        <?php foreach($rincian_simpanan as $namaSimpanan => $nominal): ?>
                            <tr>
                                <td class="pl-4 text-gray-600"><?= $namaSimpanan; ?></td>
                                <td class="text-right text-gray-800"><?= number_format($nominal, 2, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <tr>
                            <td colspan="2" class="font-weight-bold text-gray-700 mt-2">Laba Ditahan / Keuntungan</td>
                        </tr>
                        <tr>
                            <td class="pl-4 text-gray-600">SHU Tahun Berjalan</td>
                            <td class="text-right text-gray-800"><?= number_format($shu_berjalan, 2, ',', '.'); ?></td>
                        </tr>
                    </tbody>
                    <tfoot style="border-top: 2px solid #36b9cc;">
                        <tr class="bg-light">
                            <td class="font-weight-bold text-gray-900 py-3" style="font-size: 1.1rem;">TOTAL PASIVA</td>
                            <td class="text-right font-weight-bold text-warning py-3" style="font-size: 1.1rem;">Rp <?= number_format($total_pasiva, 2, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Penyesuaian garis cetak agar tabel kiri-kanan tercetak sempurna */
    @media print {
        body * { visibility: hidden; }
        .card, .card * { visibility: visible; }
        .card { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none !important; border: 1px solid #ddd !important;}
        .card-header { border-bottom: 2px solid #000 !important; }
        .bg-light { background-color: #f8f9fc !important; color: #000 !important; -webkit-print-color-adjust: exact; }
        
        /* Memastikan sistem Grid Kiri Kanan tidak hancur saat di print di kertas A4 */
        .col-lg-6 { width: 50% !important; float: left !important; }
        .row { display: block !important; width: 100% !important; clear: both !important; }
    }
</style>

<?= $this->endSection(); ?>