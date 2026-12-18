<?php
require_once __DIR__ . '/config/db.php';

$users = [];
$error = null;

try {
    $pdo = getDbConnection();
    $stmt = $pdo->query("SELECT id, name FROM `user` ORDER BY id ASC");
    $users = $stmt->fetchAll();
} catch (Throwable $e) {
    $error = 'Lỗi kết nối cơ sở dữ liệu: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đề 04 - Quản lý User (PHP + MySQL)</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 760px; margin: 36px auto; padding: 0 16px; background: #f4f6f9; color: #222; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; color: #1565c0; }
        .meta { background: #e3f2fd; padding: 10px 14px; border-radius: 6px; margin-bottom: 18px; font-size: 14px; }
        .error { background: #ffebee; color: #c62828; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 10px 12px; text-align: left; }
        th { background: #1565c0; color: #fff; }
        tr:nth-child(even) { background: #fafafa; }
    </style>
</head>
<body>
<div class="card">
    <h1>Đề 04 - Quản lý User</h1>
    <div class="meta">
        <strong>Sinh viên:</strong> Huỳnh Thanh Nhất (DH52301411 - D23_TH07) |
        <strong>PHP:</strong> <?php echo htmlspecialchars(phpversion()); ?>
    </div>

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <h2>Danh sách User (<?php echo count($users); ?>)</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 80px;">ID</th>
                <th>Tên User</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="2">Chưa có user nào.</td></tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string)$u['id']); ?></td>
                    <td><?php echo htmlspecialchars($u['name']); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
