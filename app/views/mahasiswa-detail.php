<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa - Sistem Akademik</title>
    <link href="/mahasiswa/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/mahasiswa/assets/css/custom.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-modern">
        <div class="container">
            <a class="navbar-brand" href="/mahasiswa/">
                <div class="logo-container">
                    <img src="/mahasiswa/assets/images/logo-unnes.png" alt="Logo UNNES" class="logo-unnes">
                    <div class="logo-text">Sistem <span>Akademik</span></div>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/mahasiswa/">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/mahasiswa/mahasiswa">Mahasiswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/mahasiswa/prodi">Program Studi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Page Header -->
        <div class="page-header mb-4">
            <h2 class="mb-1">Detail Mahasiswa</h2>
            <p class="text-muted mb-0">Informasi lengkap data mahasiswa</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card-modern">
                    <div class="card-header-modern" style="background: linear-gradient(135deg, var(--info-color) 0%, #2563EB 100%);">
                        <h3 class="mb-0">Profil Mahasiswa</h3>
                    </div>
                    <div class="card-body-modern">
                        <!-- Photo Section -->
                        <div class="text-center mb-4 pb-4" style="border-bottom: 1px solid var(--border-color);">
                            <img src="https://duanol.unnes.ac.id/v2/primer/user_ava/<?= htmlspecialchars($mahasiswa['nim']); ?>" 
                                 alt="Foto Mahasiswa" 
                                 class="avatar-modern mb-3" 
                                 width="150"
                                 height="150"
                                 style="object-fit: cover;">
                            <h4 class="fw-bold mb-1"><?= htmlspecialchars($mahasiswa['nama']) ?></h4>
                            <p class="text-muted mb-0">NIM: <?= htmlspecialchars($mahasiswa['nim']) ?></p>
                        </div>

                        <!-- Information Grid -->
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-3" style="background: var(--bg-light); border-radius: 12px; border-left: 3px solid var(--primary-color);">
                                    <div class="text-muted small mb-1">Program Studi</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($mahasiswa['nama_prodi'] ?? 'Belum ditentukan') ?></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3" style="background: var(--bg-light); border-radius: 12px; border-left: 3px solid var(--info-color);">
                                    <div class="text-muted small mb-1">Email</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($mahasiswa['email']) ?></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3" style="background: var(--bg-light); border-radius: 12px; border-left: 3px solid var(--success-color);">
                                    <div class="text-muted small mb-1">No. HP / WhatsApp</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($mahasiswa['hp']) ?></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3" style="background: var(--bg-light); border-radius: 12px; border-left: 3px solid var(--accent-color);">
                                    <div class="text-muted small mb-1">Alamat</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($mahasiswa['alamat']) ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="divider"></div>
                        
                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 justify-content-center flex-wrap">
                            <a href="/mahasiswa/mahasiswa" class="btn btn-outline-modern btn-modern">
                                Kembali ke Daftar
                            </a>
                            <a href="/mahasiswa/mahasiswa/edit/<?= urlencode($mahasiswa['nim']); ?>" class="btn btn-warning-modern btn-modern">
                                Edit Data
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4 mt-5" style="background: var(--white); border-top: 1px solid var(--border-color);">
        <div class="container">
            <p class="text-muted mb-0">&copy; 2025 Sistem Informasi Akademik</p>
        </div>
    </footer>

    <script src="/mahasiswa/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>