<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journey UMKM - Daftar Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* ANIMASI TRANSISI HALAMAN */
        body { animation: fadeInPage 0.6s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; opacity: 0; background-color: #f8f9fa; }
        @keyframes fadeInPage { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .page-leave { animation: fadeOutPage 0.4s cubic-bezier(0.25, 0.8, 0.25, 1) forwards !important; }
        @keyframes fadeOutPage { 0% { opacity: 1; transform: translateY(0); } 100% { opacity: 0; transform: translateY(-20px); } }

        /* ANIMASI HOVER NAVBAR */
        .navbar-brand, .profile-img-svg { transition: transform 0.3s ease; }
        .navbar-brand:hover, .dropdown-toggle:hover .profile-img-svg { transform: scale(1.05); }

        /* pastikan semua item navbar rata tengah */
        .navbar-nav { align-items: center; }

        /* samakan tampil/ukuran antara .nav-link dan .dropdown-toggle */
        .navbar-nav .nav-link,
        .navbar-nav > .nav-item > .dropdown-toggle {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .375rem .5rem;
            height: 38px;
            line-height: 1;
            transition: color 0.2s ease, transform 0.25s ease;
        }

        /* hover naik hanya ketika kursor langsung di atas anchor */
        .nav-link:hover, .nav-link.active { color: #ffc107 !important; transform: translateY(-2px); }
        .navbar-nav > .nav-item > .dropdown-toggle:hover { color: #ffc107 !important; transform: translateY(-2px); }

        /* untuk dropdown toggle yang bukan .nav-link: beri tampilan konsisten */
        .navbar .dropdown-toggle { color: #fff; text-decoration: none; background: transparent; border: 0; }

        .dropdown-item { transition: all 0.2s ease; }
        .dropdown-item:hover { background-color: rgba(255, 255, 255, 0.1) !important; padding-left: 1.5rem; color: #ffc107 !important; }

        .btn { transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }

        /* hindari meng-cancel transform global saat dropdown terbuka; tetap ubah warna */
        .dropdown:hover > a { color: #ffc107 !important; }

        .profile-img-svg { width: 35px; height: 35px; fill: #fff; background-color: #6c757d; border-radius: 50%; padding: 5px; }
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
                    <li class="nav-item"><a class="nav-link active px-2" href="/umkm/task"><i class="bi bi-clipboard-check me-1"></i>Task</a></li>
                    <li class="nav-item dropdown">
                        <a class="px-2 dropdown-toggle text-white text-decoration-none" href="#" id="navbarDropdownUMKM" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-shop me-1"></i>UMKM</a>
                        <ul class="dropdown-menu dropdown-menu-dark shadow border-0" aria-labelledby="navbarDropdownUMKM">
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/kuliner">Kuliner & Jajanan</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/fashion">Fashion & Gaya</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/kerajinan">Kreatif & Kerajinan</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/jasa">Jasa & Service</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link px-2" href="/umkm/about"><i class="bi bi-info-circle me-1"></i>About</a></li>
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
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold"><i class="bi bi-clipboard-check text-warning me-2"></i>Misi & Tugas Eksplorasi</h2>
                <p class="text-muted">Selesaikan misi kunjungan lapak dan berikan kontribusi penilaian objektif Anda.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 task-card p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-primary px-3 py-2 rounded-pill">Misi Utama</span>
                        <span class="text-warning fw-bold"><i class="bi bi-star-fill me-1"></i> Rp 15.000</span>
                    </div>
                    <h4 class="fw-bold mb-2">Upload Nota Pembelian UMKM</h4>
                    <p class="text-muted flex-grow-1">Buktikan kunjungan Anda dengan mengunggah foto nota pembayaran asli dari UMKM terdaftar. Dana akan dikirim ke e-wallet setelah divalidasi Admin.</p>
                    <form action="/umkm/task/upload" method="POST" enctype="multipart/form-data" class="mt-3">
                        <div class="mb-3">
                            <input class="form-control" type="file" name="nota" accept="image/*" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark"><i class="bi bi-upload me-2"></i>Kirim Nota</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 task-card p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-success px-3 py-2 rounded-pill">Misi Kontribusi</span>
                        <span class="text-warning fw-bold"><i class="bi bi-star-fill me-1"></i> +30 Poin</span>
                    </div>
                    <h4 class="fw-bold mb-2">Memberikan Ulasan & Rating Objektif</h4>
                    <p class="text-muted flex-grow-1">Bantu perkembangan bisnis mikro lokal dengan memberikan rating bintang lima beserta masukan ulasan ulasan membangun yang relevan.</p>
                    <div class="d-grid mt-3">
                        <button class="btn btn-warning fw-bold"><i class="bi bi-star-half me-2"></i>Tulis Ulasan & Penilaian</button>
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