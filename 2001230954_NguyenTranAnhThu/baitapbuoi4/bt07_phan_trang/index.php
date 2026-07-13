<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BT07 - Phân trang & Tìm kiếm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:960px">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active">BT07 - Phân trang & Tìm kiếm</li>
        </ol>
    </nav>

    <?php
    require '../shared/connect.php';

    $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
    $limit   = 5;
    $page    = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset  = ($page - 1) * $limit;

    // Đếm tổng bản ghi
    $stmtCount = $conn->prepare("SELECT COUNT(*) FROM students WHERE name LIKE :keyword");
    $stmtCount->execute([':keyword' => "%$keyword%"]);
    $totalRecords = $stmtCount->fetchColumn();
    $totalPages   = max(1, (int)ceil($totalRecords / $limit));

    // Lấy dữ liệu phân trang
    $stmt = $conn->prepare(
        "SELECT * FROM students WHERE name LIKE :keyword ORDER BY id DESC LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
    $stmt->bindValue(':limit',   $limit,  PDO::PARAM_INT);
    $stmt->bindValue(':offset',  $offset, PDO::PARAM_INT);
    $stmt->execute();
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <h2>Phân trang & Tìm kiếm Sinh viên</h2>

    <!-- Form tìm kiếm -->
    <form method="get" class="row mb-3">
        <div class="col-md-5">
            <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>"
                   class="form-control" placeholder="Nhập tên sinh viên cần tìm...">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <a href="index.php" class="btn btn-outline-secondary ms-1">Xóa lọc</a>
        </div>
    </form>

    <!-- Bảng dữ liệu -->
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr><th>#</th><th>Họ và tên</th><th>Email</th><th>SĐT</th></tr>
        </thead>
        <tbody>
            <?php if ($students): ?>
                <?php foreach ($students as $i => $row): ?>
                    <tr>
                        <td><?= $offset + $i + 1 ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Không tìm thấy dữ liệu</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Phân trang -->
    <?php if ($totalPages > 1): ?>
    <nav>
        <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=1">Đầu</a></li>
                <li class="page-item"><a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $page - 1 ?>">Trước</a></li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
                <li class="page-item"><a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $page + 1 ?>">Sau</a></li>
                <li class="page-item"><a class="page-link" href="?keyword=<?= urlencode($keyword) ?>&page=<?= $totalPages ?>">Cuối</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>
    
    <p class="text-muted small text-center">Hiển thị <?= count($students) ?>/<?= $totalRecords ?> bản ghi<?= $keyword ? " | Tìm: \"$keyword\"" : '' ?></p>

    <a href="../index.php" class="btn btn-secondary">← Quay lại trang chủ</a>
</body>
</html>
