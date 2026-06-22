<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<h1 class="h3 mb-4 text-gray-800">Buku Besar Kas Koperasi</h1>

<div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Pemasukan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalMasukCard">Rp 0</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-arrow-down fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Pengeluaran</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalKeluarCard">Rp 0</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-arrow-up fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-12 mb-4">
        <div class="card border-left-primary shadow h-100 py-2 bg-primary">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-white text-uppercase mb-1">SALDO KAS SAAT INI</div>
                        <div class="h4 mb-0 font-weight-bold text-white" id="saldoAkhirCard">Rp 0</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-wallet fa-2x text-white-50"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white d-flex align-items-center justify-content-between">
    <h6 class="m-0 font-weight-bold text-primary">
        <i class="fas fa-book-open mr-2"></i>Jurnal Transaksi Kas Berjalan
    </h6>
    
    <div>
        <a href="/arus-kas/export?tgl_awal=<?= esc($tgl_awal ?? '') ?>&tgl_akhir=<?= esc($tgl_akhir ?? '') ?>&kategori=<?= esc($kategori_aktif ?? '') ?>" class="btn btn-sm btn-success shadow-sm mr-2">
            <i class="fas fa-file-excel mr-1"></i> Unduh Excel
        </a>
        
        <?php if (session()->get('role') == 'Administrator') : ?>
        <a href="/arus-kas/create" class="btn btn-sm btn-outline-primary shadow-sm">
            <i class="fas fa-plus mr-1"></i> Input Kas Manual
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
                    <option value="25" selected>25 Baris</option>
                    <option value="50">50 Baris</option>
                    <option value="-1">Semua</option>
                </select>
            </div>
            
            <form action="" method="get" class="col-md-7 col-sm-12 p-0">
                <div class="row m-0 align-items-end">
                    
                    <div class="col-md-3 col-sm-4 mb-2 px-1">
                        <label class="small font-weight-bold text-gray-700">Tanggal Awal:</label>
                        <input type="date" name="tgl_awal" class="form-control form-control-sm border-left-primary shadow-sm" value="<?= esc($tgl_awal); ?>" onchange="this.form.submit()">
                    </div>
                    
                    <div class="col-md-3 col-sm-4 mb-2 px-1">
                        <label class="small font-weight-bold text-gray-700">Tanggal Akhir:</label>
                        <input type="date" name="tgl_akhir" class="form-control form-control-sm border-left-success shadow-sm" value="<?= esc($tgl_akhir); ?>" onchange="this.form.submit()">
                    </div>

                    <div class="col-md-6 col-sm-4 mb-2 px-1">
                        <label class="small font-weight-bold text-gray-700">Kategori Kas:</label>
                        <div class="d-flex">
                            <select name="kategori" class="form-control form-control-sm border-left-info shadow-sm" onchange="this.form.submit()">
                                <option value="Semua">-- Semua Kategori --</option>
                                <?php foreach($list_kategori as $kat): ?>
                                    <option value="<?= $kat['kategori']; ?>" <?= ($kategori_aktif == $kat['kategori']) ? 'selected' : ''; ?>>
                                        <?= $kat['kategori']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            
                            <?php if(!empty($tgl_awal) || !empty($tgl_akhir) || !empty($kategori_aktif) && $kategori_aktif != 'Semua'): ?>
                                <a href="/arus-kas" class="btn btn-danger btn-sm shadow-sm ml-1" title="Reset Filter"><i class="fas fa-times"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </form>

            <div class="col-md-3 col-sm-12 mb-2">
                <label class="small font-weight-bold text-gray-700">Pencarian Cepat:</label>
                <div class="input-group input-group-sm shadow-sm">
                    <input type="text" id="customSearch" class="form-control border-left-warning" placeholder="Cari keterangan...">
                    <div class="input-group-append">
                        <span class="input-group-text bg-warning text-white border-warning"><i class="fas fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-light text-center">
                    <tr>
                        <th width="10%">Tanggal</th>
                        <th width="15%">Kategori</th>
                        <th>Keterangan</th>
                        <th width="12%">Kas Masuk (Debit)</th>
                        <th width="12%">Kas Keluar (Kredit)</th>
                        <th width="15%">Saldo Terakhir</th>
                        <th width="10%">Petugas</th>
                        <th width="5%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        // Variabel Akuntansi
                        $saldoRunning = 0; 
                        $totalDebit = 0;
                        $totalKredit = 0;

                        foreach ($arus_kas as $row) : 
                            // Hitung Saldo
                            if ($row['jenis_kas'] == 'Masuk') {
                                $saldoRunning += $row['nominal'];
                                $totalDebit += $row['nominal'];
                                $debit = $row['nominal'];
                                $kredit = 0;
                            } else {
                                $saldoRunning -= $row['nominal'];
                                $totalKredit += $row['nominal'];
                                $debit = 0;
                                $kredit = $row['nominal'];
                            }
                    ?>
                    <tr>
                        <td class="align-middle text-center"><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                        <td class="align-middle font-weight-bold"><?= $row['kategori']; ?></td>
                        <td class="align-middle text-sm"><?= $row['keterangan']; ?></td>
                        <td class="text-right align-middle text-success font-weight-bold">
                            <?= $debit > 0 ? number_format($debit, 2, ',', '.') : '-'; ?>
                        </td>
                        <td class="text-right align-middle text-danger font-weight-bold">
                            <?= $kredit > 0 ? number_format($kredit, 2, ',', '.') : '-'; ?>
                        </td>
                        <td class="text-right align-middle font-weight-bold text-primary bg-light">
                            <?= number_format($saldoRunning, 2, ',', '.'); ?>
                        </td>
                        <td class="align-middle text-center text-sm"><?= $row['nama_petugas'] ? $row['nama_petugas'] : 'Sistem'; ?></td>
                        
                        <td class="align-middle text-center">
                            <?php 
                                $kategoriSistem = [
                                    'Simpanan Masuk', 'Pengembalian Pokok Pinjaman', 'Bunga Pinjaman Biasa', 
                                    'Bunga Pinjaman Insidentil', 'Pendapatan Administrasi', 'Pencairan Pinjaman', 
                                    'Pendapatan Denda Pinjaman', 'Pendapatan Provisi'
                                ];
                                $isManual = !in_array($row['kategori'], $kategoriSistem);
                                $isAdmin = (session()->get('role') == 'Administrator');
                            ?>
    
                            <?php if($isManual && $isAdmin): ?>
                                <a href="/arus-kas/delete/<?= $row['id_kas']; ?>" class="btn btn-outline-danger btn-sm shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi manual ini?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            <?php elseif(!$isManual): ?>
                                <span class="badge badge-secondary shadow-sm py-2 px-2" title="Transaksi sistem terkunci">
                                    <i class="fas fa-lock"></i>
                                </span>
                            <?php else: ?>
                                <span class="badge badge-danger shadow-sm py-2 px-2" title="Transaksi manual terkunci untuk pengurus">
                                    <i class="fas fa-lock"></i>
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="bg-light font-weight-bold">
                    <tr>
                        <td colspan="3" class="text-right">TOTAL KESELURUHAN:</td>
                        <td class="text-right text-success">Rp <?= number_format($totalDebit, 2, ',', '.'); ?></td>
                        <td class="text-right text-danger">Rp <?= number_format($totalKredit, 2, ',', '.'); ?></td>
                        <td class="text-right text-primary">Rp <?= number_format($saldoRunning, 2, ',', '.'); ?></td>
                        <td></td>
                        <td></td> </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function() {
        // Init DataTables tersembunyi dengan konfigurasi DOM baru
        var table = $('#dataTable').DataTable({
            // Hanya menampilkan tabel (t), informasi (i), dan pagination (p)
            "dom": "<'row'<'col-sm-12't>>" +
                   "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            "language": { 
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json",
                "emptyTable": "Tidak ada data arus kas pada periode ini." 
            },
            "ordering": false, 
            "pageLength": 25, // Default tampil 25 baris
            "info": true
        });

        // 1. Hubungkan Custom "Tampilkan" dengan DataTables
        $('#customLength').on('change', function() {
            table.page.len(this.value).draw();
        });

        // 2. Hubungkan Custom "Pencarian Cepat" dengan DataTables
        $('#customSearch').on('keyup', function() {
            table.search(this.value).draw();
        });

        // 3. Lempar nilai hasil hitungan PHP ke Kartu Atas
        $('#totalMasukCard').text("Rp <?= number_format($totalDebit, 2, ',', '.'); ?>");
        $('#totalKeluarCard').text("Rp <?= number_format($totalKredit, 2, ',', '.'); ?>");
        $('#saldoAkhirCard').text("Rp <?= number_format($saldoRunning, 2, ',', '.'); ?>");
    });
</script>
<?= $this->endSection(); ?>