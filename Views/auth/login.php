<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Masuk - Sistem Koperasi Sri Utama</title>
  
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  
  <style>
    :root {
      --primary: #4e73df;
      --primary-hover: #2e59d9;
      --primary-dark: #224abe;
      --light-accent: #eaecf4;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    html, body { height: 100%; width: 100%; }

    body {
      font-family: 'Nunito', sans-serif;
      background: linear-gradient(135deg, rgba(34, 74, 190, 0.85) 0%, rgba(78, 115, 223, 0.85) 50%, rgba(58, 86, 166, 0.85) 100%), 
                  url('/uploads/bg-depan.png');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow-x: hidden;
      position: relative;
    }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes slideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes popIn { 0% { transform: scale(0.8); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }

    .bg-elements {
      position: fixed; width: 100%; height: 100%;
      top: 0; left: 0; z-index: 0; overflow: hidden;
      pointer-events: none;
    }
    .wave {
      position: absolute; opacity: 0.15; bottom: 0;
      width: 150%; height: 100px; color: #ffffff;
    }
    .wave-1 { animation: wave 8s infinite linear; left: -25%; }
    .wave-2 { animation: wave 8s infinite linear; bottom: 10px; left: -50%; animation-delay: 2s; }
    @keyframes wave { 0% { transform: translateX(0); } 100% { transform: translateX(100%); } }

    .top-bar {
      position: fixed; top: 0; left: 0; right: 0; height: 70px;
      background: rgba(34, 74, 190, 0.9);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 40px; z-index: 100;
      animation: slideDown 0.5s ease-out;
    }
    
    .bank-logo { display: flex; align-items: center; gap: 12px; color: #fff; }
    .bank-logo .logo-text { display: flex; flex-direction: column; justify-content: center; }
    .bank-logo .title { font-size: 20px; font-weight: 900; letter-spacing: 1px; line-height: 1.1; }
    .bank-logo .subtitle { font-size: 11px; font-weight: 600; color: rgba(255, 255, 255, 0.7); letter-spacing: 0.5px; margin-top: 2px; }

    .top-links { display: flex; gap: 30px; align-items: center; }
    .top-link { color: rgba(255, 255, 255, 0.8); text-decoration: none; font-size: 14px; font-weight: 600; transition: all 0.3s ease; }
    .top-link:hover { color: #ffffff; text-shadow: 0 0 8px rgba(255,255,255,0.5); }

    .login-wrapper {
      width: 100%; max-width: 1150px; padding: 100px 20px 40px;
      z-index: 10; animation: fadeIn 0.6s ease-out 0.2s forwards; opacity: 0;
    }
    
    .login-grid {
      display: grid; grid-template-columns: 1fr 380px; gap: 60px; align-items: center;
    }

    .login-content { color: white; animation: slideUp 0.7s ease-out 0.3s forwards; opacity: 0; }
    .bank-tagline {
      font-size: 13px; color: var(--light-accent); font-weight: 700;
      letter-spacing: 2px; text-transform: uppercase; margin-bottom: 15px;
    }
    .bank-title {
      font-size: 42px; font-weight: 900; margin-bottom: 20px;
      line-height: 1.2; letter-spacing: -1px;
    }
    .bank-title span { color: var(--light-accent); text-decoration: underline; text-decoration-color: rgba(255,255,255,0.3); }
    .bank-subtitle {
      font-size: 16px; color: rgba(255, 255, 255, 0.95); line-height: 1.6;
      margin-bottom: 40px; max-width: 500px; font-weight: 400;
    }
    .benefits { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .benefit-item { display: flex; gap: 15px; padding: 15px 0; align-items: center; }
    .benefit-icon {
      width: 45px; height: 45px; background: rgba(255, 255, 255, 0.15);
      border-radius: 50%; display: flex; align-items: center; justify-content: center;
      color: #ffffff; font-size: 18px; flex-shrink: 0;
      border: 1px solid rgba(255,255,255,0.2);
    }
    .benefit-text { font-size: 14px; color: #ffffff; font-weight: 600; text-shadow: 0 1px 2px rgba(0,0,0,0.3); }

    /* Elemen Header Khusus Mobile (Disembunyikan di Desktop) */
    .mobile-header { display: none; }

    .login-card {
      background: rgba(255, 255, 255, 0.6); 
      backdrop-filter: blur(20px);
      border-radius: 16px; padding: 30px; 
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.5);
      opacity: 0; animation: slideUp 0.7s ease-out forwards 0.3s; 
    }
    
    .card-header { margin-bottom: 20px; } 
    .card-header h2 { font-size: 24px; font-weight: 800; color: #3a3b45; margin-bottom: 5px; }
    .card-header p { font-size: 13px; color: #858796; font-weight: 600; }
    .security-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(78, 115, 223, 0.1); border: 1px solid rgba(78, 115, 223, 0.2);
      padding: 6px 10px; border-radius: 6px; font-size: 11px;
      color: var(--primary); font-weight: 700; margin-top: 10px;
    }

    .alert-error {
      background: #fce4e4; border-left: 4px solid #e74a3b;
      color: #e74a3b; padding: 10px 12px; border-radius: 6px;
      margin-bottom: 15px; font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 10px;
    }

    .form-group { margin-bottom: 16px; }
    .form-label {
      display: block; font-size: 11px; font-weight: 800; color: #5a5c69;
      margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;
    }
    .input-field { position: relative; display: flex; align-items: center; }
    
    .form-input {
      width: 100%; padding: 11px 16px 11px 40px;
      border: 1px solid #d1d3e2; border-radius: 8px; font-size: 13px;
      font-family: 'Nunito', sans-serif; transition: all 0.3s ease; background: #f8f9fc;
      color: #6e707e;
    }
    .form-input:focus {
      outline: none; border-color: var(--primary); background: #fff;
      box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.15);
    }
    .input-icon {
      position: absolute; left: 14px; color: #b7b9cc; font-size: 14px;
      pointer-events: none; transition: all 0.3s ease;
    }
    .form-input:focus ~ .input-icon { color: var(--primary); }
    
    .eye-toggle {
      position: absolute; right: 12px; background: none; border: none;
      color: #b7b9cc; cursor: pointer; font-size: 14px; transition: all 0.3s ease; padding: 0 5px;
    }
    .eye-toggle:hover { color: var(--primary); }

    .captcha-container {
      display: flex;
      gap: 15px; /* Jarak antara gambar dan input */
      align-items: center;
      margin-top: 5px;
    }
    
    .captcha-image-box {
      position: relative;
      flex: 1.2;
      height: 52px; /* Dibuat sedikit lebih tinggi */
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid #d1d3e2;
      background: #fff;
      box-shadow: inset 0 2px 5px rgba(0,0,0,0.02);
    }
    
    .captcha-image-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      /* Efek multiply agar background putih bawaan PHP captcha menyatu */
      mix-blend-mode: multiply; 
    }
    
    .btn-refresh-captcha {
      position: absolute; 
      right: 6px; 
      top: 50%;
      transform: translateY(-50%);
      background: rgba(255,255,255,0.85); 
      backdrop-filter: blur(2px);
      border: 1px solid #eaecf4; 
      width: 28px; 
      height: 28px; 
      border-radius: 50%; 
      display: flex; 
      align-items: center; 
      justify-content: center;
      color: var(--primary); 
      cursor: pointer; 
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transition: all 0.3s ease; 
      font-size: 12px;
    }
    
    .btn-refresh-captcha:hover { 
      background: var(--primary); 
      color: #fff; 
      transform: translateY(-50%) rotate(180deg); 
    }
    
    .captcha-input-wrapper {
      flex: 1;
      position: relative;
    }
    
    .captcha-input-modern {
      width: 100%;
      height: 52px;
      border: 1px solid #d1d3e2; 
      background: #f8f9fc;
      text-align: center;
      font-size: 18px; 
      font-weight: 800; 
      letter-spacing: 3px; /* Jarak antar huruf diperlebar agar tegas */
      color: #3a3b45;
      text-transform: uppercase; 
      font-family: 'Nunito', sans-serif;
      border-radius: 8px;
      transition: all 0.3s ease;
    }
    
    .captcha-input-modern:focus { 
      outline: none; 
      border-color: var(--primary); 
      background: #fff;
      box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.15);
    }
    
    .captcha-input-modern::placeholder { 
      font-size: 12px; 
      letter-spacing: 1px; 
      font-weight: 700; 
      color: #b7b9cc; 
    }

    .login-btn {
      width: 100%; padding: 12px 20px; margin-top: 10px;
      background: var(--primary);
      color: white; border: none; border-radius: 8px; font-size: 14px;
      font-weight: 800; cursor: pointer; transition: all 0.3s ease;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 10px rgba(78, 115, 223, 0.3);
    }
    .login-btn:hover {
      background: var(--primary-hover);
      transform: translateY(-2px); box-shadow: 0 6px 15px rgba(78, 115, 223, 0.4);
    }

    @media (max-width: 1024px) {
      .login-grid { grid-template-columns: 1fr; gap: 40px; }
      .bank-title { font-size: 36px; }
      .login-card { max-width: 450px; margin: 0 auto; } 
    }

    /* ==========================================================
       PERUBAHAN TOTAL KHUSUS MOBILE (Di Bawah 768px)
       ========================================================== */
    @media (max-width: 768px) {
      /* Matikan gambar background dan gelombang, ganti dengan biru solid/gradient */
      body {
        background: var(--primary) !important;
      }
      
      /* Sembunyikan elemen dekoratif yang tidak perlu di HP */
      .top-bar, .bg-elements, .login-content {
        display: none !important;
      }

      /* Sesuaikan wrapper agar kartu berada tepat di tengah layar */
      .login-wrapper {
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 100vh;
      }
      .login-grid { display: block; }

      /* Tampilkan Header Mobile (Logo + Judul) */
      .mobile-header {
        display: flex !important;
        flex-direction: column;
        align-items: center;
        text-align: center;
        margin-bottom: 25px;
        animation: popIn 0.6s ease-out forwards;
      }
      .mobile-header img {
        width: 80px; height: 80px;
        background: #fff; padding: 12px;
        border-radius: 50%; box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        object-fit: contain; margin-bottom: 15px;
      }
      .mobile-header h3 {
        color: #fff; font-size: 20px; font-weight: 900; letter-spacing: 1px; margin-bottom: 5px;
      }
      .mobile-header p {
        color: rgba(255,255,255,0.7); font-size: 12px; font-weight: 600;
      }

      /* Ubah kartu transparan menjadi kartu solid putih yang bersih */
      .login-card {
        background: #ffffff !important;
        backdrop-filter: none;
        border: none;
        border-radius: 20px;
        padding: 30px 25px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        margin: 0 auto;
        width: 100%;
        max-width: 400px;
      }

      /* Sesuaikan teks di dalam kartu agar pas dengan warna putih */
      .card-header { text-align: center; margin-bottom: 25px; }
      .card-header h2 { font-size: 20px; color: #00529C; }
      .card-header p { font-size: 12px; margin-bottom: 0; }
      .security-badge { display: none; } /* Sembunyikan badge keamanan di mobile agar lebih ringkas */
    }

    /* ==========================================================
       CSS UNTUK POPUP MODAL
       ========================================================== */
    .modal-overlay {
      position: fixed; top: 0; left: 0; width: 100%; height: 100%;
      background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(5px);
      display: flex; align-items: center; justify-content: center;
      z-index: 1000; opacity: 0; visibility: hidden; transition: all 0.3s ease;
    }
    .modal-overlay.active { opacity: 1; visibility: visible; }
    
    .modal-box {
      background: #ffffff; border-radius: 16px; width: 90%; max-width: 600px;
      max-height: 85vh; overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
      transform: translateY(20px) scale(0.95); transition: all 0.3s ease;
      position: relative;
    }
    .modal-overlay.active .modal-box { transform: translateY(0) scale(1); }
    
    .modal-header {
      padding: 20px 25px; border-bottom: 1px solid #e2e8f0;
      display: flex; justify-content: space-between; align-items: center;
      position: sticky; top: 0; background: #fff; z-index: 10; border-radius: 16px 16px 0 0;
    }
    .modal-header h3 { color: #1e293b; font-size: 18px; font-weight: 800; display: flex; align-items: center; gap: 10px; }
    .btn-close {
      background: #f1f5f9; border: none; width: 32px; height: 32px; border-radius: 50%;
      color: #64748b; cursor: pointer; transition: all 0.2s;
    }
    .btn-close:hover { background: #e2e8f0; color: #ef4444; }
    
    .modal-body { padding: 25px; color: #475569; }
    .layanan-section { margin-bottom: 25px; }
    .layanan-title { font-size: 14px; font-weight: 800; color: var(--primary); text-transform: uppercase; margin-bottom: 15px; border-bottom: 2px solid #e2e8f0; padding-bottom: 5px; }
    
    .layanan-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; }
    .layanan-card {
      background: #f8fafc; border: 1px solid #e2e8f0; padding: 15px; border-radius: 10px;
      transition: all 0.2s; border-left: 4px solid var(--primary);
    }
    .layanan-card:hover { transform: translateY(-3px); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
    .layanan-card h4 { color: #334155; font-size: 15px; margin-bottom: 5px; font-weight: 700; }
    .layanan-card p { font-size: 12px; margin: 0; color: #64748b; }

    .help-alert { background: #eff6ff; border: 1px solid #bfdbfe; padding: 20px; border-radius: 12px; text-align: center; }
    .help-alert i { font-size: 40px; color: #3b82f6; margin-bottom: 15px; }
    .help-alert h4 { color: #1e3a8a; font-size: 18px; margin-bottom: 10px; font-weight: 800; }
    .help-alert p { font-size: 14px; color: #1e40af; line-height: 1.6; }
    
    /* ==========================================================
       CSS UNTUK FOOTER KARTU LOGIN
       ========================================================== */
    .login-footer {
      text-align: center;
      margin-top: 25px;
      font-size: 12px;
      color: #858796;
      font-weight: 600;
      border-top: 1px solid rgba(0, 0, 0, 0.05);
      padding-top: 15px;
    }
    .login-footer a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 800;
      transition: all 0.3s ease;
    }
    .login-footer a:hover {
      color: var(--primary-dark);
      text-decoration: underline;
    }
  </style>
</head>
<body>
  
  <div class="bg-elements">
    <svg class="wave" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M0,50 Q300,0 600,50 T1200,50 L1200,120 L0,120 Z" fill="currentColor"></path></svg>
    <svg class="wave wave-2" viewBox="0 0 1200 120" preserveAspectRatio="none"><path d="M0,50 Q300,0 600,50 T1200,50 L1200,120 L0,120 Z" fill="currentColor"></path></svg>
  </div>

  <div class="top-bar">
    <div class="bank-logo">
        <img src="/uploads/logo-koperasi.png" alt="Logo KPN Sri Utama" style="width: 45px; height: auto; object-fit: contain;">
        <div class="logo-text">
            <span class="title">KPN Sri Utama</span>
            <span class="subtitle">Jl. Mulawarman No. 5 Denpasar</span>
        </div>
    </div>
    <div class="top-links">
      <a href="https://koperasi.elinktech.id" class="top-link">Beranda</a>
      <a href="javascript:void(0)" class="top-link" onclick="bukaModal('modalLayanan')">Layanan</a>
      <a href="javascript:void(0)" class="top-link" onclick="bukaModal('modalBantuan')">Bantuan</a>
    </div>
  </div>

  <div class="login-wrapper">
    <div class="login-grid">
      
      <div class="login-content">
        <div class="bank-tagline">Sistem Manajemen Terpadu</div>
        <h1 class="bank-title">KPN SRI UTAMA</h1>
        <p class="bank-subtitle">Melayani Kepala Sekolah, Guru, Pegawai, & Pensiunan Kecamatan Denpasar Utara dengan aman, transparan, dan terpercaya.</p>
        
        <div class="benefits">
          <div class="benefit-item">
            <div class="benefit-icon"><i class="fas fa-shield-alt"></i></div>
            <div class="benefit-text">Data Tersertifikasi Aman</div>
          </div>
          <div class="benefit-item">
            <div class="benefit-icon"><i class="fas fa-chart-line"></i></div>
            <div class="benefit-text">Pemantauan Real-time</div>
          </div>
          <div class="benefit-item">
            <div class="benefit-icon"><i class="fas fa-file-invoice-dollar"></i></div>
            <div class="benefit-text">Transparansi Keuangan</div>
          </div>
          <div class="benefit-item">
            <div class="benefit-icon"><i class="fas fa-headset"></i></div>
            <div class="benefit-text">Dukungan Pengurus</div>
          </div>
        </div>
      </div>

      <div>
        <div class="mobile-header">
            <img src="/uploads/logo-koperasi.png" alt="Logo Koperasi">
            <h3>KPN SRI UTAMA</h3>
            <p>Sistem Manajemen Koperasi</p>
        </div>

        <div class="login-card">
          <div class="card-header">
            <h2>Masuk Akun</h2>
            <p>Silakan otorisasi data Anda</p>
            <div class="security-badge"><i class="fas fa-lock"></i> Terenkripsi & Aman</div>
          </div>

          <?php if(session()->getFlashdata('error')): ?>
          <div class="alert-error">
            <i class="fas fa-exclamation-triangle fa-lg"></i> 
            <span><?= session()->getFlashdata('error') ?></span>
          </div>
          <?php endif; ?>

          <form action="/login/process" method="POST">
            
            <div class="form-group">
              <label class="form-label">Username / NIK</label>
              <div class="input-field">
                <input type="text" name="nik" class="form-control form-input" placeholder="Masukkan NIK Anda..." maxlength="16" required autofocus>
                <i class="fas fa-id-card input-icon"></i>
              </div>
            </div>
            
            <div class="form-group">
              <label class="form-label">Password</label>
              <div class="input-field">
                <input type="password" name="password" id="password" class="form-control form-input" placeholder="••••••••" required>
                <i class="fas fa-lock input-icon"></i>
                <button type="button" class="eye-toggle" onclick="togglePassword()" title="Tampilkan/Sembunyikan">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            <div class="form-group mb-4"> <label class="form-label">Kode Keamanan</label>
              
              <div class="captcha-container">
                <div class="captcha-image-box">
                  <img src="/auth/captcha" id="imgCaptcha" alt="Kode Keamanan">
                  <button type="button" class="btn-refresh-captcha" onclick="document.getElementById('imgCaptcha').src = '/auth/captcha?' + Math.random();" title="Ganti Kode">
                    <i class="fas fa-sync-alt"></i>
                  </button>
                </div>
                
                <div class="captcha-input-wrapper">
                  <input type="text" name="captcha" class="captcha-input-modern" placeholder="KODE" maxlength="5" required autocomplete="off">
                </div>
              </div>
              
            </div>

            <button type="submit" class="login-btn">
              Masuk Dashboard <i class="fas fa-arrow-right ml-2" style="margin-left: 8px;"></i>
            </button>
            
          </form>
          
          <div class="login-footer">
            &copy; 2026 Hak Cipta Dilindungi<br>
            Developed by <a href="https://elinktech.id" target="_blank" rel="noopener noreferrer">CV. Elinktech Indonesia</a>
          </div>
          </div>
          
        </div>
      </div>

    </div>
  </div>

  <div class="modal-overlay" id="modalLayanan">
    <div class="modal-box">
      <div class="modal-header">
        <h3><i class="fas fa-boxes text-primary"></i> Layanan Koperasi</h3>
        <button class="btn-close" onclick="tutupModal('modalLayanan')"><i class="fas fa-times"></i></button>
      </div>
      <div class="modal-body">
        
        <div class="layanan-section">
          <div class="layanan-title">Produk Simpanan</div>
          <div class="layanan-grid">
            <?php if(!empty($simpanan)): ?>
              <?php foreach($simpanan as $s): ?>
                <div class="layanan-card" style="border-left-color: <?= $s['warna_badge'] ?? '#4e73df' ?>;">
                  <h4><?= esc($s['nama_simpanan']) ?></h4>
                  <p>Nominal: Rp <?= number_format($s['nominal_default'], 0, ',', '.') ?></p>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p style="font-size: 13px; color:#94a3b8;">Belum ada data simpanan.</p>
            <?php endif; ?>
          </div>
        </div>

        <div class="layanan-section">
          <div class="layanan-title">Produk Pinjaman</div>
          <div class="layanan-grid">
            <?php if(!empty($pinjaman)): ?>
              <?php foreach($pinjaman as $p): ?>
                <div class="layanan-card" style="border-left-color: <?= $p['warna_badge'] ?? '#e74a3b' ?>;">
                  <h4><?= esc($p['nama_pinjaman']) ?></h4>
                  <p>Bunga: <?= esc($p['bunga_persen']) ?>% (<?= esc($p['tipe_bunga']) ?>)</p>
                  <p>Max Tenor: <?= esc($p['max_tenor']) ?> Bulan</p>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p style="font-size: 13px; color:#94a3b8;">Belum ada data pinjaman.</p>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>
  </div>

  <div class="modal-overlay" id="modalBantuan">
    <div class="modal-box" style="max-width: 450px;">
      <div class="modal-header">
        <h3><i class="fas fa-headset text-primary"></i> Pusat Bantuan</h3>
        <button class="btn-close" onclick="tutupModal('modalBantuan')"><i class="fas fa-times"></i></button>
      </div>
      <div class="modal-body">
        <div class="help-alert">
          <i class="fas fa-shield-alt"></i>
          <h4>Lupa Password?</h4>
          <p>Demi keamanan dan kerahasiaan data anggota, sistem KPN Sri Utama tidak menyediakan fitur reset password otomatis.</p>
          <hr style="border: 0; border-top: 1px solid #bfdbfe; margin: 15px 0;">
          <p style="font-weight: 700; margin-bottom: 0;">Silakan ajukan permintaan reset password dengan datang langsung menemui Pengurus di kantor KPN Sri Utama.</p>
        </div>
      </div>
    </div>
  </div>

  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const eyeToggle = document.querySelector('.eye-toggle');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeToggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
        eyeToggle.style.color = '#4e73df';
      } else {
        passwordInput.type = 'password';
        eyeToggle.innerHTML = '<i class="fas fa-eye"></i>';
        eyeToggle.style.color = '#b7b9cc';
      }
    }

    function bukaModal(id) {
      document.getElementById(id).classList.add('active');
      document.body.style.overflow = 'hidden'; 
    }

    function tutupModal(id) {
      document.getElementById(id).classList.remove('active');
      document.body.style.overflow = '';
    }

    // Menutup modal jika area gelap (overlay) di luar kotak putih diklik
    window.onclick = function(event) {
      if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('active');
        document.body.style.overflow = '';
      }
    }
  </script>
</body>
</html>