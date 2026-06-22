<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php if(session()->get('role') == 'Anggota'): ?>
    <style>
        .detail-header-mobile {
            background: linear-gradient(135deg, #00529C 0%, #003B70 100%);
            padding: 45px 20px 60px 20px;
            border-radius: 0 0 30px 30px;
            color: white;
            margin: -24px -24px 0 -24px;
        }
        .detail-card {
            margin-top: -30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            border: none;
            background: #fff;
        }
        .info-row {
            display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #eaecf4; padding-bottom: 8px;
        }
        .info-label { font-size: 0.75rem; color: #858796; }
        .info-value { font-size: 0.85rem; font-weight: bold; color: #5a5c69; text-align: right; }
    </style>

    <div class="detail-header-mobile text-center">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <a href="/pinjaman" class="text-white text-decoration-none"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
            <h6 class="font-weight-bold m-0">Rincian Pinjaman</h6>
            <div style="width: 60px;"></div>
        </div>
        <?php
            $st = $pinjaman['status_pinjaman'];
            $badgeClass = 'badge-warning text-dark';
            if($st == 'Disetujui') $badgeClass = 'badge-info';
            if($st == 'Aktif') $badgeClass = 'badge-success';
            if($st == 'Ditolak') $badgeClass = 'badge-danger';
            if($st == 'Lunas') $badgeClass = 'badge-secondary';
        ?>
        <span class="badge <?= $badgeClass; ?> px-3 py-2 mb-2 shadow-sm" style="font-size:0.85rem; border-radius: 10px;">Status: <?= strtoupper($st); ?></span>
    </div>

    <div class="px-2">
        <div class="card detail-card p-4 mb-3">
            <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-file-invoice mr-2"></i>Informasi Pokok</h6>
            <div class="info-row"><span class="info-label">Program</span><span class="info-value"><span class="badge <?= $pinjaman['warna_badge']; ?>"><?= $pinjaman['nama_pinjaman']; ?></span></span></div>
            <div class="info-row"><span class="info-label">Tgl Pengajuan</span><span class="info-value"><?= date('d M Y', strtotime($pinjaman['tanggal_pengajuan'])); ?></span></div>
            <div class="info-row"><span class="info-label">Plafon</span><span class="info-value text-primary" style="font-size:1rem;">Rp <?= number_format($pinjaman['nominal_pinjaman'], 2, ',', '.'); ?></span></div>
            <div class="info-row"><span class="info-label">Tenor</span><span class="info-value"><?= $pinjaman['lama_tenor']; ?> Bulan</span></div>
            <div class="info-row" style="border:none; padding-bottom:0;"><span class="info-label">Bunga</span><span class="info-value text-danger"><?= $pinjaman['tipe_bunga']; ?> (<?= str_replace('.', ',', $pinjaman['bunga_persen']); ?>%)</span></div>
        </div>

        <div class="card shadow-sm border-0 mb-3" style="border-radius: 15px;">
            <div class="card-header bg-dark text-white py-3" style="border-radius: 15px 15px 0 0;">
                <h6 class="m-0 font-weight-bold" style="font-size: 0.85rem;"><i class="fas fa-coins mr-2"></i>Rincian Pencairan</h6>
            </div>
            <div class="card-body p-3">
                <div class="info-row"><span class="info-label">Plafon</span><span class="info-value">Rp <?= number_format($pinjaman['nominal_pinjaman'], 2, ',', '.'); ?></span></div>
                <div class="info-row"><span class="info-label">Biaya Admin</span><span class="info-value text-danger">- Rp <?= number_format($pinjaman['biaya_admin'], 2, ',', '.'); ?></span></div>
                <div class="info-row"><span class="info-label">Provisi (<?= str_replace('.', ',', $pinjaman['biaya_provisi_persen']); ?>%)</span><span class="info-value text-danger">- Rp <?= number_format($pinjaman['potongan_pencairan'] - $pinjaman['biaya_admin'], 2, ',', '.'); ?></span></div>
                <div class="d-flex justify-content-between align-items-center mt-3 pt-2" style="border-top: 2px dashed #eaecf4;">
                    <span class="font-weight-bold text-success" style="font-size: 0.85rem;">Diterima Bersih</span>
                    <span class="font-weight-bold text-success" style="font-size:1.15rem;">Rp <?= number_format($pinjaman['pencairan_bersih'], 2, ',', '.'); ?></span>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px;">
            <div class="card-body p-3 bg-light" style="border-radius: 15px;">
                <h6 class="font-weight-bold text-primary mb-3" style="font-size: 0.85rem;"><i class="fas fa-calendar-alt mr-2"></i>Proyeksi Kewajiban</h6>
                <div class="info-row"><span class="info-label">Angsuran Pokok /Bln</span><span class="info-value">Rp <?= number_format($pinjaman['angsuran_pokok'], 2, ',', '.'); ?></span></div>
                <div class="info-row" style="border:none;"><span class="info-label">Est. Bunga Bln 1</span><span class="info-value text-warning">Rp <?= number_format(($pinjaman['nominal_pinjaman'] * $pinjaman['bunga_persen']) / 100, 2, ',', '.'); ?></span></div>
                <div class="d-flex justify-content-between align-items-center mt-3 p-2 bg-white rounded shadow-sm">
                    <span class="font-weight-bold text-primary" style="font-size: 0.75rem; line-height: 1.2;">Total Harus<br>Dikembalikan</span>
                    <span class="font-weight-bold text-primary" style="font-size:1.1rem;">Rp <?= number_format($pinjaman['total_harus_dibayar'], 2, ',', '.'); ?></span>
                </div>
            </div>
        </div>
        
        <?php if($pinjaman['status_pinjaman'] == 'Pending'): ?>
        <div class="alert alert-warning shadow-sm border-0 mb-3" style="border-radius: 15px; background-color: #fffbeb; color: #856404; position: relative; overflow: hidden;">
            <div style="position: absolute; top: 0; left: 0; width: 5px; height: 100%; background-color: #f6c23e;"></div>
            <h6 class="font-weight-bold mb-2" style="font-size: 0.9rem;">
                <i class="fas fa-exclamation-circle mr-1"></i> Tindakan Diperlukan!
            </h6>
            <p class="mb-2" style="font-size: 0.8rem; line-height: 1.5;">Pengajuan Anda berstatus <strong>Pending</strong>. Agar dapat segera diproses, silakan lengkapi dan bawa berkas fisik berikut ke kantor KPN Sri Utama:</p>
            
            <ul class="mb-3 pl-3" style="font-size: 0.8rem; line-height: 1.5;">
                <li>Fotocopy KTP (Pemohon & Pasangan)</li>
                <li>Fotocopy Kartu Keluarga (KK)</li>
                <li>Slip Gaji bulan terakhir</li>
                <li>Surat Rekomendasi Kepala Sekolah/Atasan</li>
                <li>Formulir Pengajuan (Dicetak & Ditandatangani)</li>
            </ul>
            
            <a href="/uploads/berkas/Template_Formulir_Pinjaman.pdf" target="_blank" class="btn btn-warning btn-sm btn-block font-weight-bold shadow-sm" style="border-radius: 10px; color: #5a3c00;">
                <i class="fas fa-download mr-1"></i> Unduh Template Formulir
            </a>
        </div>
        <?php endif; ?>
        
        <?php if(in_array($pinjaman['status_pinjaman'], ['Aktif', 'Lunas'])): ?>
            <a href="/pinjaman/cetak-akad/<?= $pinjaman['id_pinjaman']; ?>" target="_blank" class="btn btn-primary btn-block shadow-sm font-weight-bold mb-4" style="border-radius: 12px; padding: 12px;">
                <i class="fas fa-print mr-2"></i> Cetak Akad Kredit
            </a>
        <?php endif; ?>
    </div>

<?php else: ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Detail Pengajuan Pinjaman</h1>
    <a href="/pinjaman" class="btn btn-secondary btn-sm shadow-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar</a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4 border-bottom-info">
            <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-info"><i class="fas fa-file-invoice mr-2"></i>Informasi Pengajuan</h6>
                
                <?php 
                    $st = $pinjaman['status_pinjaman'];
                    $badgeClass = 'badge-warning text-dark';
                    if($st == 'Disetujui') $badgeClass = 'badge-info';
                    if($st == 'Aktif') $badgeClass = 'badge-success';
                    if($st == 'Ditolak') $badgeClass = 'badge-danger';
                    if($st == 'Lunas') $badgeClass = 'badge-secondary';
                ?>
                <span class="badge <?= $badgeClass; ?> px-3 py-2 shadow-sm" style="font-size:0.9rem;">
                    Status: <?= strtoupper($st); ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 border-right">
                        <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">Data Pemohon</div>
                        <h5 class="font-weight-bold text-gray-800 mb-1"><?= $pinjaman['nama_anggota']; ?></h5>
                        <p class="text-gray-600 mb-0"><i class="fas fa-id-card mr-1"></i> NIK: <?= $pinjaman['nik']; ?></p>
                        <p class="text-gray-600 mb-0"><i class="fas fa-building mr-1"></i> <?= $pinjaman['nama_sekolah']; ?></p>
                        <p class="text-gray-600 mb-3"><i class="fas fa-briefcase mr-1"></i> <?= $pinjaman['jabatan']; ?></p>
                        
                        <div class="text-xs font-weight-bold text-uppercase text-muted mb-1 mt-3">Tujuan Pinjaman</div>
                        <p class="text-gray-800 font-italic"><?= $pinjaman['keterangan'] ? $pinjaman['keterangan'] : '- Tidak ada keterangan -'; ?></p>
                    </div>

                    <div class="col-md-6 pl-4">
                        <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">Program Pinjaman</div>
                        <h5 class="font-weight-bold text-primary mb-3">
                            <span class="badge <?= $pinjaman['warna_badge']; ?> mr-1"><?= $pinjaman['nama_pinjaman']; ?></span>
                        </h5>

                        <div class="d-flex justify-content-between mb-2 border-bottom pb-1">
                            <span class="text-gray-600">Tanggal Pengajuan</span>
                            <span class="font-weight-bold"><?= date('d M Y', strtotime($pinjaman['tanggal_pengajuan'])); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 border-bottom pb-1">
                            <span class="text-gray-600">Plafon Pinjaman</span>
                            <span class="font-weight-bold text-primary" style="font-size:1.1rem;">Rp <?= number_format($pinjaman['nominal_pinjaman'], 2, ',', '.'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 border-bottom pb-1">
                            <span class="text-gray-600">Lama Tenor</span>
                            <span class="font-weight-bold"><?= $pinjaman['lama_tenor']; ?> Bulan</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 pb-1">
                            <span class="text-gray-600">Sistem Bunga</span>
                            <span class="font-weight-bold text-danger"><?= $pinjaman['tipe_bunga']; ?> (<?= str_replace('.', ',', $pinjaman['bunga_persen']); ?>%)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if($pinjaman['status_pinjaman'] == 'Pending'): ?>
        <div class="card shadow mb-4 border-left-warning">
            <div class="card-body bg-light">
                <h6 class="font-weight-bold text-warning mb-3"><i class="fas fa-gavel mr-2"></i>Tindakan Persetujuan Pengurus</h6>
                <form action="/pinjaman/proses-status/<?= $pinjaman['id_pinjaman']; ?>" method="post" id="formPersetujuan">
                    <p class="small text-muted">Pastikan Anggota <strong>telah menyerahkan kelengkapan berkas fisik</strong> sebelum menyetujui pinjaman ini.</p>
                    <div class="d-flex mt-3">
                        <button type="button" class="btn btn-success shadow-sm font-weight-bold px-4 mr-2" onclick="konfirmasiStatus('Disetujui', 'Menyetujui pinjaman ini?')">
                            <i class="fas fa-check mr-1"></i> Setujui Pengajuan
                        </button>
                        <button type="button" class="btn btn-danger shadow-sm font-weight-bold px-4" onclick="konfirmasiStatus('Ditolak', 'Menolak pengajuan pinjaman ini?')">
                            <i class="fas fa-times mr-1"></i> Tolak
                        </button>
                    </div>
                    <input type="hidden" name="status_pinjaman" id="input_status">
                </form>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if($pinjaman['status_pinjaman'] == 'Disetujui'): ?>
        <div class="card shadow mb-4 border-left-success">
            <div class="card-body bg-light">
                <h6 class="font-weight-bold text-success mb-3"><i class="fas fa-hand-holding-usd mr-2"></i>Tindakan Pencairan Dana (Kasir)</h6>
                <form action="/pinjaman/pencairan/<?= $pinjaman['id_pinjaman']; ?>" method="post" id="formPencairan">
                    <p class="small text-gray-700">Pengajuan ini telah disetujui. Pastikan dana bersih sebesar <strong>Rp <?= number_format($pinjaman['pencairan_bersih'], 2, ',', '.'); ?></strong> sudah disiapkan (Tunai/Transfer) untuk diserahkan kepada anggota.</p>
                    <div class="d-flex mt-3">
                        <button type="button" class="btn btn-success shadow-sm font-weight-bold px-4 mr-2" onclick="konfirmasiPencairan()">
                            <i class="fas fa-money-check-alt mr-1"></i> Cairkan Dana Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <?php if(in_array($pinjaman['status_pinjaman'], ['Aktif', 'Lunas'])): ?>
        <div class="card shadow mb-4 border-left-primary">
            <div class="card-body bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="font-weight-bold text-primary mb-1"><i class="fas fa-print mr-2"></i>Dokumen Pinjaman</h6>
                    <p class="small text-muted mb-0">Pinjaman ini telah aktif. Cetak akad kredit sebagai bukti hukum.</p>
                </div>
                <a href="/pinjaman/cetak-akad/<?= $pinjaman['id_pinjaman']; ?>" target="_blank" class="btn btn-primary shadow-sm font-weight-bold px-4">
                    <i class="fas fa-print mr-1"></i> Cetak Akad Kredit
                </a>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-dark text-white">
                <h6 class="m-0 font-weight-bold"><i class="fas fa-coins mr-2"></i>Rincian Pencairan</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-gray-600">Plafon Pinjaman</span>
                    <span class="font-weight-bold">Rp <?= number_format($pinjaman['nominal_pinjaman'], 2, ',', '.'); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-gray-600">Biaya Admin</span>
                    <span class="text-danger">- Rp <?= number_format($pinjaman['biaya_admin'], 2, ',', '.'); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-gray-600">Provisi (<?= str_replace('.', ',', $pinjaman['biaya_provisi_persen']); ?>%)</span>
                    <span class="text-danger">- Rp <?= number_format($pinjaman['potongan_pencairan'] - $pinjaman['biaya_admin'], 2, ',', '.'); ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="font-weight-bold text-success">Diterima Bersih</span>
                    <span class="font-weight-bold text-success" style="font-size:1.15rem;">Rp <?= number_format($pinjaman['pencairan_bersih'], 2, ',', '.'); ?></span>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-calendar-alt mr-2"></i>Proyeksi Kewajiban</h6>
            </div>
            <div class="card-body bg-light">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-gray-600">Angsuran Pokok /Bulan</span>
                    <span class="font-weight-bold">Rp <?= number_format($pinjaman['angsuran_pokok'], 2, ',', '.'); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2 border-bottom pb-2">
                    <span class="text-gray-600">Est. Bunga Bln Pertama</span>
                    <span class="font-weight-bold text-warning">Rp <?= number_format(($pinjaman['nominal_pinjaman'] * $pinjaman['bunga_persen']) / 100, 2, ',', '.'); ?></span>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <span class="font-weight-bold text-primary text-sm">Proyeksi Total yg <br>Harus Dikembalikan</span>
                    <span class="font-weight-bold text-primary text-right" style="font-size:1.15rem;">Rp <?= number_format($pinjaman['total_harus_dibayar'], 2, ',', '.'); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function konfirmasiStatus(status, pesan) {
        let warnaTombol = status === 'Disetujui' ? '#1cc88a' : '#e74a3b';
        let ikon = status === 'Disetujui' ? 'question' : 'warning';

        Swal.fire({
            title: 'Konfirmasi Keputusan',
            text: "Anda yakin ingin " + pesan,
            icon: ikon,
            showCancelButton: true,
            confirmButtonColor: warnaTombol,
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, ' + status + '!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('input_status').value = status;
                document.getElementById('formPersetujuan').submit();
            }
        });
    }
    
    function konfirmasiPencairan() {
        Swal.fire({
            title: 'Cairkan Dana Pinjaman?',
            text: "Pastikan uang telah diserahkan ke anggota. Setelah dicairkan, status pinjaman akan menjadi AKTIF.",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#1cc88a',
            cancelButtonColor: '#858796',
            confirmButtonText: '<i class="fas fa-check"></i> Ya, Cairkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formPencairan').submit();
            }
        });
    }

    // Peringatan Sukses / Error
    <?php if(session()->getFlashdata('pesan')): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= session()->getFlashdata('pesan'); ?>', showConfirmButton: false, timer: 2500 });
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        Swal.fire({ icon: 'error', title: 'Perhatian!', text: '<?= session()->getFlashdata('error'); ?>', showConfirmButton: false, timer: 2500 });
    <?php endif; ?>
</script>
<?= $this->endSection(); ?>