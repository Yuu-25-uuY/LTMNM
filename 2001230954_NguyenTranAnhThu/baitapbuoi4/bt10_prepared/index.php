<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BT10 - Prepared Statement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:860px">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active">BT10 - Prepared Statement</li>
        </ol>
    </nav>

    <h2>Bài tập 10: Tầm quan trọng của Prepared Statement</h2>
    <p class="text-muted mb-4">Mô phỏng sự khác biệt giữa Query thông thường (dễ bị SQL Injection) và Prepared Statement.</p>

    <div class="row">
        <!-- Ví dụ Query thông thường -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-danger">
                <div class="card-header bg-danger text-white fw-bold">1. Query nối chuỗi (Không an toàn)</div>
                <div class="card-body">
                    <p class="small">Kẻ gian nhập: <code>' OR 1=1 -- </code></p>
                    <pre class="bg-light p-2 small border"><code>$id = "' OR 1=1 -- ";
$sql = "SELECT * FROM students WHERE id = $id";
$conn->query($sql); // Trả về TẤT CẢ dữ liệu</code></pre>
                    <div class="alert alert-danger mt-3 mb-0">⚠️ Có nguy cơ lộ lọt toàn bộ dữ liệu (SQL Injection).</div>
                </div>
            </div>
        </div>

        <!-- Ví dụ Prepared Statement -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-success">
                <div class="card-header bg-success text-white fw-bold">2. Prepared Statement (An toàn)</div>
                <div class="card-body">
                    <p class="small">Kẻ gian nhập: <code>' OR 1=1 -- </code></p>
                    <pre class="bg-light p-2 small border"><code>$id = "' OR 1=1 -- ";
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]); // Sẽ tìm user có id đúng bằng chuỗi kia</code></pre>
                    <div class="alert alert-success mt-3 mb-0">✅ An toàn tuyệt đối, chuỗi nhập vào được coi là giá trị (value), không phải lệnh SQL.</div>
                </div>
            </div>
        </div>
    </div>

    <a href="../bt04_them/index.php" class="btn btn-outline-primary">Xem form thêm (có sử dụng Prepared)</a>
    <a href="../index.php" class="btn btn-secondary ms-2">← Quay lại trang chủ</a>
</body>
</html>
