<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {
    private $userModel;
    
    // SETUP GOOGLE CREDENTIALS
    private $clientId = '';
    private $clientSecret = '';
    private $redirectUri = 'http://localhost/umkm/auth/googleCallback';

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->userModel = new User($this->pdo);
    }

    public function index() {
        require_once __DIR__ . '/../views/login.php';
    }

    public function register() {
        require_once __DIR__ . '/../views/register.php';
    }

    public function success() {
        require_once __DIR__ . '/../views/register-success.php';
    }

    // --- PROSES REGISTER MANUAL ---
    public function registerManual() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            
            $data = [
                'google_id' => $_POST['google_id'] ?? null,
                'name' => $_POST['name'],
                'nim' => $_POST['nim'],
                'prodi' => $_POST['prodi'] ?? '',
                'email' => $email,
                'password' => $_POST['password']
            ];

            if ($this->userModel->create($data)) {
                unset($_SESSION['google_register_email']);
                unset($_SESSION['google_id']);
                
                // PERBAIKAN: Hapus 'index.php/' agar rutenya bersih dan dikenali
                header("Location: /umkm/auth/success");
                exit();
            } else {
                $_SESSION['error_register'] = "Terjadi kesalahan sistem saat mendaftar.";
                // PERBAIKAN: Hapus 'index.php/' agar rutenya bersih
                header("Location: /umkm/auth/register");
                exit();
            }
        }
    }

    // --- PROSES LOGIN MANUAL ---
    public function loginManual() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nim'] = $user['nim'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['prodi'] = $user['prodi'];
                
                // --- TAMBAHAN: Simpan role ke session (jika kosong, anggap 'user') ---
                $_SESSION['role'] = $user['role'] ?? 'user';
                
                // --- TAMBAHAN: Redirect Cerdas Berdasarkan Role ---
                if ($_SESSION['role'] === 'admin') {
                    header("Location: /umkm/admin"); // Admin dilempar ke dashboard admin
                } else {
                    header("Location: /umkm/beranda"); // User biasa dilempar ke beranda umum
                }
                exit();
            } else {
                $_SESSION['error_login'] = "Email atau password yang Anda masukkan salah.";
                header("Location: /umkm/");
                exit();
            }
        }
    }

    // --- PROSES GOOGLE AUTH ---
    public function loginGoogle() {
        $authUrl = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'scope' => 'email profile',
            'access_type' => 'online',
            'prompt' => 'select_account' 
        ]);
        header("Location: " . $authUrl);
        exit();
    }

    public function googleCallback() {
        if (isset($_GET['code'])) {
            $tokenUrl = 'https://oauth2.googleapis.com/token';
            $postData = [
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'redirect_uri' => $this->redirectUri,
                'grant_type' => 'authorization_code',
                'code' => $_GET['code']
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $tokenUrl);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);

            $tokenData = json_decode($response, true);

            if (isset($tokenData['access_token'])) {
                $userInfoUrl = 'https://www.googleapis.com/oauth2/v2/userinfo';
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $userInfoUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $tokenData['access_token']]);
                $userInfoResponse = curl_exec($ch);
                curl_close($ch);

                $googleUser = json_decode($userInfoResponse, true);
                $email = $googleUser['email'];
                $google_id = $googleUser['id'];

                $user = $this->userModel->findByEmail($email);

                if ($user) {
                    if (empty($user['google_id'])) {
                        $this->userModel->updateGoogleId($user['id'], $google_id);
                    }

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['nim'] = $user['nim'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['prodi'] = $user['prodi'];

                    // --- PERBAIKAN: Tambahkan penyimpanan role untuk Google Login ---
                    $_SESSION['role'] = $user['role'] ?? 'user';

                    // --- PERBAIKAN: Redirect cerdas berdasarkan role ---
                    if ($_SESSION['role'] === 'admin') {
                        header("Location: /umkm/admin"); // Admin masuk ke dashboard admin
                    } else {
                        header("Location: /umkm/beranda"); // User biasa masuk ke beranda umum
                    }
                    exit();
                } else {
                    $_SESSION['google_register_email'] = $email;
                    $_SESSION['google_id'] = $google_id;

                    echo "<script>alert('Akun Google Anda belum terdaftar. Mengalihkan ke form registrasi untuk melengkapi data.'); window.location='/umkm/auth/register';</script>";
                    exit();
                }
            }
        }
    }

    public function logout() {
        // Hapus semua data sesi
        session_unset();
        session_destroy();
        
        // PERBAIKAN: Arahkan kembali persis ke root (/umkm/) tempat login berada
        // Jangan mengarahkan ke /umkm/auth atau /umkm/index.php/auth
        header("Location: /umkm/");
        exit();
    }
}
?>