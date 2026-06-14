<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Journey UMKM</title>
    <link rel="stylesheet" href="/umkm/assets/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background-color: #111; 
            /* Membiarkan scroll vertikal aktif untuk form yang panjang di layar kecil */
            overflow-x: hidden; 
            overflow-y: auto;
            padding: 2rem 0;
        }

        /* --- BACKGROUND WALL OF IMAGES --- */
        .bg-grid {
            position: fixed;
            top: -10%; 
            left: -10%;
            width: 120%;
            height: 120%;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            grid-auto-rows: 140px;
            gap: 8px;
            z-index: -2;
            transform: rotate(-3deg) scale(1.1); 
        }

        .grid-item {
            background-color: #222;
            background-size: cover;
            background-position: center;
            border-radius: 6px;
            opacity: 0.6; 
        }

        /* --- OVERLAY GELAP MENGURUNG BACKGROUND --- */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(10, 10, 10, 0.4) 0%, rgba(10, 10, 10, 0.98) 100%);
            z-index: -1;
        }

        /* --- CARD REGISTER MINIMALIS --- */
        .card-container {
            width: 100%;
            max-width: 450px; /* Sedikit lebih lebar dari login karena fieldnya banyak */
            padding: 0 15px;
            z-index: 1;
        }

        .card-custom {
            background: rgba(15, 15, 15, 0.55); 
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            box-shadow: 0 25px 50px rgba(0,0,0,0.6);
        }

        .brand-text {
            color: #fff;
            font-weight: 600;
            font-size: 1.6rem;
            letter-spacing: 0.5px;
        }

        /* --- FORM ELEMENTS --- */
        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fff;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #d35400;
            box-shadow: 0 0 0 2px rgba(211, 84, 0, 0.4);
            color: #fff;
        }

        /* Styling khusus untuk input yang readonly (Sinkronisasi Email Google) */
        .form-control[readonly] {
            background-color: rgba(0, 0, 0, 0.3) !important;
            color: #aaa;
            border-color: rgba(255, 255, 255, 0.05);
            cursor: not-allowed;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
            color: #bbb;
            margin-bottom: 0.4rem;
        }

        .btn-success-custom {
            background-color: #d35400; /* Tetap pakai warna utama Journey UMKM */
            border: none;
            border-radius: 8px;
            padding: 0.85rem;
            font-weight: 600;
            color: #fff;
            margin-top: 15px;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-success-custom:hover {
            background-color: #e67e22;
            transform: translateY(-1px);
        }

        .text-success-custom {
            color: #4cd137 !important; /* Hijau terang yang cocok di dark mode */
            font-size: 0.75rem;
            display: block;
            margin-top: 5px;
        }

        /* --- ANIMASI TRANSISI PAGE --- */
        .page-enter {
            animation: zoomOutBlurEnter 2s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }

        .page-exit {
            animation: zoomOutBlurExit 1s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }

        @keyframes zoomOutBlurEnter {
            0% {
                transform: scale(1.15); /* Mulai dari ukuran besar */
                filter: blur(15px);
                opacity: 0;
            }
            100% {
                transform: scale(1); /* Kembali ke ukuran normal */
                filter: blur(0);
                opacity: 1;
            }
        }

        @keyframes zoomOutBlurExit {
            0% {
                transform: scale(1);
                filter: blur(0);
                opacity: 1;
            }
            100% {
                transform: scale(0.9); /* Mengecil (Zoom Out) */
                filter: blur(15px);
                opacity: 0;
            }
        }
    </style>
</head>
<body>

    <div class="bg-grid">
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1550547660-d9450f859349?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1534040385115-33dcb3acba5b?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1581575017056-b8e734cb1395?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1528698827591-e19ccd7bc23d?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1542838132-92c53300491e?w=400&q=80');"></div>
        
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1565557612140-5a39ebbd8c05?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1605810230434-7631ac76ec81?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1519389953887-9e0134cdffbe?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1621570275815-ce12c40c31ab?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1488459716781-31db52582fe9?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1591580214876-06103b41d01f?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1515003197201-928de42d8376?w=400&q=80');"></div>

        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1556740758-90de374c1145?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1506085958564-9b240212fbd6?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1603048297172-c92544798d5e?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1526401485004-46910ec67018?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1551218808-b1c4e7c70e3d?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1590779033100-9f60a05a013d?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1560266418-4d56d09b626f?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1533777419517-3e4017e2e15a?w=400&q=80');"></div>

        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1581575017056-b8e734cb1395?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1605810230434-7631ac76ec81?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1550547660-d9450f859349?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1519389953887-9e0134cdffbe?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1542838132-92c53300491e?w=400&q=80');"></div>
        
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1621570275815-ce12c40c31ab?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1565557612140-5a39ebbd8c05?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1488459716781-31db52582fe9?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1526401485004-46910ec67018?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1551218808-b1c4e7c70e3d?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1590779033100-9f60a05a013d?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1533777419517-3e4017e2e15a?w=400&q=80');"></div>
        <div class="grid-item" style="background-image: url('https://images.unsplash.com/photo-1560266418-4d56d09b626f?w=400&q=80');"></div>
    </div>

    <div class="overlay"></div>

    <div class="card-container page-enter" id="animCard">
        <div class="card-custom">
            <div class="text-center mb-4">
                <h3 class="brand-text">Daftar Akun Baru</h3>
                <p style="color: #bbb; font-size: 0.85rem; margin-top: -5px;">Lengkapi data diri untuk Journey UMKM</p>
            </div>
            
            <form action="/umkm/index.php/auth/registerManual" method="POST">
                <input type="hidden" name="google_id" value="<?= isset($_SESSION['google_id']) ? $_SESSION['google_id'] : ''; ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="name" placeholder="Masukkan nama" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">NIM (Nomor Induk Mahasiswa)</label>
                    <input type="text" class="form-control" name="nim" placeholder="Contoh: 7311421001" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Program Studi (Prodi)</label>
                    <input type="text" class="form-control" name="prodi" placeholder="Contoh: Teknik Komputer" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email Akun</label>
                    <input type="email" class="form-control" name="email" 
                           placeholder="contoh@email.com" 
                           value="<?= isset($_SESSION['google_register_email']) ? $_SESSION['google_register_email'] : ''; ?>" 
                           <?= isset($_SESSION['google_register_email']) ? 'readonly' : ''; ?> required>
                           
                    <?php if (isset($_SESSION['google_register_email'])): ?>
                        <small class="text-success-custom">Email terisi otomatis dan tersinkronisasi dari Akun Google Anda.</small>
                    <?php endif; ?>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Password Sistem</label>
                    <input type="password" class="form-control" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                </div>
                
                <button type="submit" class="btn btn-success-custom w-100">Daftar Akun Sekarang</button>
            </form>

            <div class="text-center mt-4" style="font-size: 0.85rem;">
                <span style="color: #aaa;">Sudah memiliki akun?</span> 
                <a href="/umkm/index.php/auth" class="text-decoration-none transition-link" style="color: #fff; font-weight: 600; text-decoration: underline !important;">Sign In</a>
            </div>
        </div>
    </div>

</body>
</html>