<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal UMKM - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 
    <style>
        /* ==================================================
           1. ANIMASI TRANSISI HALAMAN MASUK
           ================================================== */
        body { animation: fadeInPage 0.6s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; opacity: 0; background-color: #f8f9fa; }
        @keyframes fadeInPage { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }

        /* ==================================================
           2. ANIMASI HOVER NAVBAR & MENU (TANPA GARIS BAWAH)
           ================================================== */
        .navbar-brand, .profile-img-svg { transition: transform 0.3s ease; }
        .navbar-brand:hover, .dropdown-toggle:hover .profile-img-svg { transform: scale(1.05); }
        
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

        .viral-card, .rating-card-item { border: none; border-radius: 15px; overflow: hidden; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .viral-card:hover, .rating-card-item:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.15) !important; }
        .viral-img-container { position: relative; overflow: hidden; }
        .viral-card img, .rating-card-item img { height: 220px; object-fit: cover; transition: transform 0.6s ease; }
        .viral-card:hover img, .rating-card-item:hover img { transform: scale(1.08); }
        
        .viral-badge { position: absolute; top: 15px; left: 15px; z-index: 10; background: #dc3545; color: white; padding: 6px 12px; font-weight: bold; border-radius: 30px; font-size: 0.85rem; }
        .rating-badge { position: absolute; top: 15px; left: 15px; z-index: 10; background: #ffc107; color: #212529; padding: 6px 12px; font-weight: bold; border-radius: 30px; font-size: 0.85rem; }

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
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 gap-lg-2">
                    <li class="nav-item"><a class="nav-link active px-2" href="/umkm/beranda"><i class="bi bi-house-door me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link px-2" href="/umkm/task"><i class="bi bi-clipboard-check me-1"></i>Task</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle px-2" href="#" id="navbarDropdownUMKM" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-shop me-1"></i>UMKM
                        </a>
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
                            <svg xmlns="http://www.w3.org/2000/svg" class="profile-img-svg" viewBox="0 0 16 16" style="width: 35px; height: 35px; fill: #fff; background-color: #6c757d; border-radius: 50%; padding: 5px;">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                            </svg>
                            <span class="ms-2 d-none d-xl-inline fw-semibold fs-6">
                                <?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'User'; ?>
                            </span>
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

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold text-warning mb-3">Cari Produk Viral Sekitarmu?</h1>
            <p class="lead mb-4">Temukan usaha lokal paling hits langsung dari genggamanmu.</p>
            <div class="row justify-content-center">
                <div class="col-md-7 position-relative">
                    <div class="input-group input-group-lg shadow">
                        <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="live-search" class="form-control border-0" placeholder="Ketik nama UMKM di sini..." autocomplete="off">
                    </div>
                    <div id="search-results" class="search-results-box d-none text-start"></div>
                </div>
            </div>
        </div>
    </header>

    <nav id="pilih-kategori" class="py-5 bg-light">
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
    </nav>

    <section id="umkm-viral" class="py-5">
        <div class="container">
            <h2 class="fw-bold mb-5"><i class="bi bi-fire text-danger me-2"></i>Sedang Viral & Ramai!</h2>
            <div class="row g-4">
                <?php 
                $umkm_viral = isset($GLOBALS['umkm_viral']) ? $GLOBALS['umkm_viral'] : [];
                if(!empty($umkm_viral)): 
                ?>
                    <?php foreach ($umkm_viral as $viral): ?>
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm viral-card">
                                <div class="viral-img-container">
                                    <span class="viral-badge">VIRAL</span>
                                    <img src="<?php echo $viral['gambar']; ?>" class="card-img-top" alt="<?php echo $viral['nama']; ?>">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-secondary text-capitalize"><?php echo $viral['kategori']; ?></span>
                                        <small class="text-danger fw-bold"><?php echo $viral['pengunjung']; ?></small>
                                    </div>
                                    <h5 class="card-title fw-bold mb-2"><?php echo $viral['nama']; ?></h5>
                                    <p class="card-text text-muted flex-grow-1" style="font-size: 0.95rem;"><?php echo $viral['deskripsi']; ?></p>
                                    <hr>
                                    <div class="d-grid">
                                        <a href="/umkm/detail/<?php echo $viral['id']; ?>" class="btn btn-primary fw-bold"><i class="bi bi-eye-fill me-2"></i>Lihat Detail Mitra</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-4 text-muted">Belum ada lapak viral saat ini.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="umkm-rating-tertinggi" class="py-5 bg-white border-top">
        <div class="container">
            <h2 class="fw-bold mb-5"><i class="bi bi-star-fill text-warning me-2"></i>Mitra dengan Rating Tertinggi</h2>
            <div class="row g-4">
                <?php 
                $host = 'localhost'; $user = 'root'; $pass = ''; $db = 'mahasiswa';
                $conn_beranda = new mysqli($host, $user, $pass, $db);
                
                $produk_berating = [];

                if ($conn_beranda && !$conn_beranda->connect_error) {
                    // Gunakan data umkm_viral sebagai basis data dinamis yang sudah terbukti ada isinya di view Anda
                    $basis_mitra = isset($GLOBALS['umkm_viral']) ? $GLOBALS['umkm_viral'] : [];
                    
                    if (!empty($basis_mitra)) {
                        foreach ($basis_mitra as $m) {
                            $m_id = intval($m['id']);
                            $rating_awal = 5.0; 

                            // Hitung rata-rata rating dari tabel ulasan baru Anda
                            $q_avg = "SELECT AVG(skor_rating) AS rata_rata FROM ulasan WHERE umkm_id = $m_id";
                            $res_avg = $conn_beranda->query($q_avg);
                            if ($res_avg) {
                                $row_avg = $res_avg->fetch_assoc();
                                if (!is_null($row_avg['rata_rata'])) {
                                    $rating_awal = floatval($row_avg['rata_rata']);
                                }
                            }
                            $m['rata_rating'] = $rating_awal;
                            $produk_berating[] = $m;
                        }

                        // Mengurutkan rating dari yang tertinggi ke terendah
                        usort($produk_berating, function($a, $b) {
                            return $b['rata_rating'] <=> $a['rata_rating'];
                        });

                        $produk_berating = array_slice($produk_berating, 0, 3);
                    }
                }

                if (!empty($produk_berating)):
                    foreach ($produk_berating as $top_mitra):
                        $bintang_nilai = $top_mitra['rata_rating'];
                        $bintang_bulat = floor($bintang_nilai);
                        $setengah_bintang = ($bintang_nilai - $bintang_bulat) >= 0.45 ? 1 : 0;
                        $bintang_kosong = 5 - ($bintang_bulat + $setengah_bintang);
                ?>
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm rating-card-item">
                                <div class="viral-img-container">
                                    <span class="rating-badge"><i class="bi bi-star-fill me-1"></i> <?php echo number_format($bintang_nilai, 1); ?></span>
                                    <img src="<?php echo $top_mitra['gambar']; ?>" class="card-img-top" alt="<?php echo $top_mitra['nama']; ?>">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-secondary text-capitalize"><?php echo $top_mitra['kategori']; ?></span>
                                        <div class="text-warning small d-flex gap-1">
                                            <?php 
                                            for($i=0; $i<$bintang_bulat; $i++) echo '<i class="bi bi-star-fill"></i>';
                                            if($setengah_bintang) echo '<i class="bi bi-star-half"></i>';
                                            for($i=0; $i<$bintang_kosong; $i++) echo '<i class="bi bi-star"></i>';
                                            ?>
                                        </div>
                                    </div>
                                    <h5 class="card-title fw-bold mb-2"><?php echo $top_mitra['nama']; ?></h5>
                                    <p class="card-text text-muted flex-grow-1" style="font-size: 0.95rem;"><?php echo $top_mitra['deskripsi']; ?></p>
                                    <hr>
                                    <div class="d-grid">
                                        <a href="/umkm/detail/<?php echo $top_mitra['id']; ?>" class="btn btn-dark fw-bold"><i class="bi bi-eye-fill me-2"></i>Lihat Detail Mitra</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php 
                    endforeach;
                else: 
                ?>
                    <div class="col-12 text-center py-4 text-muted">Belum ada ulasan yang masuk di database `ulasan`.</div>
                <?php 
                endif; 
                if ($conn_beranda) { $conn_beranda->close(); }
                ?>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 text-center">
        <p class="m-0">&copy; <?php echo date('Y'); ?> Portal UMKM Lokal.</p>
    </footer>

    <script>
        // SCRIPT LIVE SEARCH (Mengarahkan langsung ke rute detail halaman)
        const searchInput = document.getElementById('live-search');
        const resultsBox = document.getElementById('search-results');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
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
                                    <a href="/umkm/detail/${item.id || '#'}" class="search-item">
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
        }

        document.addEventListener('click', (e) => { 
            if (e.target !== searchInput && resultsBox) resultsBox.classList.add('d-none'); 
        });
    </script>
</body>
</html>