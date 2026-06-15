<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Validasi Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { animation: fadeInPage 0.6s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; opacity: 0; background-color: #f8f9fa; }
        @keyframes fadeInPage { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .page-leave { animation: fadeOutPage 0.4s cubic-bezier(0.25, 0.8, 0.25, 1) forwards !important; }
        @keyframes fadeOutPage { 0% { opacity: 1; transform: translateY(0); } 100% { opacity: 0; transform: translateY(-20px); } }
        .navbar-brand, .profile-img-svg { transition: transform 0.3s ease; }
        .navbar-brand:hover, .dropdown-toggle:hover .profile-img-svg { transform: scale(1.05); }
        .nav-link { transition: all 0.3s ease; }
        .nav-link:hover, .nav-link.active { color: #ffc107 !important; }
        .nav-link:hover { transform: translateY(-2px); }
        .dropdown-item { transition: all 0.2s ease; }
        .dropdown-item:hover { background-color: rgba(255, 255, 255, 0.1) !important; padding-left: 1.5rem; color: #ffc107 !important; }
        .btn { transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
        .table-hover tbody tr { transition: all 0.2s ease; }
        .table-hover tbody tr:hover { background-color: #f1f4f8; }
        /* Style untuk input form reward */
        .reward-input:focus { border-color: #198754; box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top py-2 shadow-sm">
        <div class="container-fluid px-3 px-lg-4">
            <div class="d-flex align-items-center me-lg-3">
                <a class="navbar-brand fw-bold text-warning d-flex align-items-center fs-5 mb-0" href="/umkm/beranda"> 
                    <i class="bi bi-lightning-charge-fill me-2"></i> Journey UMKM
                </a>
                <a href="/umkm/beranda" class="btn btn-sm btn-danger rounded-pill ms-2 shadow-sm fw-bold d-flex align-items-center" style="font-size: 0.7rem; padding: 0.3em 0.7em;" title="Klik untuk melihat web sebagai User biasa">
                    <i class="bi bi-power me-1"></i> <span class="d-none d-md-inline">Nonaktifkan</span> Admin
                </a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 gap-lg-2">
                    <li class="nav-item"><a class="nav-link px-2" href="/umkm/admin"><i class="bi bi-house-door me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link active px-2" href="/umkm/task/validasi"><i class="bi bi-clipboard-check me-1"></i>Task Validasi</a></li>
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
                    <a href="/umkm/crud" class="btn btn-warning btn-sm fw-bold px-3 py-2 shadow-sm" style="white-space: nowrap;"><i class="bi bi-sliders me-1"></i> Kelola Lapak</a>
                    <div class="dropdown border-start border-secondary ps-3 ms-3">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" class="profile-img-svg" viewBox="0 0 16 16" style="width: 35px; height: 35px; fill: #fff; background-color: #6c757d; border-radius: 50%; padding: 5px;">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                            </svg>
                            <span class="ms-2 d-none d-xl-inline fw-semibold fs-6"><?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Admin'; ?></span>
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
        <h2 class="fw-bold mb-4 text-dark"><i class="bi bi-check-square text-warning me-2"></i>Daftar Nota Menunggu Validasi</h2>
        
        <div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered m-0 text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th class="py-3">ID Task</th>
                                <th class="py-3">Nama User</th>
                                <th class="py-3">E-Wallet Tujuan</th>
                                <th class="py-3">Foto Nota</th>
                                <th class="py-3" style="min-width: 200px;">Input Reward & Validasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($pendingTasks)): ?>
                                <?php foreach($pendingTasks as $task): ?>
                                <tr>
                                    <td class="fw-bold">#<?= $task['id'] ?></td>
                                    <td><?= htmlspecialchars($task['name']) ?></td>
                                    <td><span class="badge bg-secondary"><?= $task['ewallet_bank'] ?></span> <br> <?= $task['ewallet_number'] ?></td>
                                    <td>
                                        <a href="/umkm/assets/uploads/<?= $task['file_nota'] ?>" target="_blank" class="btn btn-sm btn-outline-info fw-bold">
                                            <i class="bi bi-eye me-1"></i> Lihat Nota
                                        </a>
                                    </td>
                                    <td>
                                        <form action="/umkm/task/approve/<?= $task['id'] ?>" method="POST" class="d-flex flex-column align-items-center gap-2 m-0">
                                            <div class="input-group input-group-sm w-100">
                                                <span class="input-group-text bg-light fw-bold text-success">Rp</span>
                                                <input type="number" name="nominal_reward" class="form-control reward-input" placeholder="Ketik Nominal..." required min="10000">
                                            </div>
                                            <button type="submit" class="btn btn-success btn-sm fw-bold w-100" onclick="return confirm('Yakin ingin memberikan reward sebesar nominal tersebut?');">
                                                <i class="bi bi-check-circle me-1"></i> Validasi
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada nota yang harus divalidasi saat ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const links = document.querySelectorAll('a[href^="/"]');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.target === '_blank' || this.getAttribute('href') === '#' || this.classList.contains('dropdown-toggle')) return;
                    if(this.getAttribute('onclick') || this.tagName.toLowerCase() === 'button') return;
                    e.preventDefault();
                    document.body.classList.add('page-leave');
                    setTimeout(() => { window.location.href = this.href; }, 350);
                });
            });
        });
    </script>
</body>
</html>