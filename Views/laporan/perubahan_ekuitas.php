<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-layer-group mr-2 text-primary"></i>Laporan Perubahan Ekuitas</h1>
    <button onclick="window.print()" class="btn btn-sm btn-primary shadow-sm d-none d-sm-inline-block">
        <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan
    </button>
</div>

<div class="card shadow mb-4 border-bottom-primary">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-primary text-center text-uppercase">Laporan Perubahan Ekuitas (Modal Koperasi)</h6>
        <div class="text-center text-muted small mt-1">Periode s/d <?= date('d F Y'); ?></div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light text-gray-800 text-center">
                    <tr>
                        <th class="align-middle">Komponen Ekuitas</th>
                        <th class="align-middle">Penambahan<br><small>(Setoran Masuk)</small></th>
                        <th class="align-middle">Pengurangan<br><small>(Penarikan/Keluar)</small></th>
                        <th class="align-middle bg-primary text-white">Saldo Akhir<br><small>(Neto)</small></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-light">
                        <td colspan="4" class="font-weight-bold text-gray-800"><i class="fas fa-wallet mr-2 text-secondary"></i>Modal Simpanan Anggota</td>
                    </tr>
                    <?php foreach($rincian_ekuitas as $namaSimpanan => $data): ?>
                        <tr>
                            <td class="pl-4"><?= $namaSimpanan; ?></td>
                            <td class="text-right text-success">+ Rp <?= number_format($data['setor'], 2, ',', '.'); ?></td>
                            <td class="text-right text-danger">- Rp <?= number_format($data['tarik'], 2, ',', '.'); ?></td>
                            <td class="text-right font-weight-bold text-gray-900 bg-light">Rp <?= number_format($data['bersih'], 2, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <tr style="border-top: 2px solid #d1d3e2;">
                        <td colspan="3" class="font-weight-bold text-right text-gray-800">Total Modal Simpanan:</td>
                        <td class="text-right font-weight-bold text-primary" style="font-size: 1.1rem;">Rp <?= number_format($total_modal_simpanan, 2, ',', '.'); ?></td>
                    </tr>

                    <tr class="bg-light mt-2">
                        <td colspan="4" class="font-weight-bold text-gray-800"><i class="fas fa-chart-line mr-2 text-secondary"></i>Laba Ditahan / Keuntungan</td>
                    </tr>
                    <tr>
                        <td class="pl-4">Sisa Hasil Usaha (SHU) Tahun Berjalan</td>
                        <td class="text-right text-success">+ Rp <?= number_format($shu_berjalan, 2, ',', '.'); ?></td>
                        <td class="text-right text-danger">- Rp 0</td>
                        <td class="text-right font-weight-bold text-gray-900 bg-light">Rp <?= number_format($shu_berjalan, 2, ',', '.'); ?></td>
                    </tr>
                </tbody>
                <tfoot style="border-top: 3px solid #4e73df;">
                    <tr>
                        <th colspan="3" class="text-right font-weight-bold text-gray-900 text-uppercase" style="font-size: 1.2rem;">Total Kekayaan Bersih (Ekuitas Akhir):</th>
                        <th class="text-right font-weight-bold text-white bg-primary" style="font-size: 1.2rem;">Rp <?= number_format($total_ekuitas_akhir, 2, ',', '.'); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="mt-4 text-muted text-xs text-center">
            * Laporan ini mencerminkan total hak modal dan kekayaan yang dimiliki oleh seluruh anggota KPN Sri Utama pada tanggal dicetak.
        </div>
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        .card, .card * { visibility: visible; }
        .card { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none !important; border: none !important;}
        .card-header { border-bottom: 2px solid #000 !important; }
        .bg-primary { background-color: #f8f9fc !important; color: #000 !important; -webkit-print-color-adjust: exact; }
    }
</style>

<?= $this->endSection(); ?>