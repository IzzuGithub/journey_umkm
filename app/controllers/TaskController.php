<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/TaskModel.php';

class TaskController extends Controller {
    private $taskModel;

    // API Key Development Xendit Anda
    private $xendit_api_key = 'xnd_development_M0bp9qSiIuNdBiydd65iIs9XIBbBECZtzLTHSvImPP29IelQ9wj8lEbSU05OS:';

    public function __construct($pdo) {
        parent::__construct($pdo);
        if (empty($_SESSION['user_id'])) {
            header("Location: /umkm/");
            exit();
        }
        $this->taskModel = new TaskModel($pdo);
    }

    public function index() {
        require_once __DIR__ . '/../views/task.php';
    }

    public function upload() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['nota'])) {
            $user_id = $_SESSION['user_id'];
            $target_dir = __DIR__ . '/../../assets/uploads/';
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            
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

    public function validasi() {
        if ($_SESSION['role'] !== 'admin') {
            include __DIR__ . '/../views/akses-ditolak.php';
            exit();
        }
        $pendingTasks = $this->taskModel->getPendingTasks();
        require_once __DIR__ . '/../views/admin-validasi-task.php';
    }

    // --- FUNGSI UTAMA: APPROVE ---
    public function approve($task_id) {
        if ($_SESSION['role'] !== 'admin') exit('Akses Ditolak');

        $nominal_topup = isset($_POST['nominal_reward']) ? (int)$_POST['nominal_reward'] : 0;

        if ($nominal_topup < 10000) {
            echo "<script>alert('Gagal: Minimal reward adalah Rp 10.000'); window.history.back();</script>";
            return;
        }

        $timestamp = time();
        $ext_id_bca = 'TOPUP_BCA_' . $task_id . '_' . $timestamp;
        $ext_id_bri = 'TOPUP_BRI_' . $task_id . '_' . $timestamp;

        // PANGGIL FUNGSI PEMBANTU YANG TADI HILANG
        $va_bca = $this->createXenditVA($ext_id_bca, 'BCA', $nominal_topup);
        $va_bri = $this->createXenditVA($ext_id_bri, 'BRI', $nominal_topup);

        if ($va_bca && $va_bri) {
            $this->taskModel->updateStatus($task_id, 'approved');
            $amount = $nominal_topup;
            
            // Simpan ke variabel untuk digunakan di view
            $va_bca_number = $va_bca;
            $va_bri_number = $va_bri;
            

            require_once __DIR__ . '/../views/pembayaran-custom.php';
        } else {
            echo "<script>alert('Gagal membuat Virtual Account di Xendit.'); window.location.href='/umkm/task/validasi';</script>";
        }
    }

    // --- FUNGSI PEMBANTU (Helper) ---
    private function createXenditVA($external_id, $bank_code, $amount) {
        $data_va = [
            'external_id' => $external_id,
            'bank_code' => $bank_code,
            'name' => 'Top Up Admin ' . $bank_code,
            'expected_amount' => $amount,
            'is_closed' => true 
        ];

        $ch = curl_init('https://api.xendit.co/callback_virtual_accounts');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_va));
        curl_setopt($ch, CURLOPT_USERPWD, $this->xendit_api_key); 
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);
        return ($http_code == 200 && isset($result['account_number'])) ? $result['account_number'] : false;
    }

    public function simulate($ext_id_param = null) {
        if ($_SESSION['role'] !== 'admin') exit('Akses Ditolak');

        $external_id = isset($_GET['ext_id']) ? $_GET['ext_id'] : $ext_id_param;
        $nominal_kotor = isset($_GET['amount']) ? (int)$_GET['amount'] : 0;

        if (empty($external_id) || $nominal_kotor < 10000) {
            echo "<script>alert('Gagal: Data atau Nominal tidak valid!'); window.location.href='/umkm/task/validasi';</script>";
            return;
        }

        $url = "https://api.xendit.co/callback_virtual_accounts/external_id=" . urlencode($external_id) . "/simulate_payment";
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        
        $payload = json_encode(['amount' => $nominal_kotor]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        
        curl_setopt($ch, CURLOPT_USERPWD, $this->xendit_api_key); 
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($payload)
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200 || $http_code == 201 || $http_code == 202) {
            $parts = explode('_', $external_id);
            $task_id = isset($parts[2]) ? $parts[2] : null;

            if ($task_id) {
                $fee_xendit = 4440; 
                $nominal_bersih = $nominal_kotor - $fee_xendit;
                $this->taskModel->tambahSaldoUser($task_id, $nominal_bersih);
            }

            echo "<script>alert('BOOM! Simulasi Berhasil! Saldo user bertambah.'); window.location.href='/umkm/task/validasi';</script>";
        } else {
            echo "<script>alert('Gagal API Xendit.'); window.location.href='/umkm/task/validasi';</script>";
        }
    }
}