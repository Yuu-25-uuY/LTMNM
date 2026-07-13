<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BT02 – Tạo bảng & Dữ liệu mẫu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:860px">

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
        <li class="breadcrumb-item active">BT02 – Tạo bảng</li>
    </ol>
</nav>

<h2 class="mb-1">Bài tập 02: Tạo bảng & Thêm dữ liệu mẫu</h2>
<p class="text-muted mb-4">Tạo bảng <code>students</code> với các cột id, name, email, phone và thêm dữ liệu mẫu.</p>

<?php
require '../shared/connect.php';

// Kiểm tra bảng đã tồn tại chưa
$tableExists = $conn->query("SHOW TABLES LIKE 'students'")->rowCount() > 0;

if ($tableExists) {
    $count = $conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
    echo "<div class='alert alert-success'>✅ Bảng <strong>students</strong> đã tồn tại trong CSDL <strong>labdb</strong>. Hiện có <strong>$count</strong> bản ghi.</div>";

    // Hiển thị cấu trúc bảng
    $cols = $conn->query("DESCRIBE students")->fetchAll();
?>
    <h5>Cấu trúc bảng <code>students</code>:</h5>
    <table class="table table-bordered table-sm w-auto">
        <thead class="table-dark"><tr><th>Cột</th><th>Kiểu</th><th>Null</th><th>Khóa</th><th>Mặc định</th></tr></thead>
        <tbody>
            <?php foreach ($cols as $col): ?>
            <tr>
                <td><code><?= htmlspecialchars($col['Field']) ?></code></td>
                <td><?= htmlspecialchars($col['Type']) ?></td>
                <td><?= $col['Null'] ?></td>
                <td><?= $col['Key'] ?></td>
                <td><?= $col['Default'] ?? 'NULL' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php
} else {
    echo "<div class='alert alert-warning'>⚠️ Bảng <strong>students</strong> chưa tồn tại. Hãy chạy file <code>setup.sql</code> trong phpMyAdmin.</div>";
}
?>

<h5 class="mt-4">SQL tạo bảng và thêm dữ liệu:</h5>
<pre class="bg-light border rounded p-3 fs-6"><code><?php echo htmlspecialchars(
'CREATE TABLE students (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20)
);

INSERT INTO students (name, email, phone) VALUES
(\'Nguyen Van A\', \'a@example.com\', \'0123456789\'),
(\'Tran Thi B\',   \'b@example.com\', \'0987654321\');'
); ?></code></pre>

<div class="card mt-3">
    <div class="card-header fw-bold">Giải thích</div>
    <div class="card-body">
        <ul class="mb-0">
            <li><strong>AUTO_INCREMENT</strong>: tự động tăng ID khi thêm bản ghi mới.</li>
            <li><strong>NOT NULL</strong>: bắt buộc phải nhập giá trị cho cột name.</li>
            <li><strong>UNIQUE</strong>: đảm bảo email không bị trùng lặp.</li>
        </ul>
    </div>
</div>

<div class="mt-4">
    <a href="setup.sql" class="btn btn-outline-primary me-2">📄 Tải file setup.sql</a>
    <a href="../index.php" class="btn btn-secondary">← Quay lại trang chủ</a>
</div>
</body>
</html>
