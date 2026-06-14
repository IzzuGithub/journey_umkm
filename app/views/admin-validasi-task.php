<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Validasi Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="mb-4">Daftar Nota Menunggu Validasi</h2>
        <a href="/umkm/admin" class="btn btn-secondary mb-3">Kembali ke Dashboard Admin</a>
        
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama User</th>
                            <th>E-Wallet Tujuan</th>
                            <th>Foto Nota</th>
                            <th>Aksi (Trigger Transfer)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($pendingTasks)): ?>
                            <?php foreach($pendingTasks as $task): ?>
                            <tr>
                                <td><?= $task['id'] ?></td>
                                <td><?= htmlspecialchars($task['name']) ?></td>
                                <td><?= $task['ewallet_bank'] ?> - <?= $task['ewallet_number'] ?></td>
                                <td>
                                    <a href="/umkm/assets/uploads/<?= $task['file_nota'] ?>" target="_blank" class="btn btn-sm btn-info">Lihat Nota</a>
                                </td>
                                <td>
                                    <a href="/umkm/task/approve/<?= $task['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Validasi nota ini & cairkan saldo?');">
                                        Validasi & Cairkan Dana
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center">Belum ada nota yang harus divalidasi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>