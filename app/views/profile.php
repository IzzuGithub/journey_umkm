<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - Portal UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Navigasi */
        .navbar { border-bottom: 1px solid rgba(255,255,255,0.05); }

        /* Card Utama */
        .profile-card { 
            border: none; 
            border-radius: 24px; 
            background: #ffffff; 
            box-shadow: 0 12px 35px rgba(0,0,0,0.04); 
            overflow: hidden;
            padding-bottom: 20px;
        }

        /* Area Avatar & Header */
        .avatar-section { text-align: center; padding: 40px 20px 20px; }
        .avatar-circle {
            width: 100px; height: 100px;
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
            box-shadow: 0 10px 25px rgba(255, 193, 7, 0.4); margin-bottom: 15px;
        }
        .avatar-circle svg { fill: #fff; width: 50px; height: 50px; }
        .user-name { font-weight: 700; color: #2b2b2b; font-size: 1.4rem; margin-bottom: 2px; }
        .user-role { color: #8a9097; font-size: 0.9rem; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; }

        /* Widget Saldo Minimalis ala E-Wallet */
        .balance-widget {
            background: rgba(32, 201, 151, 0.08); 
            border: 1px solid rgba(32, 201, 151, 0.2);
            border-radius: 20px; padding: 20px 25px; margin: 10px 30px 30px;
        }
        .balance-label { 
            color: #198754; font-size: 0.85rem; font-weight: 700; 
            text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 5px;
            text-align: center;
        }
        .balance-amount { 
            color: #146c43; font-size: 2.2rem; font-weight: 800; 
            margin: 0 0 15px 0; line-height: 1; text-align: center;
        }
        
        /* Area Rincian Pemotongan Fee */
        .fee-details {
            background: #fff; border-radius: 12px; padding: 12px 15px;
            border: 1px dashed rgba(32, 201, 151, 0.4);
        }

        /* Detail Info List */
        .info-list { padding: 0 30px; }
        .info-item { display: flex; align-items: center; padding: 15px 0; border-bottom: 1px dashed #eef0f2; }
        .info-item:last-child { border-bottom: none; }
        .info-icon {
            width: 45px; height: 45px; background: #f8f9fa; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #ffc107; font-size: 1.3rem; margin-right: 18px;
        }
        .info-text { flex-grow: 1; }
        .info-label { font-size: 0.8rem; color: #a0a5aa; font-weight: 600; margin-bottom: 2px; text-transform: uppercase; }
        .info-value { font-size: 1.05rem; font-weight: 600; color: #333; margin: 0; }

        /* Tombol Aksi */
        .btn-action { border-radius: 14px; padding: 12px; font-weight: 600; transition: all 0.2s ease; }
        .btn-action:hover { transform: translateY(-2px); }
    </style>
</head>
<body>

    <?php 
        $link_kembali = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? '/umkm/admin' : '/umkm/beranda';
    ?>
    <nav class="navbar navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand text-light fw-bold" href="<?php echo $link_kembali; ?>" style="font-size: 0.95rem;">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="profile-card">
                    
                    <div class="avatar-section">
                        <div class="avatar-circle">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                            </svg>
                        </div>
                        <h4 class="user-name"><?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Pengguna'; ?></h4>
                        <div class="user-role"><?php echo isset($_SESSION['role']) && $_SESSION['role'] === 'admin' ? 'Administrator' : 'Mahasiswa Explorer'; ?></div>
                    </div>

                    <div class="balance-widget">
                        <div class="balance-label"><i class="bi bi-wallet2 me-2"></i>Saldo Aktif (Net)</div>
                        <h3 class="balance-amount">Rp <?php echo number_format($saldo_user, 0, ',', '.'); ?></h3>
                        
                        <div class="fee-details">
                            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.8rem;">
                                <span class="text-secondary fw-semibold">Riwayat Top Up</span>
                                <span class="fw-bold text-dark"><?php echo $total_transaksi; ?> Transaksi</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center" style="font-size: 0.8rem;">
                                <span class="text-secondary fw-semibold">Biaya Admin (Xendit)</span>
                                <span class="fw-bold text-danger">- Rp 4.440 / Trx</span>
                            </div>
                        </div>
                    </div>

                    <div class="info-list">
                        <div class="info-item">
                            <div class="info-icon"><i class="bi bi-credit-card-2-front-fill"></i></div>
                            <div class="info-text">
                                <div class="info-label">Nomor Induk Mahasiswa</div>
                                <p class="info-value"><?php echo isset($_SESSION['nim']) && $_SESSION['nim'] !== '' ? htmlspecialchars($_SESSION['nim']) : 'Belum diatur'; ?></p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon"><i class="bi bi-building-fill"></i></div>
                            <div class="info-text">
                                <div class="info-label">Program Studi</div>
                                <p class="info-value"><?php echo isset($_SESSION['prodi']) && $_SESSION['prodi'] !== '' ? htmlspecialchars($_SESSION['prodi']) : 'Belum diatur'; ?></p>
                            </div>
                        </div>

                        <div class="d-grid mt-4 pt-2">
                            <a href="/umkm/auth/logout" class="btn btn-light text-danger btn-action border shadow-sm">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar dari Akun
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</body>
</html>