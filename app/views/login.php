<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Journey UMKM</title>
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
            overflow: hidden; /* Mencegah scroll layar */
            background-color: #111; /* Warna dasar jika gambar telat loading */
        }

        /* --- BACKGROUND WALL OF IMAGES --- */
        .bg-grid {
            position: fixed;
            top: -10%; 
            left: -10%;
            width: 120%; /* Diperlebar agar saat diputar tidak ada ruang kosong di sudut */
            height: 120%;
            display: grid;
            /* Ukuran kotak gambar */
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            grid-auto-rows: 140px;
            gap: 8px;
            z-index: -2;
            transform: rotate(-3deg) scale(1.1); /* Dimiringkan agar lebih sinematik */
        }

        .grid-item {
            background-color: #222;
            background-size: cover;
            background-position: center;
            border-radius: 6px;
            opacity: 0.6; /* Gambar digelapkan */
            transition: opacity 0.5s ease;
        }

        /* --- OVERLAY GELAP MENGURUNG BACKGROUND --- */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* Gradien gelap: atas sedikit tembus pandang, bawah hitam pekat */
            background: linear-gradient(to bottom, rgba(10, 10, 10, 0.4) 0%, rgba(10, 10, 10, 0.98) 100%);
            z-index: -1;
        }

        /* --- CARD LOGIN MINIMALIS --- */
        .card-container {
            width: 100%;
            max-width: 380px;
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
            color: #ffc117;
            font-weight: 600;
            font-size: 1.8rem;
            letter-spacing: 0.5px;
        }

        /* --- FORM ELEMENTS --- */
        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #fff;
            border-radius: 8px;
            padding: 0.8rem 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #d35400;
            box-shadow: 0 0 0 2px rgba(211, 84, 0, 0.4);
            color: #fff;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
            color: #bbb;
            margin-bottom: 0.4rem;
        }

        .btn-primary-custom {
            background-color: #d35400;
            border: none;
            border-radius: 8px;
            padding: 0.85rem;
            font-weight: 600;
            color: #fff;
            margin-top: 10px;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background-color: #e67e22;
            transform: translateY(-1px);
        }

        /* --- GOOGLE BUTTON & DIVIDER --- */
        .btn-google {
            background-color: transparent;
            color: #ddd;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 8px;
            padding: 0.75rem;
            font-weight: 500;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .btn-google:hover {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: #fff;
            color: #fff;
        }

        .divider {
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.8rem;
            margin: 1.5rem 0;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .divider:not(:empty)::before { margin-right: 1em; }
        .divider:not(:empty)::after { margin-left: 1em; }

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
                <h2 class="brand-text">Journey UMKM</h2>
                <p style="color: #ffffffee; font-size: 0.85rem; margin-top: -5px;">Ekspolarasi UMKM Di Semarang</p>
            </div>
            
            <?php if (isset($_SESSION['error_login'])): ?>
                <div style="background: rgba(220, 53, 69, 0.15); border: 1px solid rgba(220, 53, 69, 0.4); color: #ff7675; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 0.85rem; display: flex; align-items: center; gap: 10px; backdrop-filter: blur(5px);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                      <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                    </svg>
                    <span><?= $_SESSION['error_login']; ?></span>
                </div>
                <?php unset($_SESSION['error_login']); // Hapus session agar pesan hilang saat di-refresh ?>
            <?php endif; ?>

            <form action="/umkm/index.php/auth/loginManual" method="POST">
                <div class="mb-3">
                    <label class="form-label">Email Akun</label>
                    <input type="email" class="form-control" name="email" placeholder="nama@email.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100">Masuk</button>
            </form>

            <div class="divider">ATAU</div>

            <a href="/umkm/index.php/auth/loginGoogle" class="btn btn-google w-100 text-decoration-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48">
                    <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8c-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4C12.955 4 4 12.955 4 24s8.955 20 20 20s20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                    <path fill="#FF3D00" d="m6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4C16.318 4 9.656 8.337 6.306 14.691z"/>
                    <path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/>
                    <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002l6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                </svg>
                Masuk dengan Google
            </a>

            <div class="text-center mt-4" style="font-size: 0.85rem;">
                <span style="color: #aaa;">Belum punya akun?</span> 
                <a href="/umkm/index.php/auth/register" class="text-decoration-none transition-link" style="color: #d35400; font-weight: 600;">Sign Up</a>
            </div>
        </div>
    </div>

</body>
</html>