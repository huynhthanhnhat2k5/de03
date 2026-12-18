<?php
require_once __DIR__ . '/config/db.php';

$users = [];
$error = null;
$message = null;

try {
    $pdo = getDbConnection();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        if ($name === '') {
            $error = 'Vui lòng nhập tên user.';
        } else {
            $insertStmt = $pdo->prepare("INSERT INTO `user` (name) VALUES (:name)");
            $insertStmt->execute([':name' => $name]);
            header('Location: index.php?added=1');
            exit;
        }
    }

    if (isset($_GET['added']) && $_GET['added'] === '1') {
        $message = 'Đã thêm user mới thành công!';
    }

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
    <h1>Xin chào</h1>
    <title>Đề 04 - Quản lý User (PHP + MySQL)</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 760px; margin: 36px auto; padding: 0 16px; background: #f4f6f9; color: #222; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; color: #1565c0; }
        .meta { background: #e3f2fd; padding: 10px 14px; border-radius: 6px; margin-bottom: 18px; font-size: 14px; }
        .error { background: #ffebee; color: #c62828; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; }
        .success { background: #e8f5e9; color: #2e7d32; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; }
        .add-form { display: flex; gap: 10px; margin-bottom: 20px; }
        .add-form input[type="text"] { flex: 1; padding: 10px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 15px; }
        .add-form button { padding: 10px 18px; background: #1565c0; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; }
        .add-form button:hover { background: #0d47a1; }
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
    <?php if ($message): ?>
        <div class="success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php" class="add-form">
        <input type="text" name="name" placeholder="Nhập tên user mới..." required />
        <button type="submit">Thêm User</button>
    </form>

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
