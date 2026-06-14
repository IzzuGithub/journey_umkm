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
    <nav class="navbar navbar-expand-lg navbar-modern shadow-sm" style="background-color: #fff;">
        <div class="container">
            <a class="navbar-brand" href="/mahasiswa/">
                <div class="logo-container d-flex align-items-center">
                    <img src="/mahasiswa/assets/images/logo-unnes.png" alt="Logo UNNES" class="logo-unnes me-2" style="height: 40px; width: auto;">
                    <div class="logo-text fw-bold">Sistem <span class="text-primary">Akademik</span></div>
                </div>
            </a>

            <div class="d-flex ms-auto">
                <a href="/umkm/auth" class="btn btn-danger btn-sm px-4 rounded-pill fw-semibold shadow-sm" onclick="return confirm('Apakah Anda yakin ingin keluar?');">
                    Logout
                </a>
            </div>
        </div>
    </nav>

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

        <div class="row g-4 mt-4 mb-5 justify-content-center">
            <div class="col-md-5 d-flex">
                <div class="card card-modern fade-in w-100 shadow-sm border-0 rounded-4">
                    <div class="card-body text-center d-flex flex-column p-4">
                        <h3 class="h4 fw-bold mb-3 mt-3">Kelola Mahasiswa</h3>
                        <p class="text-muted mb-4">
                            Manajemen data informasi mahasiswa
                        </p>
                        <a href="/mahasiswa/mahasiswa" class="btn btn-primary btn-modern w-100 mt-auto rounded-3 py-2">
                            <span class="fw-semibold">Kelola Data Mahasiswa</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-5 d-flex">
                <div class="card card-modern fade-in w-100 shadow-sm border-0 rounded-4" style="animation-delay: 0.1s;">
                    <div class="card-body text-center d-flex flex-column p-4">
                        <h3 class="h4 fw-bold mb-3 mt-3">Kelola Program Studi</h3>
                        <p class="text-muted mb-4">
                            Manajemen Program Studi Mahasiswa
                        </p>
                        <a href="/mahasiswa/prodi" class="btn btn-success btn-modern w-100 mt-auto rounded-3 py-2">
                            <span class="fw-semibold">Kelola Data Prodi</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-5" style="background: var(--white); border-top: 1px solid #e9ecef;">
        <div class="container">
            <p class="text-muted mb-0" style="font-size: 0.9rem;">&copy; 2025 Sistem Informasi Akademik. All rights reserved.</p>
        </div>
    </footer>

    <script src="/mahasiswa/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>