<?php
class TaskModel
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Fungsi untuk User menyimpan nota
    public function uploadNota($user_id, $file_nota)
    {
        $stmt = $this->pdo->prepare("INSERT INTO tasks (user_id, file_nota, status) VALUES (?, ?, 'pending')");
        return $stmt->execute([$user_id, $file_nota]);
    }

    // Fungsi untuk Admin mengambil semua data task pending
    public function getPendingTasks()
    {
        $stmt = $this->pdo->prepare("
            SELECT tasks.*, users.name, users.ewallet_bank, users.ewallet_number 
            FROM tasks 
            JOIN users ON tasks.user_id = users.id 
            WHERE tasks.status = 'pending'
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fungsi untuk update status task
    public function updateStatus($task_id, $status)
    {
        $stmt = $this->pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $task_id]);
    }

    public function getTotalDanaCair()
    {
        // Menghitung total nominal dari task yang sudah disetujui admin
        // Misal setiap task rewardnya 15000
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total_sukses FROM tasks WHERE status = 'approved'");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $reward_per_task = 15000;
        return $result['total_sukses'] * $reward_per_task;
    }

    public function tambahSaldoUser($task_id, $nominal_bersih) {
        // 1. Cari tahu siapa pemilik task ini
        $stmt = $this->pdo->prepare("SELECT user_id FROM tasks WHERE id = ?");
        $stmt->execute([$task_id]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($task) {
            $user_id = $task['user_id'];
            // 2. Tambahkan nominal bersih ke dompet user tersebut
            $stmtUpdate = $this->pdo->prepare("UPDATE users SET saldo = saldo + ? WHERE id = ?");
            return $stmtUpdate->execute([$nominal_bersih, $user_id]);
        }
        return false;
    }

}
?>