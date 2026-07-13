<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BT09 - Tìm kiếm sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4" style="max-width:960px">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active">BT09 - Tìm kiếm</li>
        </ol>
    </nav>

    <?php
    // Bài tập 09: Tìm kiếm sinh viên theo tên
    require '../shared/connect.php';

    $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
    $students = [];

    if ($keyword !== '') {
        $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE :kw ORDER BY id ASC");
        $stmt->execute([':kw' => "%$keyword%"]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $students = $conn->query("SELECT * FROM students ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    }
    ?>

    <h2>Tìm kiếm Sinh viên</h2>

    <form method="get" class="row mb-4">
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>"
                       class="form-control" placeholder="Nhập tên sinh viên cần tìm...">
                <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                <?php if ($keyword !== ''): ?>
                    <a href="index.php" class="btn btn-outline-secondary">Xóa</a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr><th>ID</th><th>Họ và tên</th><th>Email</th><th>SĐT</th></tr>
        </thead>
        <tbody>
            <?php if ($students): ?>
                <?php foreach ($students as $row): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td>
                            <?php 
                                // Highlight từ khóa
                                if ($keyword !== '') {
                                    echo preg_replace('/(' . preg_quote($keyword, '/') . ')/i', '<mark>\1</mark>', htmlspecialchars($row['name']));
                                } else {
                                    echo htmlspecialchars($row['name']);
                                }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center text-muted">Không tìm thấy sinh viên nào phù hợp</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="../index.php" class="btn btn-secondary">← Quay lại trang chủ</a>
</body>
</html>
