<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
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

    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
            <div class="col-lg-6 col-md-8">
                <div class="card-modern">
                    <div class="card-body-modern text-center py-5">
                        <!-- Error Icon -->
                        <div class="mb-4">
                            <div style="width: 120px; height: 120px; margin: 0 auto; background: linear-gradient(135deg, var(--danger-color) 0%, #DC2626 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 4rem; font-weight: 700; box-shadow: var(--shadow-lg);">
                                404
                            </div>
                        </div>

                        <h1 class="display-5 fw-bold mb-3" style="color: var(--text-dark);">
                            Halaman Tidak Ditemukan
                        </h1>
                        
                        <p class="lead text-muted mb-4">
                            Maaf, halaman yang Anda cari tidak dapat ditemukan atau telah dipindahkan.
                        </p>

                        <div class="d-flex gap-2 justify-content-center flex-wrap">
                            <a href="/mahasiswa/" class="btn btn-primary-modern btn-modern">
                                Kembali ke Beranda
                            </a>
                            <a href="/mahasiswa/mahasiswa" class="btn btn-outline-modern btn-modern">
                                Lihat Data Mahasiswa
                            </a>
                        </div>

                        <div class="divider"></div>

                        <div class="text-muted small">
                            <p class="mb-1">Halaman yang mungkin Anda cari:</p>
                            <div class="d-flex gap-3 justify-content-center flex-wrap">
                                <a href="/mahasiswa/" class="text-decoration-none">Beranda</a>
                                <span>•</span>
                                <a href="/mahasiswa/mahasiswa" class="text-decoration-none">Mahasiswa</a>
                                <span>•</span>
                                <a href="/mahasiswa/prodi" class="text-decoration-none">Program Studi</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4" style="background: var(--white); border-top: 1px solid var(--border-color);">
        <div class="container">
            <p class="text-muted mb-0">&copy; 2025 Sistem Informasi Akademik</p>
        </div>
    </footer>

    <script src="/mahasiswa/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>