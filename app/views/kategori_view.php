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
        body { animation: fadeInPage 0.6s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; opacity: 0; background-color: #f8f9fa; }
        @keyframes fadeInPage { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .page-leave { animation: fadeOutPage 0.4s cubic-bezier(0.25, 0.8, 0.25, 1) forwards !important; }
        @keyframes fadeOutPage { 0% { opacity: 1; transform: translateY(0); } 100% { opacity: 0; transform: translateY(-20px); } }
        /* Animasi Navbar */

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
    
        .profile-img-svg { width: 35px; height: 35px; fill: #fff; background-color: #6c757d; border-radius: 50%; padding: 5px; }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
        .input-group:focus-within, .input-group:hover { transform: translateY(-3px) scale(1.01); box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important; }
        /* CSS Khusus Card */
        .card { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.15) !important; }
        .card img { transition: transform 0.6s ease; }
        .card:hover img { transform: scale(1.05); }
        .card-img-wrapper { overflow: hidden; }
        .category-search-box { max-width: 450px; }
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
                    <a href="/umkm/admin" class="btn btn-sm btn-success rounded-pill ms-2 shadow-sm fw-bold d-flex align-items-center" style="font-size: 0.7rem; padding: 0.3em 0.7em;" title="Klik untuk kembali ke Panel Admin">
                        <i class="bi bi-shield-lock-fill me-1"></i> <span class="d-none d-md-inline">Aktifkan</span> Admin
                    </a>
                <?php endif; ?>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto gap-2">
                    <li class="nav-item"><a class="nav-link px-2" href="/umkm/beranda"><i class="bi bi-house-door me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link px-2" href="/umkm/task"><i class="bi bi-clipboard-check me-1"></i>Task</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link active dropdown-toggle px-2" href="#" id="navbarDropdownUMKM" data-bs-toggle="dropdown"><i class="bi bi-shop me-1"></i>UMKM</a>
                        <ul class="dropdown-menu dropdown-menu-dark shadow border-0">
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
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <svg class="profile-img-svg" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/></svg>
                            <span class="ms-2 fw-semibold fs-6"><?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'User'; ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3">
                            <li><a class="dropdown-item py-2" href="/umkm/profile"><i class="bi bi-person me-2"></i>Lihat Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger py-2" href="/umkm/auth/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-white py-5 shadow-sm mb-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="fw-bold text-capitalize m-0">Kategori: <?php echo $kategori_dipilih; ?></h1>
                <p class="text-muted m-0">Menampilkan produk mitra di bidang <?php echo $kategori_dipilih; ?>.</p>
            </div>
            <div class="category-search-box w-100">
                <div class="input-group shadow-sm rounded">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" id="category-search" class="form-control border-start-0" placeholder="Cari mitra <?php echo $kategori_dipilih; ?>..." autocomplete="off">
                </div>
            </div>
        </div>
    </header>

    <main class="container mb-5">
        <div class="row g-4" id="umkm-list-container">
            <?php if (empty($produk_terfilter)): ?>
                <div class="col-12 text-center py-5" id="no-initial-data">
                    <i class="bi bi-basket3 display-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">Belum ada UMKM terdaftar di kategori ini.</h4>
                </div>
            <?php else: ?>
                <?php 
                $host = 'localhost'; $user = 'root'; $pass = ''; $db = 'mahasiswa';
                $conn_kategori = new mysqli($host, $user, $pass, $db);
                
                foreach ($produk_terfilter as $produk): 
                    $rating_nilai = 5.0;
                    if ($conn_kategori && !$conn_kategori->connect_error) {
                        $p_id = intval($produk['id']);
                        $q_rating = "SELECT AVG(skor_rating) AS rata_rata FROM ulasan WHERE umkm_id = $p_id";
                        $res = $conn_kategori->query($q_rating);
                        if ($res && $baris = $res->fetch_assoc()) {
                            if (!is_null($baris['rata_rata'])) $rating_nilai = floatval($baris['rata_rata']);
                        }
                    }
                    $b_penuh = floor($rating_nilai);
                    $b_setengah = ($rating_nilai - $b_penuh) >= 0.45 ? 1 : 0;
                    $b_kosong = 5 - ($b_penuh + $b_setengah);
                ?>
                    <div class="col-sm-6 col-md-4 col-lg-3 umkm-item-card" data-nama="<?php echo strtolower($produk['nama']); ?>" data-lokasi="<?php echo strtolower($produk['lokasi']); ?>">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-img-wrapper position-relative">
                                <img src="<?php echo htmlspecialchars($produk['gambar']); ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                                <?php if (isset($produk['viral']) && $produk['viral']): ?>
                                    <span class="position-absolute top-0 end-0 bg-danger text-white px-2 py-1 m-2 rounded shadow-sm fw-bold" style="font-size: 0.65rem; z-index: 5;">🔥 VIRAL</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-secondary mb-2 align-self-start text-capitalize"><?php echo htmlspecialchars($produk['kategori']); ?></span>
                                <h6 class="card-title fw-bold text-dark mb-1"><?php echo htmlspecialchars($produk['nama']); ?></h6>
                                
                                <div class="mb-2 text-warning small d-flex align-items-center gap-1">
                                    <?php 
                                    for($i=0; $i<$b_penuh; $i++) echo '<i class="bi bi-star-fill"></i>';
                                    if($b_setengah) echo '<i class="bi bi-star-half"></i>';
                                    for($i=0; $i<$b_kosong; $i++) echo '<i class="bi bi-star"></i>';
                                    ?>
                                    <span class="text-muted ms-1">(<?php echo number_format($rating_nilai, 1); ?>)</span>
                                </div>

                                <small class="text-muted mb-2"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?php echo htmlspecialchars($produk['lokasi']); ?></small>
                                
                                <?php if(isset($produk['lat']) && isset($produk['lng']) && !empty($produk['lat'])): ?>
                                    <div id="map<?php echo $produk['id']; ?>" style="height: 150px; width: 100%; border-radius: 6px; margin-bottom: 10px; z-index: 1;"></div>
                                    <script>
                                        setTimeout(() => {
                                            var map<?php echo $produk['id']; ?> = L.map('map<?php echo $produk['id']; ?>', { zoomControl: false }).setView([<?php echo $produk['lat']; ?>, <?php echo $produk['lng']; ?>], 14);
                                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map<?php echo $produk['id']; ?>);
                                            L.marker([<?php echo $produk['lat']; ?>, <?php echo $produk['lng']; ?>]).addTo(map<?php echo $produk['id']; ?>);
                                        }, 100);
                                    </script>
                                <?php endif; ?>

                                <div class="d-grid gap-2 mt-auto">
                                    <a href="https://wa.me/<?php echo $produk['wa']; ?>" target="_blank" class="btn btn-sm btn-outline-success fw-bold"><i class="bi bi-whatsapp me-1"></i> Hubungi</a>
                                    <a href="/umkm/detail/<?php echo $produk['id']; ?>" class="btn btn-sm btn-primary fw-bold"><i class="bi bi-eye-fill me-1"></i> Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; if ($conn_kategori) $conn_kategori->close(); ?>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Transisi Halaman (Izzu)
        document.querySelectorAll('a[href^="/"]').forEach(link => {
            link.addEventListener('click', function(e) {
                if(this.target === '_blank' || this.getAttribute('href') === '#' || this.classList.contains('dropdown-toggle')) return;
                e.preventDefault();
                const targetUrl = this.href;
                document.body.classList.add('page-leave');
                setTimeout(() => { window.location.href = targetUrl; }, 350);
            });
        });

        // Live Search (Danar)
        const searchInput = document.getElementById('category-search');
        if (searchInput) {
            const cards = document.getElementsByClassName('umkm-item-card');
            const container = document.getElementById('umkm-list-container');

            searchInput.addEventListener('input', function() {
                const keyword = this.value.toLowerCase().trim();
                let foundCount = 0;
                const existingMsg = document.getElementById('search-empty-msg');
                if (existingMsg) existingMsg.remove();

                for (let i = 0; i < cards.length; i++) {
                    const nama = cards[i].getAttribute('data-nama');
                    const lokasi = cards[i].getAttribute('data-lokasi');
                    if (nama.includes(keyword) || lokasi.includes(keyword)) {
                        cards[i].style.setProperty('display', '', 'important');
                        foundCount++;
                    } else {
                        cards[i].style.setProperty('display', 'none', 'important');
                    }
                }

                if (foundCount === 0 && cards.length > 0) {
                    const emptyDiv = document.createElement('div');
                    emptyDiv.id = 'search-empty-msg';
                    emptyDiv.className = 'col-12 text-center py-5 text-muted';
                    emptyDiv.innerHTML = `<i class="bi bi-search display-3 mb-2 d-block"></i><h5>Mitra "${this.value}" tidak ditemukan.</h5>`;
                    container.appendChild(emptyDiv);
                }
            });
        }
    </script>
</body>
</html>