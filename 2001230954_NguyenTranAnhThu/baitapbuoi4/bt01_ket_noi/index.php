<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BT01 – Kết nối CSDL bằng PDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:860px">

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
        <li class="breadcrumb-item active">BT01 – Kết nối PDO</li>
    </ol>
</nav>

<h2 class="mb-1">Bài tập 01: Kết nối CSDL bằng PDO</h2>
<p class="text-muted mb-4">Viết chương trình PHP kết nối tới CSDL <code>labdb</code> trên MySQL và hiển thị thông báo kết quả.</p>

<?php
// BT01: Thực hiện kết nối PDO
require '../shared/connect.php';   // $conn được tạo ở đây
echo '<div class="alert alert-success">✅ Kết nối CSDL <strong>labdb</strong> thành công!</div>';
?>

<h5 class="mt-4">Mã nguồn kết nối:</h5>
<pre class="bg-light border rounded p-3 fs-6"><code><?php
echo htmlspecialchars(
'<?php
$dsn      = "mysql:host=localhost;dbname=labdb;charset=utf8mb4";
$username = "root";
$password = "";

try {
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối thành công!";
} catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
}
?>');
?></code></pre>

<div class="card mt-3">
    <div class="card-header fw-bold">Giải thích</div>
    <div class="card-body">
        <ul class="mb-0">
            <li><strong>PDO</strong> (PHP Data Objects): lớp PHP hỗ trợ kết nối nhiều loại CSDL khác nhau.</li>
            <li><strong>DSN</strong> – Data Source Name: chuỗi mô tả loại DB, host, tên DB và charset.</li>
            <li><strong><code>ATTR_ERRMODE = ERRMODE_EXCEPTION</code></strong>: bật chế độ báo lỗi bằng Exception để dễ xử lý.</li>
            <li><strong><code>try/catch</code></strong>: bắt lỗi kết nối và hiển thị thông báo rõ ràng.</li>
        </ul>
    </div>
</div>

<a href="../index.php" class="btn btn-secondary mt-4">← Quay lại trang chủ</a>
</body>
</html>
