<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Akademik - Beranda</title>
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
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container mt-5">
        <div class="hero-section text-center fade-in">
            <div class="py-5">
                <img src="/mahasiswa/assets/images/logo-unnes.png" alt="Logo UNNES" class="mb-4 mx-auto" style="height: 120px; width: auto;">
                <h1 class="display-4 fw-bold mb-3">
                    Sistem Informasi Akademik
                </h1>
                <p class="lead mb-4">
                    Platform manajemen data mahasiswa dan program studi
                </p>
            </div>
        </div>

        <!-- Menu Cards -->
        <div class="row g-4 mt-4 mb-5">
            <div class="col-md-6 d-flex">
                <div class="card-modern fade-in w-100">
                    <div class="card-body-modern text-center d-flex flex-column">
                        <h3 class="h4 fw-bold mb-3 mt-3">Kelola Mahasiswa</h3>
                        <p class="text-muted mb-4">
                            Manajemen data informasi mahasiswa
                        </p>
                        <a href="/mahasiswa/mahasiswa" class="btn btn-primary-modern btn-modern w-100 mt-auto">
                            <span class="fw-semibold">Kelola Data Mahasiswa</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 d-flex">
                <div class="card-modern fade-in w-100" style="animation-delay: 0.1s;">
                    <div class="card-body-modern text-center d-flex flex-column">
                        <h3 class="h4 fw-bold mb-3 mt-3">Kelola Program Studi</h3>
                        <p class="text-muted mb-4">
                            Manajemen Program Studi Mahasiswa
                        </p>
                        <a href="/mahasiswa/prodi" class="btn btn-success-modern btn-modern w-100 mt-auto">
                            <span class="fw-semibold">Kelola Data Prodi</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4 mt-5" style="background: var(--white); border-top: 1px solid var(--border-color);">
        <div class="container">
            <p class="text-muted mb-0">&copy; 2025 Sistem Informasi Akademik. All rights reserved.</p>
        </div>
    </footer>

    <script src="/mahasiswa/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>