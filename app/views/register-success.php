<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sukses - Journey UMKM</title>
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
            overflow: hidden; 
            background-color: #111; 
        }

        .bg-grid {
            position: fixed; top: -10%; left: -10%; width: 120%; height: 120%;
            display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            grid-auto-rows: 140px; gap: 8px; z-index: -2;
            transform: rotate(-3deg) scale(1.1); 
        }

        .grid-item { background-color: #222; background-size: cover; background-position: center; border-radius: 6px; opacity: 0.6; }
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(10, 10, 10, 0.4) 0%, rgba(10, 10, 10, 0.98) 100%); z-index: -1; }

        .card-container { width: 100%; max-width: 400px; padding: 0 15px; z-index: 1; text-align: center; }
        .card-custom {
            background: rgba(15, 15, 15, 0.55); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 3rem 2rem;
            box-shadow: 0 25px 50px rgba(0,0,0,0.6);
        }

        .icon-success {
            width: 80px; height: 80px; background: rgba(46, 204, 113, 0.15); color: #2ecc71;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px auto; border: 2px solid rgba(46, 204, 113, 0.3);
            animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }

        @keyframes popIn {
            0% { transform: scale(0.5); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        .btn-primary-custom {
            background-color: #d35400; border: none; border-radius: 8px; padding: 0.85rem;
            font-weight: 600; color: #fff; margin-top: 25px; letter-spacing: 0.5px;
            transition: all 0.3s ease; display: block; text-decoration: none;
        }

        .btn-primary-custom:hover { background-color: #e67e22; transform: translateY(-2px); color: #fff; }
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
        </div>

    <div class="overlay"></div>

    <div class="card-container">
        <div class="card-custom">
            
            <div class="icon-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"/>
                </svg>
            </div>

            <h3 class="mb-2" style="font-weight: 600; letter-spacing: 0.5px;">Pendaftaran Berhasil!</h3>
            <p style="color: #bbb; font-size: 0.9rem; line-height: 1.6;">Akun mahasiswa Anda untuk sistem Journey UMKM telah berhasil dibuat dan siap digunakan.</p>
            
            <a href="/umkm/index.php/auth" class="btn-primary-custom w-100">Lanjut ke Halaman Login</a>
            
        </div>
    </div>

</body>
</html>