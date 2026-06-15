<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/TaskModel.php';

class TaskController extends Controller {
    private $taskModel;

    // API Key Development Xendit Anda (Tambahkan titik dua ':' di akhir key untuk Basic Auth)
    private $xendit_api_key = 'xnd_development_M0bp9qSiIuNdBiydd65iIs9XIBbBECZtzLTHSvImPP29IelQ9wj8lEbSU05OS';

    public function __construct($pdo) {
        parent::__construct($pdo);
        if (empty($_SESSION['user_id'])) {
            header("Location: /umkm/");
            exit();
        }
        $this->taskModel = new TaskModel($pdo);
    }

    // Menampilkan halaman Task User
    public function index() {
        require_once __DIR__ . '/../views/task.php';
    }

    // --- FUNGSI USER: UPLOAD NOTA ---
    public function upload() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['nota'])) {
            $user_id = $_SESSION['user_id'];
            
            // Proses Upload File Sederhana
            $target_dir = __DIR__ . '/../../assets/uploads/';
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true); // Buat folder jika belum ada
            
            $file_name = time() . '_' . basename($_FILES["nota"]["name"]);
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($_FILES["nota"]["tmp_name"], $target_file)) {
                $this->taskModel->uploadNota($user_id, $file_name);
                echo "<script>alert('Nota berhasil diupload. Menunggu validasi admin!'); window.location.href='/umkm/task';</script>";
            } else {
                echo "<script>alert('Gagal mengunggah file.'); window.location.href='/umkm/task';</script>";
            }
        }
    }

    // --- FUNGSI ADMIN: HALAMAN VALIDASI ---
    public function validasi() {
        if ($_SESSION['role'] !== 'admin') {
            include __DIR__ . '/../views/akses-ditolak.php';
            exit();
        }
        $pendingTasks = $this->taskModel->getPendingTasks();
        require_once __DIR__ . '/../views/admin-validasi-task.php';
    }

    // --- FUNGSI ADMIN: APPROVE & TRANSFER VIA XENDIT ---
    public function approve($task_id) {
        if ($_SESSION['role'] !== 'admin') exit('Akses Ditolak');

        // 1. Ambil data task (Di sistem aslinya, ambil nomor HP & nominal dari DB)
        // Sebagai contoh kita hardcode nominal dan ambil no HP dummy (misal 081234567890)
        $nominal_reward = 74677; 
        $ewallet_bank = 'DANA'; // Bisa 'GOPAY', 'OVO', 'SHOPEEPAY'
        $ewallet_number = '081234567890'; // Nanti ganti dengan $user['ewallet_number']
        $nama_penerima = "User Journey UMKM";

        // 2. Data untuk dikirim ke Xendit Disbursement API
        $data_transfer = [
            'external_id' => 'REWARD_TASK_' . $task_id . '_' . time(), // ID Unik Transaksi
            'amount' => $nominal_reward,
            'bank_code' => $ewallet_bank,
            'account_holder_name' => $nama_penerima,
            'account_number' => $ewallet_number,
            'description' => 'Reward Upload Nota UMKM'
        ];

        // 3. Eksekusi cURL ke Xendit
        $ch = curl_init('https://api.xendit.co/disbursements');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_transfer));
        curl_setopt($ch, CURLOPT_USERPWD, $this->xendit_api_key); 
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        // --- TAMBAHKAN 2 BARIS INI KHUSUS UNTUK XAMPP LOKAL ---
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        // ------------------------------------------------------

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);

        // 4. Cek Jika Xendit Menerima Request (Status PENDING/COMPLETED)
        if ($http_code == 200 && isset($result['status'])) {
            // Berhasil dibuat, update status DB jadi Approved
            $this->taskModel->updateStatus($task_id, 'approved');
            echo "<script>alert('Task Divalidasi! Dana sedang dikirim via Xendit.'); window.location.href='/umkm/task/validasi';</script>";
        } else {
            // Gagal integrasi
            $error_msg = isset($result['message']) ? $result['message'] : 'Kesalahan Sistem Xendit';
            echo "<script>alert('Gagal transfer: " . $error_msg . "'); window.location.href='/umkm/task/validasi';</script>";
        }
    }
}
?>