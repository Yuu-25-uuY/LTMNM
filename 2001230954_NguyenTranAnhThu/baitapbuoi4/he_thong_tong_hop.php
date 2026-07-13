<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Quản Lý Sinh Viên Toàn Diện</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .sort-link { text-decoration: none; color: inherit; display: inline-block; }
        .sort-link:hover { color: #f8f9fa; }
    </style>
</head>
<body class="bg-light">

<?php
require 'shared/connect.php';
session_start();

// Kiểm tra cột birthday
$cols = $conn->query("SHOW COLUMNS FROM students LIKE 'birthday'")->rowCount();
if ($cols === 0) {
    $conn->exec("ALTER TABLE students ADD COLUMN birthday DATE NULL AFTER phone");
}

// 1. Nhận tham số Tìm kiếm, Sắp xếp, Phân trang
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$sort    = isset($_GET['sort']) && in_array($_GET['sort'], ['id', 'name', 'email', 'birthday']) ? $_GET['sort'] : 'id';
$dir     = isset($_GET['dir']) && strtolower($_GET['dir']) === 'desc' ? 'desc' : 'asc';
$page    = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limit   = 5;
$offset  = ($page - 1) * $limit;

// 2. Hàm tạo Header Sắp xếp (giữ nguyên keyword và page)
function createSortHeader($col, $label, $currentSort, $currentDir, $keyword) {
    $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
    $icon = '';
    if ($currentSort === $col) {
        $icon = $currentDir === 'asc' ? '<i class="bi bi-arrow-up text-warning"></i>' : '<i class="bi bi-arrow-down text-warning"></i>';
    } else {
        $icon = '<i class="bi bi-arrow-down-up text-secondary opacity-50" style="font-size:0.8rem"></i>';
    }
    $kwParam = $keyword !== '' ? "&keyword=".urlencode($keyword) : '';
    return "<a href=\"?sort={$col}&dir={$nextDir}{$kwParam}\" class=\"sort-link text-white\">{$label} {$icon}</a>";
}

// 3. Đếm tổng số để Phân trang
$countSql = "SELECT COUNT(*) FROM students";
$params = [];
if ($keyword !== '') {
    $countSql .= " WHERE name LIKE :keyword";
    $params[':keyword'] = "%$keyword%";
}
$stmtCount = $conn->prepare($countSql);
$stmtCount->execute($params);
$totalRecords = $stmtCount->fetchColumn();
$totalPages = max(1, (int)ceil($totalRecords / $limit));

// 4. Lấy dữ liệu danh sách
$sql = "SELECT * FROM students";
if ($keyword !== '') {
    $sql .= " WHERE name LIKE :keyword";
}
// Chú ý: Prepared Statement không bind được ORDER BY, nên ta ghép chuỗi an toàn vì $sort và $dir đã được filter ở trên.
$sql .= " ORDER BY {$sort} {$dir} LIMIT :limit OFFSET :offset";

$stmt = $conn->prepare($sql);
if ($keyword !== '') {
    $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4 mb-5" style="max-width: 1100px;">
    <!-- Tiêu đề -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-0"><i class="bi bi-people-fill"></i> Quản Lý Sinh Viên</h2>
            <p class="text-muted mb-0">Hệ thống tổng hợp tất cả chức năng (Tìm kiếm, Phân trang, Sắp xếp, CRUD)</p>
        </div>
        <div>
            <a href="index.php" class="btn btn-outline-secondary me-2"><i class="bi bi-grid-fill"></i> Xem 11 Bài Tập Gốc</a>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> Thêm Sinh Viên
            </button>
        </div>
    </div>

    <!-- Thông báo Flash -->
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash_type'] ?? 'info' ?> alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['flash']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash'], $_SESSION['flash_type']); ?>
    <?php endif; ?>

    <!-- Bộ lọc & Tìm kiếm -->
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <form method="get" class="row gx-2 gy-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="keyword" class="form-control" placeholder="Tìm theo tên..." value="<?= htmlspecialchars($keyword) ?>">
                    </div>
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn btn-primary px-4">Lọc</button>
                    <?php if ($keyword !== ''): ?>
                        <a href="he_thong_tong_hop.php" class="btn btn-outline-secondary">Xóa lọc</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng Dữ liệu -->
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-3"><?= createSortHeader('id', 'ID', $sort, $dir, $keyword) ?></th>
                        <th><?= createSortHeader('name', 'Họ và Tên', $sort, $dir, $keyword) ?></th>
                        <th><?= createSortHeader('email', 'Email', $sort, $dir, $keyword) ?></th>
                        <th>SĐT</th>
                        <th style="width: 180px;"><?= createSortHeader('birthday', 'Ngày Sinh', $sort, $dir, $keyword) ?></th>
                        <th class="text-center pe-3">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    <?php if ($students): ?>
                        <?php foreach ($students as $row): ?>
                            <tr>
                                <td class="ps-3 fw-bold"><?= $row['id'] ?></td>
                                <td>
                                    <?php 
                                        if ($keyword !== '') {
                                            echo preg_replace('/(' . preg_quote($keyword, '/') . ')/i', '<mark class="bg-warning px-0">\1</mark>', htmlspecialchars($row['name']));
                                        } else {
                                            echo htmlspecialchars($row['name']);
                                        }
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                <td>
                                    <!-- Form sửa ngày sinh trực tiếp -->
                                    <form method="post" action="update_birthday.php?<?= http_build_query($_GET) ?>" class="d-flex">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <input type="date" name="birthday" class="form-control form-control-sm border-secondary me-1" value="<?= $row['birthday'] ?? '' ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Lưu ngày sinh"><i class="bi bi-save"></i></button>
                                    </form>
                                </td>
                                <td class="text-center pe-3">
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa sinh viên này không?');"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">Không có dữ liệu sinh viên.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Phân trang -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php
                $queryParams = $_GET;
                // Hàm tạo link trang
                function getPageLink($p, $params) {
                    $params['page'] = $p;
                    return '?' . http_build_query($params);
                }
                ?>
                
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= getPageLink($page - 1, $queryParams) ?>">Trước</a>
                </li>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= getPageLink($i, $queryParams) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= getPageLink($page + 1, $queryParams) ?>">Sau</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
    <div class="text-center mt-2 text-muted small">Tổng cộng: <?= $totalRecords ?> sinh viên</div>

</div>

<!-- Modal Thêm Sinh Viên -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" action="add.php" class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Thêm Sinh Viên Mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="phone" class="form-control">
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Lưu Dữ Liệu</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
