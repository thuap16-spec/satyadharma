<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-users mr-2 text-primary"></i>Rekap SHU Anggota</h1>
    <div>
        <button onclick="window.print()" class="btn btn-sm btn-secondary shadow-sm mr-2 d-none d-sm-inline-block">
            <i class="fas fa-list mr-1"></i> Cetak Tabel
        </button>
        <a href="/laporan/rekap-shu-anggota?tahun=<?= $tahun_aktif; ?>&cetak=slip" target="_blank" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-print mr-1"></i> Cetak Slip Amplop (Massal)
        </a>
    </div>
</div>

<div class="card shadow mb-4 d-print-none">
    <div class="card-body py-3">
        <form action="" method="get" class="form-inline">
            <label class="font-weight-bold text-gray-800 mr-3">Pilih Tahun Buku:</label>
            <select name="tahun" class="form-control form-control-sm mr-2" style="border-radius: 8px;">
                <?php foreach($tahun_tersedia as $t): ?>
                    <option value="<?= $t['tahun']; ?>" <?= ($t['tahun'] == $tahun_aktif) ? 'selected' : ''; ?>><?= $t['tahun']; ?></option>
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
    <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary text-uppercase">Daftar Penerima SHU Tahun <?= $tahun_aktif; ?></h6>
        <span class="badge badge-success p-2" style="font-size: 0.9rem;">Total Dibagikan: Rp <?= number_format($total_shu_dibagikan, 2, ',', '.'); ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="bg-light text-gray-800">
                    <tr>
                        <th width="5%" class="text-center align-middle">No</th>
                        <th class="align-middle">Nama Anggota / NIP</th>
                        <th class="text-right align-middle">Akumulasi Simpanan</th>
                        <th class="text-right align-middle border-left">Jasa Modal<br><small class="text-muted">(Dari Simpanan)</small></th>
                        <th class="text-right align-middle">Jasa Anggota<br><small class="text-muted">(Dari Pinjaman)</small></th>
                        <th class="text-right align-middle bg-light border-left text-primary">Total Hak SHU<br><small>(Diterima)</small></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($rekap_shu)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data anggota aktif atau transaksi pada tahun ini.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach($rekap_shu as $row): ?>
                        <tr>
                            <td class="text-center align-middle"><?= $no++; ?></td>
                            <td class="align-middle">
                                <div class="font-weight-bold text-gray-800"><?= $row['nama_anggota']; ?></div>
                                <div class="small text-muted"><?= $row['nip'] ?: 'NIP Belum Diatur'; ?></div>
                            </td>
                            <td class="text-right align-middle text-gray-700"><?= number_format($row['simpanan'], 2, ',', '.'); ?></td>
                            
                            <td class="text-right align-middle text-success border-left">+ <?= number_format($row['jasa_modal'], 2, ',', '.'); ?></td>
                            <td class="text-right align-middle text-info">+ <?= number_format($row['jasa_anggota'], 2, ',', '.'); ?></td>
                            
                            <td class="text-right align-middle font-weight-bold text-primary bg-light border-left" style="font-size: 1.05rem;">
                                Rp <?= number_format($row['total_shu'], 2, ',', '.'); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        .card, .card * { visibility: visible; }
        .card { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none !important; border: 1px solid #ddd !important;}
        .card-header { border-bottom: 2px solid #000 !important; }
        .badge { color: #000 !important; border: 1px solid #000; }
        .bg-light { background-color: #f8f9fc !important; -webkit-print-color-adjust: exact; }
    }
</style>
<?= $this->endSection(); ?>