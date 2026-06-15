<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mitra: <?php echo htmlspecialchars($umkm['nama']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-custom { background-color: #1a1a1a; }
        .text-warning-custom { color: #f39c12; }
        .detail-img { height: 400px; object-fit: cover; border-radius: 15px; width: 100%; }
        .badge-kategori { background-color: #6c757d; font-size: 0.85rem; padding: 6px 12px; border-radius: 20px; }
        .rating-star { font-size: 1.5rem; color: #ffc107; cursor: pointer; transition: transform 0.2s; }
        .rating-star:hover { transform: scale(1.2); }
        .review-card { border-left: 4px solid #f39c12; background: #fff; transition: all 0.3s ease; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning-custom" href="/umkm/beranda">
                <i class="bi bi-lightning-charge-fill me-1"></i>Journey UMKM
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="/umkm/beranda"><i class="bi bi-house-door me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/umkm/task"><i class="bi bi-card-checklist me-1"></i>Task</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="/umkm/kategori/fashion"><i class="bi bi-shop me-1"></i>UMKM</a></li>
                    <li class="nav-item"><a class="nav-link" href="/umkm/about"><i class="bi bi-info-circle me-1"></i>About</a></li>
                </ul>
                <div class="navbar-nav">
                    <span class="nav-link text-white small fw-semibold">
                        <i class="bi bi-person-circle text-secondary me-2 fs-5 align-middle"></i>
                        <?php echo htmlspecialchars($_SESSION['name'] ?? 'Danar Priyombodo'); ?>
                    </span>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="mb-4">
            <a href="javascript:void(0)" onclick="window.history.back();" class="btn btn-sm btn-outline-secondary px-3 rounded-pill fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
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
                <div class="d-grid">
                    <a href="https://wa.me/<?php echo $umkm['wa']; ?>" target="_blank" class="btn btn-success btn-lg shadow-sm fw-bold rounded-3 py-3">
                        <i class="bi bi-whatsapp me-2"></i> Hubungi Pemilik Toko (WhatsApp)
                    </a>
                </div>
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
                        // Mengambil variabel ulasan_list yang di-set di Controller global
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
                                        <p class="m-0 text-muted small flex-grow-1" style="font-size: 0.85rem;"><?php echo htmlspecialchars($ulasan['komentar']); ?></p>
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {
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
                                    <p class="m-0 text-muted small flex-grow-1" style="font-size: 0.85rem;">${teksKomentarText}</p>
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