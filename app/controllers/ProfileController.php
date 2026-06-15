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
        $user_id = $_SESSION['user_id'];

        // --- 1. MENGAMBIL SALDO ASLI DARI DATABASE ---
        $stmtSaldo = $this->pdo->prepare("SELECT saldo FROM users WHERE id = ?");
        $stmtSaldo->execute([$user_id]);
        $user_data = $stmtSaldo->fetch(PDO::FETCH_ASSOC);
        
        // Pastikan saldo tidak kosong/error
        $saldo_user = isset($user_data['saldo']) ? $user_data['saldo'] : 0;

        // --- 2. MENGHITUNG TOTAL TRANSAKSI TOP UP (Untuk UI) ---
        $stmtTask = $this->pdo->prepare("SELECT COUNT(*) as total_sukses FROM tasks WHERE user_id = ? AND status = 'approved'");
        $stmtTask->execute([$user_id]);
        $task_data = $stmtTask->fetch(PDO::FETCH_ASSOC);
        
        $total_transaksi = $task_data['total_sukses'];

        // Memanggil tampilan halaman profile
        require_once __DIR__ . '/../views/profile.php';
    }
}
?>