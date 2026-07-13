<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BT06 - Sửa Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:640px">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="../bt03_danh_sach/index.php">Danh sách</a></li>
            <li class="breadcrumb-item active">BT06 - Sửa</li>
        </ol>
    </nav>

    <?php
    // Bài tập 06: Cập nhật thông tin sinh viên – Prepared Statement
    require '../shared/connect.php';
    session_start();

    $student = null;
    $errors = [];

    // Lấy dữ liệu sinh viên cũ theo id
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$student) {
        echo '<div class="alert alert-danger">Không tìm thấy sinh viên!</div>';
        echo '<a href="../bt03_danh_sach/index.php" class="btn btn-secondary">← Quay lại danh sách</a>';
        exit;
    }

    // Xử lý cập nhật khi submit form
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $id = (int)($_POST['id'] ?? 0);

        if ($name === '') $errors['name'] = 'Vui lòng nhập họ tên.';
        if ($email === '') $errors['email'] = 'Vui lòng nhập email.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors['email'] = 'Email không đúng định dạng.';

        if (empty($errors)) {
            // Kiểm tra email trùng (trừ email hiện tại của sv này)
            $check = $conn->prepare("SELECT id FROM students WHERE email = ? AND id != ?");
            $check->execute([$email, $id]);
            if ($check->fetch()) {
                $errors['email'] = 'Email này đã tồn tại trong hệ thống.';
            }
        }

        if (empty($errors)) {
            $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, phone = ? WHERE id = ?");
            $stmt->execute([$name, $email, $phone, $id]);
            
            $_SESSION['flash'] = 'Cập nhật sinh viên "' . $name . '" thành công!';
            header("Location: ../bt03_danh_sach/index.php");
            exit;
        } else {
             // Giữ lại dữ liệu vừa nhập nếu có lỗi
             $student['name'] = $name;
             $student['email'] = $email;
             $student['phone'] = $phone;
        }
    }
    ?>

    <h2>Sửa Thông tin Sinh viên</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" novalidate>
        <input type="hidden" name="id" value="<?= $student['id'] ?>">

        <div class="mb-3">
            <label for="name" class="form-label">Họ tên <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars($student['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                   value="<?= htmlspecialchars($student['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">SĐT</label>
            <input type="text" id="phone" name="phone" class="form-control"
                   value="<?= htmlspecialchars($student['phone']) ?>">
        </div>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning">💾 Cập nhật</button>
            <a href="../bt03_danh_sach/index.php" class="btn btn-secondary">← Hủy</a>
        </div>
    </form>
</body>
</html>
