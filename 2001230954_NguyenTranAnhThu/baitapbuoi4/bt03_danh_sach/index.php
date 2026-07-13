<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BT03 – Danh sách Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:960px">

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
        <li class="breadcrumb-item active">BT03 – Danh sách sinh viên</li>
    </ol>
</nav>

<?php
// BT03: Hiển thị danh sách sinh viên bằng PDO query()
require '../shared/connect.php';

// Thông báo sau khi thêm / sửa / xóa (từ session flash)
session_start();
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Danh sách Sinh viên</h2>
    <a href="../bt04_them/index.php" class="btn btn-success">+ Thêm sinh viên</a>
</div>

<?php if ($flash): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($flash) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php
// SELECT toàn bộ sinh viên, sắp xếp theo id tăng dần
$stmt     = $conn->query("SELECT * FROM students ORDER BY id ASC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Họ và tên</th>
            <th>Email</th>
            <th>SĐT</th>
            <th class="text-center">Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($students): ?>
            <?php foreach ($students as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td class="text-center">
                    <a href="../bt06_sua/index.php?id=<?= $row['id'] ?>"
                       class="btn btn-warning btn-sm">Sửa</a>
                    <a href="../bt05_xoa/index.php?id=<?= $row['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Bạn có chắc muốn xóa sinh viên \"<?= addslashes(htmlspecialchars($row['name'])) ?>\"?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center text-muted py-4">Chưa có sinh viên nào. <a href="../bt04_them/index.php">Thêm ngay →</a></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<p class="text-muted small">Tổng: <strong><?= count($students) ?></strong> sinh viên</p>
<a href="../index.php" class="btn btn-secondary">← Quay lại trang chủ</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
