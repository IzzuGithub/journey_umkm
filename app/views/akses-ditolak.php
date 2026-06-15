<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak - Portal UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f8f9fa; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0; 
        }
        .error-card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            padding: 50px 40px; 
            text-align: center; 
            max-width: 500px; 
            width: 90%; 
            background: white; 
        }
        .error-icon { 
            font-size: 6rem; 
            color: #dc3545; 
            margin-bottom: 20px; 
            animation: shake 0.5s ease-in-out;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px) rotate(-5deg); }
            75% { transform: translateX(10px) rotate(5deg); }
        }
    </style>
</head>
<body>

    <div class="error-card">
        <i class="bi bi-shield-lock-fill error-icon"></i>
        <h2 class="fw-bold mb-3">Akses Ditolak!</h2>
        <p class="text-muted mb-4">
            Maaf, <?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'User'; ?>, halaman yang Anda tuju membutuhkan hak akses <strong>Administrator</strong>. Akun Anda tidak memiliki izin untuk masuk ke area ini.
        </p>
        <a href="/umkm/beranda" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
        </a>
    </div>

</body>
</html>