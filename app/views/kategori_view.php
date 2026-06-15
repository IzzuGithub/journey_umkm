<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori: <?php echo ucfirst($kategori_dipilih); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* ANIMASI TRANSISI HALAMAN */
        body {
            animation: fadeInPage 0.6s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
            opacity: 0;
            background-color: #f8f9fa;
        }

        @keyframes fadeInPage {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-leave {
            animation: fadeOutPage 0.4s cubic-bezier(0.25, 0.8, 0.25, 1) forwards !important;
        }

        @keyframes fadeOutPage {
            0% {
                opacity: 1;
                transform: translateY(0);
            }

            100% {
                opacity: 0;
                transform: translateY(-20px);
            }
        }

        /* ANIMASI HOVER NAVBAR */
        .navbar-brand,
        .profile-img-svg {
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover,
        .dropdown-toggle:hover .profile-img-svg {
            transform: scale(1.05);
        }

        .nav-link {
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: #ffc107;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 70%;
        }

        .nav-link:hover {
            color: #ffc107 !important;
            transform: translateY(-2px);
        }

        .dropdown-item {
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
            padding-left: 1.5rem;
            color: #ffc107 !important;
        }

        .profile-img-svg {
            width: 35px;
            height: 35px;
            fill: #fff;
            background-color: #6c757d;
            border-radius: 50%;
            padding: 5px;
        }

        .btn {
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        /* CSS KHUSUS KATEGORI */
        .card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15) !important;
        }

        .card img {
            transition: transform 0.6s ease;
        }

        .card:hover img {
            transform: scale(1.05);
        }

        .card-img-wrapper {
            overflow: hidden;
        }
    </style>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-2 shadow-sm">
        <div class="container-fluid px-3 px-lg-4">
            <div class="d-flex align-items-center me-lg-3">
                <a class="navbar-brand fw-bold text-warning d-flex align-items-center fs-5 mb-0" href="/umkm/beranda">
                    <i class="bi bi-lightning-charge-fill me-2"></i> Journey UMKM
                </a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="/umkm/admin"
                        class="btn btn-sm btn-success rounded-pill ms-2 shadow-sm fw-bold d-flex align-items-center"
                        style="font-size: 0.7rem; padding: 0.3em 0.7em;" title="Klik untuk kembali ke Panel Admin">
                        <i class="bi bi-shield-lock-fill me-1"></i> <span class="d-none d-md-inline">Aktifkan</span> Admin
                    </a>
                <?php endif; ?>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 gap-lg-2">
                    <li class="nav-item"><a class="nav-link px-2" href="/umkm/beranda"><i
                                class="bi bi-house-door me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link px-2" href="/umkm/task"><i
                                class="bi bi-clipboard-check me-1"></i>Task</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link active dropdown-toggle px-2" href="#" id="navbarDropdownUMKM" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-shop me-1"></i>UMKM</a>
                        <ul class="dropdown-menu dropdown-menu-dark shadow border-0"
                            aria-labelledby="navbarDropdownUMKM">
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/kuliner">Kuliner & Jajanan</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/fashion">Fashion & Gaya</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/kerajinan">Kreatif & Kerajinan</a>
                            </li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/jasa">Jasa & Service</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link px-2" href="/umkm/about"><i
                                class="bi bi-info-circle me-1"></i>About</a></li>
                </ul>
                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <div class="dropdown border-start border-secondary ps-3 ms-2">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
                            id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="profile-img-svg" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                <path fill-rule="evenodd"
                                    d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z" />
                            </svg>
                            <span
                                class="ms-2 d-none d-xl-inline fw-semibold fs-6"><?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'User'; ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3"
                            aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item py-2" href="/umkm/profile"><i
                                        class="bi bi-person me-2"></i>Lihat Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger py-2" href="/umkm/auth/logout"><i
                                        class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-white py-5 shadow-sm mb-4">
        <div class="container">
            <h1 class="fw-bold text-capitalize">Kategori: <?php echo $kategori_dipilih; ?></h1>
            <p class="text-muted m-0">Menampilkan produk mitra di bidang <?php echo $kategori_dipilih; ?>.</p>
        </div>
    </header>

    <main class="container mb-5">
        <div class="row g-4">
            <?php if (empty($produk_terfilter)): ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-basket3 display-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">Belum ada UMKM terdaftar di kategori ini.</h4>
                </div>
            <?php else: ?>
                <?php foreach ($produk_terfilter as $produk): ?>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-img-wrapper">
                                <img src="<?php echo $produk['gambar']; ?>" class="card-img-top"
                                    style="height: 180px; object-fit: cover;">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span
                                    class="badge bg-secondary mb-2 align-self-start text-capitalize"><?php echo $produk['kategori']; ?></span>
                                <h6 class="card-title fw-bold text-dark mb-1"><?php echo $produk['nama']; ?></h6>
                                <div id="map<?php echo $produk['id']; ?>" style="height: 400px; width: 100%;"></div>

                                <script>
                                    // Script ini dijalankan saat modal muncul
                                    var map<?php echo $produk['id']; ?> = L.map('map<?php echo $produk['id']; ?>').setView([<?php echo $produk['lat']; ?>, <?php echo $produk['lng']; ?>], 15);

                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                        attribution: '© OpenStreetMap contributors'
                                    }).addTo(map<?php echo $produk['id']; ?>);

                                    L.marker([<?php echo $produk['lat']; ?>, <?php echo $produk['lng']; ?>])
                                        .addTo(map<?php echo $produk['id']; ?>)
                                        .bindPopup("<b><?php echo $produk['nama']; ?></b><br><?php echo $produk['lokasi']; ?>")
                                        .openPopup();
                                </script>
                                <div class="d-grid mt-auto">
                                    <a href="https://wa.me/<?php echo $produk['wa']; ?>" target="_blank"
                                        class="btn btn-sm btn-success"><i class="bi bi-whatsapp me-1"></i> Hubungi Toko</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const links = document.querySelectorAll('a[href^="/"]');
            links.forEach(link => {
                link.addEventListener('click', function (e) {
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