<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Detail Anggota: <?= $anggota['nama_anggota']; ?></h1>
    <a href="/anggota" class="btn btn-secondary btn-sm shadow-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar</a>
</div>

<div class="row">
    
    <div class="col-xl-4 col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3 bg-white d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user mr-2"></i>Biodata Diri</h6>
                <?php if(session()->get('role') == 'Administrator'): ?>
                <a href="/anggota/edit/<?= $anggota['id_anggota']; ?>" class="btn btn-warning btn-sm shadow-sm" title="Edit Biodata">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body text-center pt-4">
                
                <?php 
                    // Logika Cerdas Foto Profil
                    $foto = $anggota['foto'];
                    if (empty($foto) || $foto == 'default.svg') {
                        // Jika belum upload foto, bedakan avatar pria dan wanita
                        if ($anggota['jenis_kelamin'] == 'P') {
                            $pathFoto = 'https://startbootstrap.github.io/startbootstrap-sb-admin-2/img/undraw_profile_1.svg';
                        } else {
                            $pathFoto = 'https://startbootstrap.github.io/startbootstrap-sb-admin-2/img/undraw_profile.svg';
                        }
                    } else {
                        // Jika sudah upload, ambil dari folder /uploads/profil/
                        $pathFoto = '/uploads/profil/' . $foto;
                    }
                ?>
                <img class="img-profile rounded-circle mb-3 shadow-sm" src="<?= $pathFoto; ?>" style="width: 140px; height: 140px; object-fit: cover; border: 4px solid #eaecf4;">
                
                <h5 class="font-weight-bold text-gray-900 mb-1"><?= $anggota['nama_anggota']; ?></h5>
                <p class="text-muted mb-2"><?= $anggota['nip'] ?: 'Belum ada NIP'; ?></p>
                
                <div class="mb-4">
                    <?php if($anggota['status_aktif'] == 'Aktif'): ?>
                        <span class="badge badge-success px-3 py-2 shadow-sm"><i class="fas fa-check-circle mr-1"></i> Aktif</span>
                    <?php else: ?>
                        <span class="badge badge-danger px-3 py-2 shadow-sm"><i class="fas fa-times-circle mr-1"></i> Non-Aktif</span>
                    <?php endif; ?>
                    
                    <span class="badge badge-primary px-3 py-2 shadow-sm ml-1"><i class="fas fa-id-badge mr-1"></i> <?= $anggota['role']; ?></span>
                </div>
                
                <hr>
                
                <div class="text-left" style="font-size: 0.95rem;">
                    
                    <div class="row mb-2">
                        <div class="col-5 text-muted font-weight-bold">NIK</div>
                        <div class="col-7 font-weight-bold text-gray-800 d-flex">
                            <span class="mr-2">:</span>
                            <span style="flex: 1;"><?= $anggota['nik'] ?: '-'; ?></span>
                        </div>
                    </div>
                    
                    <div class="row mb-2">
                        <div class="col-5 text-muted font-weight-bold">J. Kelamin</div>
                        <div class="col-7 font-weight-bold text-gray-800 d-flex">
                            <span class="mr-2">:</span>
                            <span style="flex: 1;"><?= ($anggota['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan'; ?></span>
                        </div>
                    </div>
                    
                    <div class="row mb-2">
                        <div class="col-5 text-muted font-weight-bold">Unit Kerja</div>
                        <div class="col-7 font-weight-bold text-gray-800 d-flex">
                            <span class="mr-2">:</span>
                            <span style="flex: 1;"><?= $anggota['nama_sekolah'] ?: '-'; ?></span>
                        </div>
                    </div>
                    
                    <div class="row mb-2">
                        <div class="col-5 text-muted font-weight-bold">Jabatan</div>
                        <div class="col-7 font-weight-bold text-gray-800 d-flex">
                            <span class="mr-2">:</span>
                            <span style="flex: 1;"><?= $anggota['jabatan']; ?></span>
                        </div>
                    </div>
                    
                    <div class="row mb-2 align-items-center">
                        <div class="col-5 text-muted font-weight-bold">No. HP/WA</div>
                        <div class="col-7 font-weight-bold text-gray-800 d-flex">
                            <span class="mr-2">:</span>
                            <span style="flex: 1; display: flex; align-items: center;">
                                <?= $anggota['no_hp'] ?: '-'; ?>
                                
                                <?php if(!empty($anggota['no_hp'])): ?>
                                    <?php $waNumber = preg_replace('/^0/', '62', $anggota['no_hp']); ?>
                                    <a href="https://wa.me/<?= $waNumber; ?>" target="_blank" class="text-success ml-2" title="Chat WhatsApp">
                                        <i class="fab fa-whatsapp fa-lg"></i>
                                    </a>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="row mb-2">
                        <div class="col-5 text-muted font-weight-bold">Bergabung</div>
                        <div class="col-7 font-weight-bold text-gray-800 d-flex">
                            <span class="mr-2">:</span>
                            <span style="flex: 1;"><?= date('d M Y', strtotime($anggota['tanggal_bergabung'])); ?></span>
                        </div>
                    </div>
                    
                    <div class="row mb-2">
                        <div class="col-5 text-muted font-weight-bold">Alamat</div>
                        <div class="col-7 font-weight-bold text-gray-800 d-flex">
                            <span class="mr-2">:</span>
                            <span style="flex: 1;"><?= $anggota['alamat'] ?: '-'; ?></span>
                        </div>
                    </div>
                    
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-12">
                            <button type="button" class="btn btn-outline-danger btn-sm btn-block shadow-sm font-weight-bold py-2" onclick="konfirmasiReset(<?= $anggota['id_anggota']; ?>)">
                                <i class="fas fa-key mr-2"></i> Reset Password Akun
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-8 col-lg-7">
        
        <div class="card shadow mb-4 border-bottom-success">
            <div class="card-header py-3 bg-white d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-wallet mr-2"></i>Buku Simpanan Anggota</h6>
                <span class="badge badge-success px-3 py-2" style="font-size: 0.9rem;">
                    Total Saldo: Rp <?= number_format($total_semua_simpanan, 0, ',', '.'); ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach($rekap_simpanan as $rs): ?>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 text-center bg-light">
                                <span class="badge <?= $rs['warna_badge']; ?> mb-2 px-2 py-1"><?= $rs['nama_simpanan']; ?></span>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    Rp <?= number_format($rs['total'], 0, ',', '.'); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-right mt-2">
                    <a href="/simpanan?sekolah=&jenis=" class="btn btn-sm btn-outline-success"><i class="fas fa-list mr-1"></i> Lihat Rincian Histori</a>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4 border-bottom-danger">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-danger"><i class="fas fa-hand-holding-usd mr-2"></i>Pinjaman Berjalan (Aktif)</h6>
            </div>
            <div class="card-body">
                
                <?php if(empty($pinjaman_aktif)): ?>
                    <div class="text-center py-4">
                        <div class="text-gray-400 mb-2"><i class="fas fa-check-circle fa-3x"></i></div>
                        <h6 class="text-muted font-weight-bold">Tidak ada pinjaman atau tunggakan aktif saat ini.</h6>
                    </div>
                <?php else: ?>
                    
                    <?php foreach($pinjaman_aktif as $pa): ?>
                        <div class="border rounded p-3 mb-3 border-left-danger shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="font-weight-bold text-gray-900">
                                    <span class="badge <?= $pa['warna_badge']; ?> mr-2"><?= $pa['nama_pinjaman']; ?></span>
                                    Plafon: Rp <?= number_format($pa['nominal_pinjaman'], 0, ',', '.'); ?>
                                </div>
                                <a href="/angsuran/bayar/<?= $pa['id_pinjaman']; ?>" class="btn btn-sm btn-danger shadow-sm">
                                    <i class="fas fa-money-bill-wave mr-1"></i> Bayar Cicilan
                                </a>
                            </div>
                            
                            <div class="row text-sm mb-2">
                                <div class="col-6">
                                    <span class="text-muted">Sisa Pokok Pinjaman:</span><br>
                                    <strong class="text-gray-900">Rp <?= number_format($pa['sisa_pokok'], 2, ',', '.'); ?></strong>
                                    <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                        Bunga Berjalan: Rp <?= number_format($pa['bunga_berjalan'], 2, ',', '.'); ?>
                                    </div>
                                </div>
                                <div class="col-6 text-right">
                                    <span class="text-muted">Total Kewajiban:</span><br>
                                    <strong class="text-danger" style="font-size: 1.1rem;">Rp <?= number_format($pa['sisa_hutang'], 2, ',', '.'); ?></strong>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-end text-xs mb-1 mt-3 border-top pt-2">
                                <span class="font-weight-bold text-success">Pokok Terbayar: Rp <?= number_format($pa['terbayar'], 2, ',', '.'); ?></span>
                                <span class="font-weight-bold text-gray-800"><?= $pa['persentase']; ?>% Lunas</span>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?= $pa['persentase']; ?>%" aria-valuenow="<?= $pa['persentase']; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<?= $this->section('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function konfirmasiReset(idAnggota) {
        Swal.fire({
            title: 'Reset Password Akun?',
            text: "Password anggota ini akan direset kembali menggunakan NIK (Default).",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: '<i class="fas fa-check mr-1"></i> Ya, Reset!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Arahkan ke rute reset password yang sama dengan di halaman anggota
                window.location.href = '/anggota/reset-password/' + idAnggota;
            }
        });
    }

    // Tampilkan notifikasi pop-up jika reset berhasil dilakukan
    <?php if(session()->getFlashdata('pesan')): ?>
        Swal.fire({ 
            icon: 'success', 
            title: 'Berhasil!', 
            text: '<?= session()->getFlashdata('pesan'); ?>', 
            showConfirmButton: false, 
            timer: 2500 
        });
    <?php endif; ?>
</script>
<?= $this->endSection(); ?>

<?= $this->endSection(); ?>