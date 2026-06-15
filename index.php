<?php
// =========================================================================
// 1. INISIALISASI (SESSION & DATABASE)
// =========================================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load konfigurasi database 
require_once __DIR__ . '/config/database.php';

// Mengambil URI asli dari address bar browser
$request_uri = $_SERVER['REQUEST_URI'];
$parsed_url = parse_url($request_uri);
$path_raw = $parsed_url['path'];
$msg = "";

// =========================================================================
// 2. PENCEGAT, PEMBERSIH & PENYELAMAT URL INTERNAL
// =========================================================================
if (preg_match('/\/umkm\/kategori\/index\.php/', $request_uri) || preg_match('/\/umkm\/kategori\/$/', $request_uri)) {
    header("Location: /umkm/beranda", true, 301);
    exit();
}

if (isset($_GET['page'])) {
    if ($_GET['page'] === 'crud') {
        $query_string = $_SERVER['QUERY_STRING'];
        $clean_query = str_replace(['page=crud&', 'page=crud'], '', $query_string);
        $tail = !empty($clean_query) ? '?' . $clean_query : '';
        header("Location: /umkm/crud" . $tail, true, 301);
        exit();
    } elseif ($_GET['page'] === 'kategori' && isset($_GET['jenis'])) {
        $jenis = $_GET['jenis'];
        header("Location: /umkm/kategori/$jenis", true, 301);
        exit();
    } elseif ($_GET['page'] === 'beranda') {
        header("Location: /umkm/beranda", true, 301);
        exit();
    }
}

// Hanya mencegat jika URL mutlak /umkm/index.php
if ($path_raw === '/umkm/index.php') {
    $tail = isset($parsed_url['query']) ? '?' . str_replace(['page=crud&', 'page=crud'], '', $parsed_url['query']) : '';
    $target = (isset($_GET['page']) && $_GET['page'] === 'crud') ? 'crud' : '';
    if (empty($target) && isset($_GET['edit'])) $target = 'crud';
    if (empty($target) && isset($_GET['delete'])) $target = 'crud';
    
    if (empty($target)) {
        header("Location: /umkm/", true, 301);
    } else {
        header("Location: /umkm/" . $target . $tail, true, 301);
    }
    exit();
}

if (isset($parsed_url['query'])) {
    parse_str($parsed_url['query'], $_GET);
}

// =========================================================================
// 3. PRIORITAS 1: ROUTING SPESIFIK (UI UMKM WAJIB LOGIN)
// =========================================================================
$path_rtrim = rtrim($path_raw, '/');
$is_specific_route = false;

// PERBAIKAN: Menambahkan regex pengecekan untuk '/umkm/detail/ID_ANGKA'
if ($path_rtrim === '/umkm/crud' || preg_match('/\/umkm\/kategori\/([^?\/]+)/', $request_uri) || $path_rtrim === '/umkm/admin' || $path_rtrim === '/umkm/beranda' || preg_match('/\/umkm\/detail\/([0-9]+)/', $request_uri)) {
    
    $is_specific_route = true;

    // Cek apakah user sudah login
    if (empty($_SESSION['user_id'])) {
        $_SESSION['error_login'] = "Silakan login terlebih dahulu untuk melihat Halaman UMKM.";
        header("Location: /umkm/");
        exit();
    }

    // Memanggil Controller utama untuk UI UMKM
    require_once __DIR__ . '/app/controllers/UmkmController.php';
    $controller = new UmkmController();

    // A. JALUR HALAMAN PANEL CRUD
    if ($path_rtrim === '/umkm/crud') {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            include __DIR__ . '/app/views/akses-ditolak.php';
            exit();
        }
        if (isset($_POST['save'])) {
            if (!empty($_POST['id'])) {
                $controller->edit($_POST['id'], $_POST);
                $msg = "Data lapak berhasil diperbarui!";
            } else {
                $controller->store($_POST);
                $msg = "Data lapak baru berhasil ditambahkan!";
            }
        }
        if (isset($_GET['delete'])) {
            $controller->destroy($_GET['delete']);
            $msg = "Data lapak berhasil dihapus!";
        }
        $editItem = isset($_GET['edit']) ? $controller->show($_GET['edit']) : null;
        $semua_umkm = $controller->listAll();
        
        include __DIR__ . '/app/views/crud_view.php';
        exit();

    // B. JALUR HALAMAN FILTER KATEGORI
    } elseif (preg_match('/\/umkm\/kategori\/([^?\/]+)/', $request_uri, $matches)) {
        $kategori_dipilih = $matches[1];
        if ($kategori_dipilih === 'index.php' || empty($kategori_dipilih)) {
            header("Location: /umkm/beranda", true, 301);
            exit();
        }
        $produk_terfilter = $controller->getProductsByCategory($kategori_dipilih);
        if ($produk_terfilter === false) {
            include __DIR__ . '/app/views/404.php';
        } else {
            include __DIR__ . '/app/views/kategori_view.php';
        }
        exit();

    // C. JALUR BARU: HALAMAN DETAIL MASING-MASING UMKM (TENTANG & RATING REVIEW)
    // Di sinilah `detail_view.php` dipanggil!
    } elseif (preg_match('/\/umkm\/detail\/([0-9]+)/', $request_uri, $matches)) {
        $id_umkm = $matches[1];
        $umkm = $controller->show($id_umkm); // Mengambil data spesifik berdasarkan ID

        if (!$umkm) {
            // Jika ID di URL tidak ada di database, lemparkan ke halaman 404
            include __DIR__ . '/app/views/404.php';
        } else {
            // Jika data ditemukan, tampilkan detail_view.php
            include __DIR__ . '/app/views/detail_view.php';
        }
        exit();

    // D. JALUR BARU HALAMAN BERANDA ADMIN
    } elseif ($path_rtrim === '/umkm/admin') {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            include __DIR__ . '/app/views/akses-ditolak.php';
            exit();
        } 
        $umkm_viral = $controller->getViralProducts();
        include __DIR__ . '/app/views/beranda-admin.php';
        exit();

    // E. JALUR HALAMAN BERANDA UTAMA USER UMUM
    } elseif ($path_rtrim === '/umkm/beranda') {
        $umkm_viral = $controller->getViralProducts();
        include __DIR__ . '/app/views/beranda.php';
        exit();
    }
}

// =========================================================================
// 4. PRIORITAS 2: ROUTING MVC DINAMIS (JALUR HALAMAN AUTH/LOGIN)
// =========================================================================
if (!$is_specific_route) {
    
    $basePath = '/umkm';
    $path = $path_raw;
    if (strpos($path, $basePath) === 0) {
        $path = substr($path, strlen($basePath));
    }

    $path = str_replace('index.php', '', $path);
    $path = trim($path, '/');
    $segments = explode('/', $path);

    $controllerName = !empty($segments[0]) ? ucfirst($segments[0]) . 'Controller' : 'AuthController';
    $actionName = !empty($segments[1]) ? $segments[1] : 'index';

    $controllerFile = __DIR__ . '/app/controllers/' . $controllerName . '.php';

    if (file_exists($controllerFile)) {
        require_once $controllerFile;

        if (class_exists($controllerName)) {
            $controllerInstance = new $controllerName($pdo);

            if (method_exists($controllerInstance, $actionName)) {
                $params = array_slice($segments, 2);
                call_user_func_array([$controllerInstance, $actionName], $params);
                exit();
            }
        }
    }

    // =========================================================================
    // 5. HALAMAN 404 JIKA TIDAK ADA RUTE YANG COCOK SAMA SEKALI
    // =========================================================================
    http_response_code(404);
    
    if (file_exists(__DIR__ . '/app/views/404.php')) {
        require_once __DIR__ . '/app/views/404.php';
    } else {
        echo "<h1>404 - Halaman Tidak Ditemukan</h1>";
    }
    exit();
}
?>