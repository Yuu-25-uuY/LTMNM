<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BT08 - Ngày sinh Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:960px">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active">BT08 - Ngày sinh</li>
        </ol>
    </nav>

    <?php
    // Bài tập 08: Thêm cột birthday và cập nhật dữ liệu
    require '../shared/connect.php';

    $message = '';
    $messageType = '';

    // Kiểm tra cột birthday tồn tại chưa, nếu chưa thì tạo
    $cols = $conn->query("SHOW COLUMNS FROM students LIKE 'birthday'")->rowCount();
    if ($cols === 0) {
        $conn->exec("ALTER TABLE students ADD COLUMN birthday DATE NULL AFTER phone");
    }

    // Xử lý cập nhật ngày sinh
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
        $stmt = $conn->prepare("UPDATE students SET birthday = ? WHERE id = ?");
        $stmt->execute([$_POST['birthday'], (int)$_POST['id']]);
        $message     = "Cập nhật ngày sinh thành công!";
        $messageType = 'success';
    }

    $students = $conn->query("SELECT * FROM students ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <h2>Bài tập 08 – Quản lý Ngày sinh Sinh viên</h2>
    <p class="text-muted">Thêm cột <code>birthday DATE</code> vào bảng students và cho phép cập nhật.</p>

    <?php if ($message): ?>
        <div class="alert alert-<?= $messageType ?>"><?= $message ?></div>
    <?php endif; ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Họ tên</th><th>Email</th><th>Ngày sinh hiện tại</th><th>Cập nhật ngày sinh</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= !empty($row['birthday']) ? date('d/m/Y', strtotime($row['birthday'])) : '<em class="text-muted">Chưa có</em>' ?></td>
                    <td>
                        <form method="post" class="d-flex gap-2">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="date" name="birthday" class="form-control form-control-sm"
                                   value="<?= $row['birthday'] ?? '' ?>" required>
                            <button type="submit" class="btn btn-sm btn-primary">Lưu</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="add_birthday.sql" class="btn btn-outline-secondary me-2">📄 Xem SQL</a>
    <a href="../index.php" class="btn btn-secondary">← Quay lại trang chủ</a>
</body>
</html>
