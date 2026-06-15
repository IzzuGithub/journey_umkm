<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal UMKM - Beranda Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?q=80&w=1920&auto=format&fit=crop') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 100px 0;
        }

        .search-results-box {
            position: absolute;
            width: calc(100% - 24px);
            left: 12px;
            max-height: 300px;
            overflow-y: auto;
            z-index: 1050;
            background: white;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid #e0e0e0;
            border-top: none;
        }

        .search-item {
            display: flex;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-decoration: none;
            color: #333;
        }

        .search-item:hover {
            background-color: #f8f9fa;
        }

        .search-item img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            margin-right: 15px;
        }

        .category-card {
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12) !important;
        }

        .viral-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .viral-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15) !important;
        }

        .viral-img-container {
            position: relative;
        }

        .viral-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 10;
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            font-weight: bold;
            border-radius: 30px;
            font-size: 0.85rem;
        }

        .viral-card img {
            height: 220px;
            object-fit: cover;
        }

        /* Tambahan CSS Profil */
        .profile-img-svg {
            width: 36px;
            height: 36px;
            fill: #fff;
            background-color: #6c757d;
            border-radius: 50%;
            padding: 4px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-2 shadow-sm">
        <div class="container-fluid px-3 px-lg-4">
            
            <div class="d-flex align-items-center me-lg-3">
                <a class="navbar-brand fw-bold text-warning d-flex align-items-center fs-5 mb-0" href="/umkm/beranda"> 
                    <i class="bi bi-lightning-charge-fill me-2"></i>
                    Journey UMKM
                </a>
                
                <a href="/umkm/beranda" class="btn btn-sm btn-danger rounded-pill ms-2 shadow-sm fw-bold d-flex align-items-center" style="font-size: 0.7rem; padding: 0.3em 0.7em;" title="Klik untuk melihat web sebagai User biasa">
                    <i class="bi bi-power me-1"></i> <span class="d-none d-md-inline">Mode User</span> 
                </a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link active px-2" href="/umkm/admin"><i class="bi bi-house-door me-1"></i>Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-2" href="/umkm/task/validasi"><i class="bi bi-clipboard-check me-1"></i>Task Validasi</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle px-2" href="#" id="navbarDropdownUMKM" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-shop me-1"></i>UMKM
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark shadow border-0" aria-labelledby="navbarDropdownUMKM">
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/kuliner">Kuliner & Jajanan</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/fashion">Fashion & Gaya</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/kerajinan">Kreatif & Kerajinan</a></li>
                            <li><a class="dropdown-item py-2" href="/umkm/kategori/jasa">Jasa & Service</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-2" href="/umkm/about"><i class="bi bi-info-circle me-1"></i>About</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    
                    <a href="/umkm/crud" class="btn btn-warning btn-sm fw-bold px-3 py-2 shadow-sm" style="white-space: nowrap;">
                        <i class="bi bi-sliders me-1"></i> Kelola Lapak
                    </a>

                    <div class="dropdown border-start border-secondary ps-3 ms-2">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
                            id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="profile-img-svg" viewBox="0 0 16 16"
                                style="width: 35px; height: 35px; fill: #fff; background-color: #6c757d; border-radius: 50%; padding: 5px;">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                <path fill-rule="evenodd"
                                    d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z" />
                            </svg>
                            <span class="ms-2 d-none d-xl-inline fw-semibold fs-6">
                                <?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Admin'; ?>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3"
                            aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item py-2" href="/umkm/profile"><i class="bi bi-person me-2"></i>Lihat Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger py-2" href="/umkm/auth/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold text-warning mb-3">Cari Produk Viral Sekitarmu?</h1>
            <p class="lead mb-4">Dashboard Kendali Data Portal Promosi UMKM Lokal.</p>
            <div class="row justify-content-center">
                <div class="col-md-7 position-relative">
                    <div class="input-group input-group-lg shadow">
                        <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="live-search" class="form-control border-0"
                            placeholder="Ketik nama UMKM di sini..." autocomplete="off">
                    </div>
                    <div id="search-results" class="search-results-box d-none text-start"></div>
                </div>
            </div>
        </div>
    </header>

    <section id="pilih-kategori" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Pilih Kategori UMKM</h2>
            <div class="row g-4 justify-content-center">
                <?php
                $daftar_kategori = [
                    ['nama' => 'Kuliner & Jajanan', 'icon' => 'bi-egg-fried', 'warna' => 'bg-danger text-white', 'link' => 'kategori/kuliner'],
                    ['nama' => 'Fashion & Gaya', 'icon' => 'bi-sunglasses', 'warna' => 'bg-primary text-white', 'link' => 'kategori/fashion'],
                    ['nama' => 'Kreatif & Kerajinan', 'icon' => 'bi-brush', 'warna' => 'bg-success text-white', 'link' => 'kategori/kerajinan'],
                    ['nama' => 'Jasa & Servis', 'icon' => 'bi-gear-wide-connected', 'warna' => 'bg-info text-dark', 'link' => 'kategori/jasa']
                ];

                foreach ($daftar_kategori as $kat) {
                    echo '
                    <div class="col-6 col-md-3">
                        <a href="/umkm/' . $kat['link'] . '" class="card h-100 category-card text-center border-0 shadow-sm p-4">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                <div class="icon-box p-3 rounded-circle ' . $kat['warna'] . ' mb-3" style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi ' . $kat['icon'] . ' fs-3"></i>
                                </div>
                                <h6 class="fw-bold m-0 text-dark">' . $kat['nama'] . '</h6>
                            </div>
                        </a>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <section id="umkm-viral" class="py-5">
        <div class="container">
            <h2 class="fw-bold mb-5"><i class="bi bi-fire text-danger me-2"></i>Sedang Viral & Ramai!</h2>
            <div class="row g-4">
                <?php if (isset($umkm_viral) && !empty($umkm_viral)): ?>
                    <?php foreach ($umkm_viral as $viral): ?>
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm viral-card">
                                <div class="viral-img-container">
                                    <span class="viral-badge">VIRAL</span>
                                    <img src="<?php echo $viral['gambar']; ?>" class="card-img-top"
                                        alt="<?php echo $viral['nama']; ?>">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span
                                            class="badge bg-secondary text-capitalize"><?php echo $viral['kategori']; ?></span>
                                        <small class="text-danger fw-bold"><?php echo $viral['pengunjung']; ?></small>
                                    </div>
                                    <h5 class="card-title fw-bold mb-2"><?php echo $viral['nama']; ?></h5>
                                    <p class="card-text text-muted flex-grow-1" style="font-size: 0.95rem;">
                                        <?php echo $viral['deskripsi']; ?></p>
                                    <hr>
                                    <div class="d-grid">
                                        <a href="https://wa.me/<?php echo $viral['wa']; ?>" target="_blank"
                                            class="btn btn-danger"><i class="bi bi-whatsapp me-2"></i>Hubungi Penjual</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-4 text-muted">Belum ada data lapak yang aktif di database.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 text-center">
        <p class="m-0">&copy; <?php echo date('Y'); ?> Portal UMKM Lokal (Dashboard Admin).</p>
    </footer>

    <script>
        const searchInput = document.getElementById('live-search');
        const resultsBox = document.getElementById('search-results');

        searchInput.addEventListener('input', function () {
            const query = this.value.trim();
            if (query.length < 1) {
                resultsBox.classList.add('d-none');
                return;
            }

            fetch(`/umkm/app/controllers/UmkmController.php?action=search&q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    resultsBox.innerHTML = '';
                    if (data.length > 0) {
                        resultsBox.classList.remove('d-none');
                        data.forEach(item => {
                            resultsBox.innerHTML += `
                                <a href="/umkm/kategori/${item.kategori}" class="search-item">
                                    <img src="${item.gambar}">
                                    <div>
                                        <div class="fw-bold text-dark">${item.nama}</div>
                                        <small class="text-muted">${item.kategori.toUpperCase()} | ${item.lokasi}</small>
                                    </div>
                                </a>`;
                        });
                    } else {
                        resultsBox.classList.remove('d-none');
                        resultsBox.innerHTML = '<div class="p-3 text-muted text-center">Tidak ditemukan.</div>';
                    }
                });
        });

        document.addEventListener('click', (e) => {
            if (e.target !== searchInput) resultsBox.classList.add('d-none');
        });
    </script>
</body>

</html>