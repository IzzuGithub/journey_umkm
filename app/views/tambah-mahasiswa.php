<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Sistem Akademik</title>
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
            <h2 class="mb-1">Tambah Data Mahasiswa</h2>
            <p class="text-muted mb-0">Lengkapi formulir untuk menambahkan mahasiswa baru</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h3 class="mb-0">Formulir Data Mahasiswa</h3>
                    </div>
                    <div class="card-body-modern">
                        <form action="/mahasiswa/mahasiswa/store" method="POST">
                            <div class="row g-3">
                                <!-- NIM -->
                                <div class="col-md-6">
                                    <label for="nim" class="form-label-modern">NIM <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control form-control-modern" 
                                           id="nim" 
                                           name="nim" 
                                           placeholder="Masukkan NIM" 
                                           required>
                                    <small class="text-muted">Nomor Induk Mahasiswa</small>
                                </div>
                                
                                <!-- Nama -->
                                <div class="col-md-6">
                                    <label for="nama" class="form-label-modern">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control form-control-modern" 
                                           id="nama" 
                                           name="nama" 
                                           placeholder="Masukkan nama lengkap" 
                                           required>
                                </div>

                                <!-- Program Studi -->
                                <div class="col-12">
                                    <label for="id_prodi" class="form-label-modern">Program Studi</label>
                                    <br>
                                    <select class="form-select form-control-modern w-100" id="id_prodi" name="id_prodi">
                                        <option value="" selected>-- Pilih Program Studi --</option>
                                        <?php foreach ($prodiList as $prodi): ?>
                                            <option value="<?= $prodi['id_prodi'] ?>">
                                                <?= htmlspecialchars($prodi['nama_prodi']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <!-- Email -->
                                <div class="col-12">
                                    <label for="email" class="form-label-modern">Email</label>
                                    <input type="email" 
                                           class="form-control form-control-modern" 
                                           id="email" 
                                           name="email" 
                                           placeholder="nama@email.com">
                                </div>
                                
                                <!-- HP -->
                                <div class="col-12">
                                    <label for="hp" class="form-label-modern">No. HP / WhatsApp</label>
                                    <input type="text" 
                                           class="form-control form-control-modern" 
                                           id="hp" 
                                           name="hp" 
                                           placeholder="08xxxxxxxxxx">
                                </div>
                                
                                <!-- Alamat -->
                                <div class="col-12">
                                    <label for="alamat" class="form-label-modern">Alamat</label>
                                    <textarea class="form-control form-control-modern" 
                                              id="alamat" 
                                              name="alamat" 
                                              rows="3" 
                                              placeholder="Masukkan alamat lengkap"></textarea>
                                </div>
                            </div>
                            
                            <div class="divider"></div>
                            
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="/mahasiswa/mahasiswa" class="btn btn-outline-modern btn-modern">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-primary-modern btn-modern">
                                    Simpan Data
                                </button>
                            </div>
                        </form>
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