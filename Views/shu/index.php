<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php if(session()->get('role') == 'Anggota'): ?>
    <style>
        .shu-header-mobile {
            background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); 
            padding: 45px 20px 80px 20px;
            border-radius: 0 0 30px 30px;
            color: white;
            margin: -24px -24px 0 -24px;
        }
        .shu-card {
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            border: none;
            background: #fff;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }
        .icon-circle-shu {
            width: 45px; height: 45px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background-color: #fff3cd; color: #f6c23e;
            font-size: 1.2rem;
        }
    </style>

    <div class="shu-header-mobile text-center shadow-sm">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <a href="/" class="text-white text-decoration-none"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
            <h6 class="font-weight-bold m-0">Informasi SHU</h6>
            <div style="width: 60px;"></div>
        </div>
        <p class="mb-1 text-white-75 small text-uppercase font-weight-bold" style="letter-spacing: 1px;">Estimasi SHU Anda (Tahun <?= date('Y'); ?>)</p>
        <h1 class="font-weight-bold mb-0">Rp <?= number_format($estimasi_shu_total ?? 0, 2, ',', '.'); ?></h1>
    </div>

    <div class="px-2 mb-5">
        <div class="card shu-card p-4 mb-4">
            <h6 class="font-weight-bold text-gray-800 mb-3 border-bottom pb-2">Rincian Perolehan Estimasi</h6>
            
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center">
                    <div class="icon-circle-shu mr-3"><i class="fas fa-piggy-bank"></i></div>
                    <div>
                        <div class="text-xs font-weight-bold text-gray-600 text-uppercase">Jasa Modal</div>
                        <div class="text-xs text-muted">Berdasarkan Total Simpanan</div>
                    </div>
                </div>
                <div class="font-weight-bold text-success" style="font-size: 0.95rem;">Rp <?= number_format($shu_modal ?? 0, 2, ',', '.'); ?></div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="icon-circle-shu mr-3"><i class="fas fa-hand-holding-usd"></i></div>
                    <div>
                        <div class="text-xs font-weight-bold text-gray-600 text-uppercase">Jasa Anggota</div>
                        <div class="text-xs text-muted">Berdasarkan Partisipasi Pinjaman</div>
                    </div>
                </div>
                <div class="font-weight-bold text-success" style="font-size: 0.95rem;">Rp <?= number_format($shu_pinjaman ?? 0, 2, ',', '.'); ?></div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-body p-3 bg-light" style="border-radius: 15px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="font-weight-bold text-primary mb-1 text-sm"><i class="fas fa-chart-line mr-2"></i>Total Laba Koperasi</h6>
                        <div class="text-xs text-muted">Tahun Buku <?= date('Y'); ?> (Sementara)</div>
                    </div>
                    <h5 class="font-weight-bold text-primary mb-0">Rp <?= number_format($total_shu_koperasi ?? 0, 2, ',', '.'); ?></h5>
                </div>
            </div>
        </div>

        <h6 class="font-weight-bold text-gray-800 mb-3 px-1">Riwayat Penerimaan SHU</h6>
        <div class="card border-0 shadow-sm mb-5" style="border-radius: 15px;">
            <div class="list-group list-group-flush">
                <?php if(empty($riwayat_shu)): ?>
                    <div class="list-group-item text-center text-muted text-xs py-4 border-0" style="border-radius: 15px;">Belum ada riwayat pencairan SHU di tahun-tahun sebelumnya.</div>
                <?php else: ?>
                    <?php foreach($riwayat_shu as $row): ?>
                        <div class="list-group-item p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="font-weight-bold text-gray-800 text-sm">Tahun Buku <?= $row['tahun_buku']; ?></div>
                                <div class="text-xs text-muted">Diterima: <?= date('d M Y', strtotime($row['tanggal_cair'])); ?></div>
                            </div>
                            <div class="font-weight-bold text-success">
                                + Rp <?= number_format($row['nominal_cair'], 2, ',', '.'); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php else: ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Laporan Sisa Hasil Usaha (SHU)</h1>
    <button onclick="window.print()" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-print mr-1"></i> Cetak Laporan
    </button>
</div>

<div class="card shadow mb-4 d-print-none">
    <div class="card-body py-3">
        <form action="/shu" method="GET" class="form-inline">
            <label class="font-weight-bold mr-3" for="tahun">Pilih Tahun Buku:</label>
            <select name="tahun" id="tahun" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                <?php foreach($tahun_tersedia as $t): ?>
                    <option value="<?= $t['tahun']; ?>" <?= ($t['tahun'] == $tahun_aktif) ? 'selected' : ''; ?>>
                        Tahun <?= $t['tahun']; ?>
                    </option>
                <?php endforeach; ?>
                <?php if(empty($tahun_tersedia)): ?>
                    <option value="<?= date('Y'); ?>">Tahun <?= date('Y'); ?></option>
                <?php endif; ?>
            </select>
            <noscript><button type="submit" class="btn btn-sm btn-primary">Tampilkan</button></noscript>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body p-5 text-dark" style="background-color: #fff; font-family: 'Times New Roman', Times, serif; font-size: 1.1rem;">
        
        <div class="text-center mb-4">
            <h4 class="font-weight-bold text-uppercase mb-1" style="color: #000;">LAPORAN PENDAPATAN DAN PENGELUARAN (SHU)</h4>
            <h5 class="font-weight-bold" style="color: #000;">KOPERASI SIMPAN PINJAM</h5>
            <p class="mb-0">Keadaan per 31 Desember <?= $tahun_aktif; ?></p>
            <hr style="border-top: 2px solid #000;">
        </div>

        <div class="table-responsive">
            <table class="table table-borderless table-sm text-dark" width="100%" cellspacing="0">
                <thead style="border-bottom: 2px solid #000;">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="60%">Uraian</th>
                        <th width="35%" class="text-right">Keadaan 31 Desember <?= $tahun_aktif; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="font-weight-bold text-center">1.</td>
                        <td class="font-weight-bold" colspan="2">Pendapatan</td>
                    </tr>
                    <?php 
                        $noPendapatan = 1;
                        $totalPendapatan = 0;
                        if (!empty($list_pendapatan)) {
                            foreach($list_pendapatan as $p) : 
                                $totalPendapatan += $p['total'];
                    ?>
                    <tr>
                        <td></td>
                        <td>1.<?= $noPendapatan++; ?>. <?= $p['kategori']; ?></td>
                        <td class="text-right">Rp. <?= number_format($p['total'], 2, ',', '.'); ?></td>
                    </tr>
                    <?php 
                            endforeach; 
                        } else {
                            echo "<tr><td></td><td colspan='2' class='text-muted font-italic'>Belum ada catatan pendapatan.</td></tr>";
                        }
                    ?>
                    
                    <tr style="border-top: 1px solid #000; border-bottom: 1px solid #000;">
                        <td></td>
                        <td class="font-weight-bold text-right pr-4">Jumlah Pendapatan</td>
                        <td class="font-weight-bold text-right">Rp. <?= number_format($totalPendapatan, 2, ',', '.'); ?></td>
                    </tr>
                    <tr><td colspan="3">&nbsp;</td></tr> 
                    
                    <tr>
                        <td class="font-weight-bold text-center">2.</td>
                        <td class="font-weight-bold" colspan="2">Pengeluaran</td>
                    </tr>
                    <?php 
                        $noPengeluaran = 1;
                        $totalPengeluaran = 0;
                        if (!empty($list_pengeluaran)) {
                            foreach($list_pengeluaran as $b) : 
                                $totalPengeluaran += $b['total'];
                    ?>
                    <tr>
                        <td></td>
                        <td>2.<?= $noPengeluaran++; ?>. <?= $b['kategori']; ?></td>
                        <td class="text-right">Rp. <?= number_format($b['total'], 2, ',', '.'); ?></td>
                    </tr>
                    <?php 
                            endforeach; 
                        } else {
                            echo "<tr><td></td><td colspan='2' class='text-muted font-italic'>Belum ada catatan pengeluaran.</td></tr>";
                        }
                    ?>
                    
                    <tr style="border-top: 1px solid #000; border-bottom: 1px solid #000;">
                        <td></td>
                        <td class="font-weight-bold text-right pr-4">Jumlah Pengeluaran</td>
                        <td class="font-weight-bold text-right">Rp. <?= number_format($totalPengeluaran, 2, ',', '.'); ?></td>
                    </tr>
                    <tr><td colspan="3">&nbsp;</td></tr> 
                    
                    <?php $labaSHU = $totalPendapatan - $totalPengeluaran; ?>
                    <tr style="border-top: 2px solid #000; border-bottom: 2px solid #000; background-color: #f8f9fa !important;" class="font-weight-bold">
                        <td class="text-center">3.</td>
                        <td>Sisa Hasil Usaha (SHU) Tahun <?= $tahun_aktif; ?></td>
                        <td class="text-right <?= ($labaSHU < 0) ? 'text-danger' : ''; ?>">
                            Rp. <?= number_format($labaSHU, 2, ',', '.'); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p>Denpasar, 31 Desember <?= $tahun_aktif; ?><br>Ketua Koperasi</p>
                <br><br><br>
                <div contenteditable="true" class="font-weight-bold d-inline-block pb-1" style="border-bottom: 2px solid #000; min-width: 220px; cursor: text; outline: none;" title="Klik teks ini untuk mengubah nama">
                    ( Nama Ketua Koperasi )
                </div>
            </div>
        </div>

    </div>
</div>

<style>
@media print {
    body { background-color: #fff !important; }
    #wrapper #content-wrapper { background-color: #fff !important; }
    .navbar, .sidebar, .d-print-none, footer { display: none !important; }
    .card { border: none !important; box-shadow: none !important; }
    .card-body { padding: 0 !important; }
}
</style>

<?php endif; ?>
<?= $this->endSection(); ?>