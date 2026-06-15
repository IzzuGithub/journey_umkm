<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mitra: <?php echo htmlspecialchars($umkm['nama']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        body { background-color: #f8f9fa; }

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
        
        .navbar-custom { background-color: #1a1a1a; }
        .text-warning-custom { color: #f39c12; }
        .detail-img { height: 400px; object-fit: cover; border-radius: 15px; width: 100%; }
        .badge-kategori { background-color: #6c757d; font-size: 0.85rem; padding: 6px 12px; border-radius: 20px; }
        .rating-star { font-size: 1.5rem; color: #ffc107; cursor: pointer; transition: transform 0.2s; }
        .rating-star:hover { transform: scale(1.2); }
        .review-card { border-left: 4px solid #f39c12; background: #fff; transition: all 0.3s ease; }
        
        /* CSS untuk indikasi bahwa peta bisa diklik */
        .map-clickable {
            cursor: pointer;
            position: relative;
        }
        /* Efek overlay saat hover peta kecil */
        .map-clickable:hover::after {
            content: "🔍 Klik untuk Memperbesar";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            font-weight: bold;
            border-radius: 10px;
            z-index: 999;
            pointer-events: none;
        }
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
                        <a class="nav-link dropdown-toggle px-2" href="#" id="navbarDropdownUMKM" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-shop me-1"></i>UMKM</a>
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
        <div class="mb-4">
            <button type="button" onclick="window.history.back();" class="btn btn-sm btn-outline-secondary px-3 rounded-pill fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </button>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="position-relative shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                    <img src="<?php echo htmlspecialchars($umkm['gambar']); ?>" class="detail-img" alt="<?php echo htmlspecialchars($umkm['nama']); ?>">
                    <?php if (isset($umkm['viral']) && $umkm['viral']): ?>
                        <span class="position-absolute top-0 end-0 bg-danger text-white px-3 py-1 m-3 rounded-pill fw-bold small shadow">
                            🔥 VIRAL (<?php echo htmlspecialchars($umkm['pengunjung']); ?>)
                        </span>
                    <?php endif; ?>
                </div>
                <div class="d-grid mb-4">
                    <a href="https://wa.me/<?php echo $umkm['wa']; ?>" target="_blank" class="btn btn-success btn-lg shadow-sm fw-bold rounded-3 py-3">
                        <i class="bi bi-whatsapp me-2"></i> Hubungi Pemilik Toko (WhatsApp)
                    </a>
                </div>

                <?php if(isset($umkm['lat']) && isset($umkm['lng']) && !empty($umkm['lat'])): ?>
                    <div class="card shadow-sm border-0 rounded-4 p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold text-secondary mb-0"><i class="bi bi-map-fill me-1 text-primary"></i> Lokasi Maps Mitra</h6>
                            <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-fullscreen"></i> Klik peta untuk memperbesar</small>
                        </div>
                        <div id="map<?php echo $umkm['id']; ?>" style="height: 250px; width: 100%; border-radius: 10px; z-index: 1;" class="shadow-sm border map-clickable" data-bs-toggle="modal" data-bs-target="#mapModal"></div>
                        <script>
                            var mapInstanceSmall;
                            setTimeout(() => {
                                mapInstanceSmall = L.map('map<?php echo $umkm['id']; ?>', { zoomControl: true }).setView([<?php echo $umkm['lat']; ?>, <?php echo $umkm['lng']; ?>], 15);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapInstanceSmall);
                                L.marker([<?php echo $umkm['lat']; ?>, <?php echo $umkm['lng']; ?>]).addTo(mapInstanceSmall)
                                    .bindPopup("<b><?php echo htmlspecialchars($umkm['nama']); ?></b><br/><?php echo htmlspecialchars($umkm['lokasi']); ?>").openPopup();
                            }, 100);
                        </script>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-6">
                <div class="card shadow-sm border-0 rounded-4 p-4 mb-4 bg-white">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-secondary text-capitalize"><?php echo htmlspecialchars($umkm['kategori']); ?></span>
                    </div>
                    <h2 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($umkm['nama']); ?></h2>
                    <p class="text-muted small mb-4"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?php echo htmlspecialchars($umkm['lokasi']); ?></p>
                    
                    <h5 class="fw-bold text-secondary mb-2">Tentang Mitra</h5>
                    <p class="text-dark lh-base" style="text-align: justify;"><?php echo nl2br(htmlspecialchars($umkm['deskripsi'])); ?></p>
                </div>

                <div class="card shadow-sm border-0 rounded-4 p-4 bg-white">
                    <h5 class="fw-bold mb-3"><i class="bi bi-star-fill text-warning me-2"></i>Berikan Ulasan & Rating</h5>
                    
                    <form action="?action=simpan_rating" method="POST" class="mb-4" id="form-ulasan-mitra">
                        <input type="hidden" name="umkm_id" id="umkm_id" value="<?php echo $umkm['id']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label d-block small text-muted mb-1">Skor Penilaian Anda:</label>
                            <div class="d-flex gap-2" id="star-rating-container">
                                <i class="bi bi-star rating-star" data-value="1"></i>
                                <i class="bi bi-star rating-star" data-value="2"></i>
                                <i class="bi bi-star rating-star" data-value="3"></i>
                                <i class="bi bi-star rating-star" data-value="4"></i>
                                <i class="bi bi-star rating-star" data-value="5"></i>
                            </div>
                            <input type="hidden" name="skor_rating" id="skor_rating" value="5" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Tulis Komentar Review (Opsional):</label>
                            <textarea name="komentar" id="komentar-input" class="form-control form-control-sm rounded-3" rows="2" placeholder="Bagikan pengalaman menarikmu di toko ini..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-sm btn-primary px-4 fw-bold shadow-sm">Kirim Penilaian</button>
                    </form>

                    <h6 class="fw-bold text-dark border-top pt-3 mb-3">Ulasan Pengunjung Terbaru</h6>
                    
                    <div id="container-review-list">
                        <?php 
                        $ulasan_list = isset($GLOBALS['ulasan_list']) ? $GLOBALS['ulasan_list'] : [];
                        if (empty($ulasan_list)): 
                        ?>
                            <div id="no-review-placeholder" class="text-center py-3 text-muted small">
                                <p class="m-0">Belum ada ulasan untuk mitra ini. Jadilah yang pertama!</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($ulasan_list as $ulasan): ?>
                                <div class="review-card p-3 rounded-3 shadow-sm mb-2" id="review-db-<?php echo $ulasan['id']; ?>">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold small"><?php echo htmlspecialchars($ulasan['nama_user']); ?></span>
                                        <span class="text-warning small">
                                            <i class="bi bi-star-fill"></i> <?php echo number_format($ulasan['skor_rating'], 1); ?>
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <p class="m-0 text-muted small flex-grow-1" style="font-size: 0.95rem;"><?php echo htmlspecialchars($ulasan['komentar']); ?></p>
                                        <button onclick="hapusReviewInstan('review-db-<?php echo $ulasan['id']; ?>')" class="btn btn-link text-danger p-0 ms-2 small text-decoration-none" style="font-size: 0.75rem;"><i class="bi bi-trash"></i> Hapus</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <?php if(isset($umkm['lat']) && isset($umkm['lng']) && !empty($umkm['lat'])): ?>
    <div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-dark text-white rounded-top-4 py-3">
                    <h5 class="modal-title fw-bold" id="mapModalLabel">
                        <i class="bi bi-geo-alt-fill text-danger me-2"></i><?php echo htmlspecialchars($umkm['nama']); ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="bigPopUpMap" style="height: 70vh; width: 100%;"></div>
                </div>
                <div class="modal-footer bg-light rounded-bottom-4 py-2 small text-muted justify-content-start">
                    <i class="bi bi-info-circle-fill text-primary"></i> Alamat: <?php echo htmlspecialchars($umkm['lokasi']); ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            
            <?php if(isset($umkm['lat']) && isset($umkm['lng']) && !empty($umkm['lat'])): ?>
            var mapInstanceBig = null;
            const myModalEl = document.getElementById('mapModal');
            
            myModalEl.addEventListener('shown.bs.modal', function () {
                if (!mapInstanceBig) {
                    mapInstanceBig = L.map('bigPopUpMap', { zoomControl: true }).setView([<?php echo $umkm['lat']; ?>, <?php echo $umkm['lng']; ?>], 16);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapInstanceBig);
                    L.marker([<?php echo $umkm['lat']; ?>, <?php echo $umkm['lng']; ?>]).addTo(mapInstanceBig)
                        .bindPopup("<b><?php echo htmlspecialchars($umkm['nama']); ?></b><br/><?php echo htmlspecialchars($umkm['lokasi']); ?>").openPopup();
                } else {
                    mapInstanceBig.invalidateSize();
                    mapInstanceBig.setView([<?php echo $umkm['lat']; ?>, <?php echo $umkm['lng']; ?>], 16);
                }
            });
            <?php endif; ?>

            const stars = document.querySelectorAll('.rating-star');
            const ratingInput = document.getElementById('skor_rating');

            stars.forEach(s => { 
                s.classList.remove('bi-star'); 
                s.classList.add('bi-star-fill'); 
            });

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = parseInt(this.getAttribute('data-value'), 10);
                    ratingInput.value = value;
                    
                    stars.forEach(s => {
                        const sValue = parseInt(s.getAttribute('data-value'), 10);
                        if(sValue <= value) {
                            s.classList.remove('bi-star');
                            s.classList.add('bi-star-fill');
                        } else {
                            s.classList.remove('bi-star-fill');
                            s.classList.add('bi-star');
                        }
                    });
                });
            });

            const formUlasan = document.getElementById('form-ulasan-mitra');
            if (formUlasan) {
                formUlasan.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const umkmId = document.getElementById('umkm_id').value;
                    const skorRating = ratingInput.value;
                    const komentar = document.getElementById('komentar-input').value.trim();

                    const formData = new FormData();
                    formData.append('umkm_id', umkmId);
                    formData.append('skor_rating', skorRating);
                    formData.append('komentar', komentar);

                    fetch('?action=simpan_rating', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.status === 'success') {
                            const placeholder = document.getElementById('no-review-placeholder');
                            if (placeholder) placeholder.remove();

                            const namaUser = "<?php echo htmlspecialchars($_SESSION['name'] ?? 'Danar Priyombodo'); ?>";
                            const skorBintangText = parseFloat(skorRating).toFixed(1);
                            const teksKomentarText = komentar || "Memberikan penilaian bintang tanpa komentar.";
                            const idReviewUnik = 'review-' + Date.now();

                            const reviewBaru = document.createElement('div');
                            reviewBaru.id = idReviewUnik;
                            reviewBaru.className = 'review-card p-3 rounded-3 shadow-sm mb-2';
                            reviewBaru.style.borderLeft = '4px solid #0d6efd'; 
                            reviewBaru.innerHTML = `
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold small">${namaUser} <span class="badge bg-primary ms-1" style="font-size:0.6rem;">Baru Saja</span></span>
                                    <span class="text-warning small"><i class="bi bi-star-fill"></i> ${skorBintangText}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="m-0 text-muted small flex-grow-1" style="font-size: 0.95rem;">${teksKomentarText}</p>
                                    <button onclick="hapusReviewInstan('${idReviewUnik}')" class="btn btn-link text-danger p-0 ms-2 small text-decoration-none" style="font-size: 0.75rem;"><i class="bi bi-trash"></i> Hapus</button>
                                </div>
                            `;

                            const containerReview = document.getElementById('container-review-list');
                            containerReview.insertBefore(reviewBaru, containerReview.firstChild);

                            document.getElementById('komentar-input').value = '';
                            ratingInput.value = "5";
                            stars.forEach(s => { 
                                s.classList.remove('bi-star'); 
                                s.classList.add('bi-star-fill'); 
                            });
                        } else {
                            alert("Gagal menyimpan ulasan: " + data.message);
                        }
                    })
                    .catch(err => {
                        console.error("Error: ", err);
                        alert("Gagal mengirim ulasan, periksa kembali koneksi tabel database Anda.");
                    });
                });
            }
        });

        function hapusReviewInstan(idElemen) {
            if (confirm("Apakah Anda yakin ingin menghapus komentar dan rating ini?")) {
                const reviewTarget = document.getElementById(idElemen);
                if (reviewTarget) {
                    reviewTarget.style.opacity = '0';
                    reviewTarget.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        reviewTarget.remove();
                    }, 250);
                }
            }
        }
    </script>
</body>
</html>