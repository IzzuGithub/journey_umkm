<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Program Studi - Sistem Akademik</title>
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
                        <a class="nav-link" href="/mahasiswa/mahasiswa">Mahasiswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/mahasiswa/prodi">Program Studi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Page Header -->
        <div class="page-header mb-4">
            <h2 class="mb-1">Tambah Program Studi</h2>
            <p class="text-muted mb-0">Tambahkan program studi baru ke dalam sistem</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card-modern">
                    <div class="card-header-modern" style="background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);">
                        <h3 class="mb-0">Formulir Program Studi</h3>
                    </div>
                    <div class="card-body-modern">
                        <form action="/mahasiswa/prodi/store" method="POST">
                            <div class="mb-3">
                                <label for="nama_prodi" class="form-label-modern">
                                    Nama Program Studi <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control form-control-modern" 
                                       id="nama_prodi" 
                                       name="nama_prodi" 
                                       placeholder="Contoh: Teknik Informatika" 
                                       required>
                                <small class="text-muted">Masukkan nama program studi yang lengkap dan jelas</small>
                            </div>
                            
                            <div class="divider"></div>
                            
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="/mahasiswa/prodi" class="btn btn-outline-modern btn-modern">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-success-modern btn-modern">
                                    Simpan Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Card -->
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card-modern">
                    <div class="card-body-modern">
                        <h6 class="fw-bold mb-2">Tips</h6>
                        <ul class="text-muted mb-0" style="font-size: 0.9rem;">
                            <li>Gunakan nama resmi program studi</li>
                            <li>Pastikan tidak ada duplikasi nama</li>
                            <li>Nama akan digunakan untuk data mahasiswa</li>
                        </ul>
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