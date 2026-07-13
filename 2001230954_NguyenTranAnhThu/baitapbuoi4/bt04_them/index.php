<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BT04 – Thêm Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:640px">

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="../bt03_danh_sach/index.php">Danh sách</a></li>
        <li class="breadcrumb-item active">BT04 – Thêm sinh viên</li>
    </ol>
</nav>

<h2 class="mb-4">Thêm Sinh viên Mới</h2>

<?php
// BT04: Thêm sinh viên bằng Form + PDO Prepared Statement
require '../shared/connect.php';
session_start();

$errors = [];
$old    = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']  = trim($_POST['name']  ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $old['phone'] = trim($_POST['phone'] ?? '');

    // Validate
    if ($old['name'] === '')  $errors['name']  = 'Vui lòng nhập họ tên.';
    if ($old['email'] === '') $errors['email'] = 'Vui lòng nhập email.';
    elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))
        $errors['email'] = 'Email không đúng định dạng.';

    if (empty($errors)) {
        // Kiểm tra email trùng
        $check = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $check->execute([$old['email']]);
        if ($check->fetch()) {
            $errors['email'] = 'Email này đã tồn tại trong hệ thống.';
        }
    }

    if (empty($errors)) {
        // Prepared Statement – chống SQL Injection
        $stmt = $conn->prepare("INSERT INTO students (name, email, phone) VALUES (?, ?, ?)");
        $stmt->execute([$old['name'], $old['email'], $old['phone']]);

        $_SESSION['flash'] = 'Thêm sinh viên "' . $old['name'] . '" thành công!';
        header('Location: ../bt03_danh_sach/index.php');
        exit;
    }
}
?>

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
    <div class="mb-3">
        <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name"
               class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
               value="<?= htmlspecialchars($old['name']) ?>" required autofocus>
        <?php if (isset($errors['name'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email"
               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
               value="<?= htmlspecialchars($old['email']) ?>" required>
        <?php if (isset($errors['email'])): ?>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Số điện thoại</label>
        <input type="text" id="phone" name="phone"
               class="form-control"
               value="<?= htmlspecialchars($old['phone']) ?>"
               placeholder="VD: 0912345678">
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">💾 Thêm sinh viên</button>
        <a href="../bt03_danh_sach/index.php" class="btn btn-secondary">← Hủy</a>
    </div>
</form>

<div class="card mt-4">
    <div class="card-header fw-bold">Giải thích – Prepared Statement</div>
    <div class="card-body">
        <pre class="bg-light border rounded p-2 fs-6 mb-0"><code><?php echo htmlspecialchars(
'$stmt = $conn->prepare(
    "INSERT INTO students (name, email, phone) VALUES (?, ?, ?)"
);
$stmt->execute([$name, $email, $phone]);');
?></code></pre>
        <p class="mt-2 mb-0 small text-muted"><code>prepare()</code> giúp chống SQL Injection bằng cách tách biệt câu lệnh SQL và dữ liệu người dùng.</p>
    </div>
</div>
</body>
</html>
