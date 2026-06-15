<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journey UMKM - Tentang Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* ==================================================
           1. ANIMASI TRANSISI HALAMAN
           ================================================== */
        body { animation: fadeInPage 0.6s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; opacity: 0; background-color: #f8f9fa; }
        @keyframes fadeInPage { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .page-leave { animation: fadeOutPage 0.4s cubic-bezier(0.25, 0.8, 0.25, 1) forwards !important; }
        @keyframes fadeOutPage { 0% { opacity: 1; transform: translateY(0); } 100% { opacity: 0; transform: translateY(-20px); } }

        /* ==================================================
           2. ANIMASI HOVER NAVBAR (TANPA GARIS BAWAH)
           ================================================== */
        .navbar-brand, .profile-img-svg { transition: transform 0.3s ease; }
        .navbar-brand:hover, .dropdown-toggle:hover .profile-img-svg { transform: scale(1.05); }
        
        /* Animasi warna kuning pada teks menu saat di-hover atau aktif */
        .nav-link { transition: all 0.3s ease; }
        .nav-link:hover, .nav-link.active { color: #ffc107 !important; }
        .nav-link:hover { transform: translateY(-2px); }

        .dropdown-item { transition: all 0.2s ease; }
        .dropdown-item:hover { background-color: rgba(255, 255, 255, 0.1) !important; padding-left: 1.5rem; color: #ffc107 !important; }

        /* ==================================================
           3. ANIMASI HOVER TOMBOL & KOTAK PENCARIAN
           ================================================== */
        .btn { transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }

        .input-group { transition: all 0.3s ease; }
        .input-group:focus-within, .input-group:hover { transform: translateY(-3px) scale(1.01); box-shadow: 0 15px 30px rgba(0,0,0,0.25) !important; }

        /* ==================================================
           4. ANIMASI HOVER KARTU
           ================================================== */
        .category-card { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); text-decoration: none; }
        .category-card:hover { transform: translateY(-10px) scale(1.03); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
        .category-card .icon-box { transition: transform 0.4s ease; }
        .category-card:hover .icon-box { transform: rotate(10deg) scale(1.1); }

        .viral-card { border: none; border-radius: 15px; overflow: hidden; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .viral-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.15) !important; }
        .viral-img-container { position: relative; overflow: hidden; }
        .viral-card img { height: 220px; object-fit: cover; transition: transform 0.6s ease; }
        .viral-card:hover img { transform: scale(1.08); }
        
        .viral-badge { position: absolute; top: 15px; left: 15px; z-index: 10; background: #dc3545; color: white; padding: 6px 12px; font-weight: bold; border-radius: 30px; font-size: 0.85rem; }

        /* ==================================================
           5. LAYOUT DASAR
           ================================================== */
        .hero-section { background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?q=80&w=1920&auto=format&fit=crop') no-repeat center center; background-size: cover; color: white; padding: 100px 0; }
        .search-results-box { position: absolute; width: calc(100% - 24px); left: 12px; max-height: 300px; overflow-y: auto; z-index: 1050; background: white; border-radius: 0 0 10px 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); border: 1px solid #e0e0e0; border-top: none; }
        .search-item { display: flex; align-items: center; padding: 12px; border-bottom: 1px solid #eee; text-decoration: none; color: #333; transition: all 0.2s ease; }
        .search-item:hover { background-color: #f8f9fa; padding-left: 20px; }
        .search-item img { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; margin-right: 15px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-2 shadow-sm">
        <div class="container-fluid px-3 px-lg-4">
            <div class="d-flex align-items-center me-lg-3">
                <a class="navbar-brand fw-bold text-warning d-flex align-items-center fs-5 mb-0" href="/umkm/beranda"> 
                    <i class="bi bi-lightning-charge-fill me-2"></i> Journey UMKM
                </a>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="/umkm/admin" class="btn btn-sm btn-success rounded-pill ms-2 shadow-sm fw-bold d-flex align-items-center" style="font-size: 0.7rem; padding: 0.3em 0.7em;" title="Klik untuk kembali ke Panel Admin">
                    <i class="bi bi-shield-lock-fill me-1"></i> <span class="d-none d-md-inline">Aktifkan</span> Admin
                </a>
                <?php endif; ?>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 gap-lg-2">
                    <li class="nav-item"><a class="nav-link px-2" href="/umkm/beranda"><i class="bi bi-house-door me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link px-2" href="/umkm/task"><i class="bi bi-clipboard-check me-1"></i>Task</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle px-2" href="#" id="navbarDropdownUMKM" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-shop me-1"></i>UMKM</a>
                        <ul class="dropdown-menu dropdown-menu-dark shadow border-0" aria-labelledby="navbarDropdownUMKM">
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/kuliner">Kuliner & Jajanan</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/fashion">Fashion & Gaya</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/kerajinan">Kreatif & Kerajinan</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/jasa">Jasa & Service</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link active px-2" href="/umkm/about"><i class="bi bi-info-circle me-1"></i>About</a></li>
                </ul>
                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <div class="dropdown border-start border-secondary ps-3 ms-2">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="profile-img-svg" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/></svg>
                            <span class="ms-2 d-none d-xl-inline fw-semibold fs-6"><?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'User'; ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item py-2" href="/umkm/profile"><i class="bi bi-person me-2"></i>Lihat Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger py-2" href="/umkm/auth/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-7">
                <h2 class="fw-bold mb-3">Tentang Platform Kami</h2>
                <p class="text-muted lead">Journey UMKM dikembangkan sebagai pusat integrasi informasi dan pemetaan potensi usaha mikro lokal untuk membantu perluasan pasar digital di lingkungan sekitar kita.</p>
            </div>
        </div>

        <div class="row justify-content-center shadow-sm bg-white rounded-4 p-5" style="transition: transform 0.3s ease; box-shadow: 0 15px 35px rgba(0,0,0,0.05) !important;">
            <div class="col-md-10 text-center">
                <h5 class="fw-bold mb-4">Hubungi & Ikuti Media Sosial Kami</h5>
                <div class="row g-3 justify-content-center">
                    <div class="col-sm-4">
                        <a href="https://instagram.com/" target="_blank" class="btn social-btn btn-instagram w-100 py-3 fw-bold fs-5">
                            <i class="bi bi-instagram me-2"></i> Instagram
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="https://wa.me/" target="_blank" class="btn social-btn btn-whatsapp w-100 py-3 fw-bold fs-5">
                            <i class="bi bi-whatsapp me-2"></i> WhatsApp
                        </a>
                    </div>
                    <div class="col-sm-4">
                        <a href="https://youtube.com/" target="_blank" class="btn social-btn btn-youtube w-100 py-3 fw-bold fs-5">
                            <i class="bi bi-youtube me-2"></i> YouTube
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const links = document.querySelectorAll('a[href^="/"]');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.target === '_blank' || this.getAttribute('href') === '#' || this.classList.contains('dropdown-toggle')) return;
                    e.preventDefault();
                    const targetUrl = this.href;
                    document.body.classList.add('page-leave');
                    setTimeout(() => { window.location.href = targetUrl; }, 350);
                });
            });
        });
    </script>
</body>
</html>