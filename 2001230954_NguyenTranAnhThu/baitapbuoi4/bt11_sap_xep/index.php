<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BT11 - Sắp xếp dữ liệu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .sort-link { text-decoration: none; color: inherit; display: block; }
        .sort-link:hover { color: #f8f9fa; text-decoration: underline; }
    </style>
</head>
<body class="container mt-4" style="max-width:960px">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">Trang chủ</a></li>
            <li class="breadcrumb-item active">BT11 - Sắp xếp</li>
        </ol>
    </nav>

    <?php
    require '../shared/connect.php';

    // 1. Lấy cột cần sắp xếp (id, name, email). Mặc định là id
    $sort = isset($_GET['sort']) && in_array($_GET['sort'], ['id', 'name', 'email']) ? $_GET['sort'] : 'id';
    
    // 2. Lấy chiều sắp xếp (asc, desc). Mặc định là asc (tăng dần)
    $dir  = isset($_GET['dir']) && strtolower($_GET['dir']) === 'desc' ? 'desc' : 'asc';

    // Hàm tạo link có mũi tên cho từng cột
    function createSortHeader($columnName, $label, $currentSort, $currentDir) {
        // Nếu đang ở cột này thì bấm vào sẽ đảo chiều, còn nếu bấm cột khác thì mặc định là asc
        $nextDir = ($currentSort === $columnName && $currentDir === 'asc') ? 'desc' : 'asc';
        
        $icon = ''; // Biểu tượng mũi tên
        if ($currentSort === $columnName) {
            $icon = $currentDir === 'asc' 
                ? '<i class="bi bi-arrow-up text-warning fw-bold fs-5 ms-1"></i>' 
                : '<i class="bi bi-arrow-down text-warning fw-bold fs-5 ms-1"></i>';
        } else {
            // Mũi tên xám mờ nếu không được chọn
            $icon = '<i class="bi bi-arrow-down-up text-secondary opacity-50 ms-1" style="font-size:0.8rem"></i>';
        }

        return "<a href=\"?sort={$columnName}&dir={$nextDir}\" class=\"sort-link text-white\">{$label} {$icon}</a>";
    }

    // Thực thi câu query
    $sql = "SELECT * FROM students ORDER BY {$sort} {$dir}";
    $students = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <h2>Bài tập 11: Sắp xếp Sinh viên</h2>
    <p class="text-muted mb-4">Click trực tiếp vào các tiêu đề cột (ID, Họ và tên, Email) để thay đổi chiều mũi tên <strong>Tăng (▲) / Giảm (▼)</strong>.</p>

    <!-- Các nút tắt hỗ trợ chuyển nhanh -->
    <div class="mb-3">
        <span class="me-2 fw-bold">Sắp xếp nhanh:</span>
        <a href="?sort=id&dir=asc" class="btn btn-sm btn-outline-primary <?= $sort === 'id' ? 'active' : '' ?>">Theo ID</a>
        <a href="?sort=name&dir=asc" class="btn btn-sm btn-outline-success <?= $sort === 'name' ? 'active' : '' ?>">Theo Tên</a>
        <a href="?sort=email&dir=asc" class="btn btn-sm btn-outline-warning text-dark <?= $sort === 'email' ? 'active' : '' ?>">Theo Email</a>
    </div>

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th style="width: 15%"><?= createSortHeader('id', 'ID', $sort, $dir) ?></th>
                <th style="width: 35%"><?= createSortHeader('name', 'Họ và tên', $sort, $dir) ?></th>
                <th style="width: 30%"><?= createSortHeader('email', 'Email', $sort, $dir) ?></th>
                <th style="width: 20%">SĐT (Không sắp xếp)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $row): ?>
                <tr>
                    <td class="<?= $sort==='id' ? 'fw-bold bg-light' : '' ?>"><?= $row['id'] ?></td>
                    <td class="<?= $sort==='name' ? 'fw-bold bg-light' : '' ?>"><?= htmlspecialchars($row['name']) ?></td>
                    <td class="<?= $sort==='email' ? 'fw-bold bg-light' : '' ?>"><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="../index.php" class="btn btn-secondary mt-2">← Quay lại trang chủ</a>
</body>
</html>
