<?php
require 'shared/connect.php';
session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    $_SESSION['flash'] = 'Sinh viên không tồn tại!';
    $_SESSION['flash_type'] = 'danger';
    header("Location: he_thong_tong_hop.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || $email === '') {
        $error = 'Vui lòng nhập đủ Họ tên và Email!';
    } else {
        $check = $conn->prepare("SELECT id FROM students WHERE email = ? AND id != ?");
        $check->execute([$email, $id]);
        if ($check->fetch()) {
            $error = 'Email đã tồn tại!';
        } else {
            $update = $conn->prepare("UPDATE students SET name=?, email=?, phone=? WHERE id=?");
            $update->execute([$name, $email, $phone, $id]);
            $_SESSION['flash'] = 'Cập nhật thành công!';
            $_SESSION['flash_type'] = 'success';
            header("Location: he_thong_tong_hop.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa thông tin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5" style="max-width: 600px;">
    <h2>Sửa Sinh Viên</h2>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Họ tên</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? $student['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? $student['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label>SĐT</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? $student['phone']) ?>">
        </div>
        <button type="submit" class="btn btn-warning">Cập nhật</button>
        <a href="he_thong_tong_hop.php" class="btn btn-secondary">Hủy</a>
    </form>
</body>
</html>
