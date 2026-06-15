<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Sistem Akademik</title>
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
            <h2 class="mb-1">Edit Data Mahasiswa</h2>
            <p class="text-muted mb-0">Perbarui informasi mahasiswa</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card-modern">
                    <div class="card-header-modern" style="background: linear-gradient(135deg, var(--warning-color) 0%, #D97706 100%);">
                        <h3 class="mb-0">Formulir Edit Mahasiswa</h3>
                    </div>
                    <div class="card-body-modern">
                        <form action="/mahasiswa/mahasiswa/update" method="POST">
                            <input type="hidden" name="nim" value="<?= htmlspecialchars($mahasiswa['nim']) ?>">

                            <div class="row g-3">
                                <!-- NIM (Read Only) -->
                                <div class="col-md-6">
                                    <label for="nim_display" class="form-label-modern">NIM</label>
                                    <input type="text" 
                                           class="form-control form-control-modern" 
                                           id="nim_display" 
                                           value="<?= htmlspecialchars($mahasiswa['nim']) ?>" 
                                           readonly
                                           style="background-color: #F3F4F6;">
                                    <small class="text-muted">NIM tidak dapat diubah</small>
                                </div>

                                <!-- Nama -->
                                <div class="col-md-6">
                                    <label for="nama" class="form-label-modern">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control form-control-modern" 
                                           id="nama" 
                                           name="nama" 
                                           value="<?= htmlspecialchars($mahasiswa['nama']) ?>" 
                                           required>
                                </div>

                                <!-- Program Studi -->
                                <div class="col-12">
                                    <label for="id_prodi" class="form-label-modern">Program Studi</label>
                                    <br>
                                    <select class="form-select form-control-modern w-100" id="id_prodi" name="id_prodi">
                                        <option value="">-- Pilih Program Studi --</option>
                                        <?php foreach ($prodiList as $prodi): ?>
                                            <option value="<?= $prodi['id_prodi'] ?>" 
                                                <?= ($prodi['id_prodi'] == $mahasiswa['id_prodi']) ? 'selected' : '' ?>>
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
                                           value="<?= htmlspecialchars($mahasiswa['email']) ?>">
                                </div>
                                
                                <!-- HP -->
                                <div class="col-12">
                                    <label for="hp" class="form-label-modern">No. HP / WhatsApp</label>
                                    <input type="text" 
                                           class="form-control form-control-modern" 
                                           id="hp" 
                                           name="hp" 
                                           value="<?= htmlspecialchars($mahasiswa['hp']) ?>">
                                </div>
                                
                                <!-- Alamat -->
                                <div class="col-12">
                                    <label for="alamat" class="form-label-modern">Alamat</label>
                                    <textarea class="form-control form-control-modern" 
                                              id="alamat" 
                                              name="alamat" 
                                              rows="3"><?= htmlspecialchars($mahasiswa['alamat']) ?></textarea>
                                </div>
                            </div>
                            
                            <div class="divider"></div>
                            
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="/mahasiswa/mahasiswa" class="btn btn-outline-modern btn-modern">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-warning-modern btn-modern">
                                    Update Data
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