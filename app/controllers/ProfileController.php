<?php
require_once __DIR__ . '/Controller.php';

class ProfileController extends Controller {
    public function __construct($pdo) {
        parent::__construct($pdo);
        // Proteksi: Lempar ke login jika belum ada sesi
        if (empty($_SESSION['user_id'])) {
            header("Location: /umkm/");
            exit();
        }
    }

    public function index() {
        // --- MENGHITUNG SALDO USER ---
        // Mencari total nota milik user ini yang sudah berstatus 'approved'
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total_sukses FROM tasks WHERE user_id = ? AND status = 'approved'");
        $stmt->execute([$_SESSION['user_id']]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $reward_per_task = 15000; 
        $saldo_user = $result['total_sukses'] * $reward_per_task;

        // Memanggil tampilan halaman profile
        require_once __DIR__ . '/../views/profile.php';
    }
}
?>