<?php
// ============================================================
// FILE: bai03.php
// BÀI TẬP 03: Tìm loại hàng có trên 5 sản phẩm
// KỸ THUẬT: INNER JOIN + GROUP BY + HAVING
// ============================================================

require 'db.php'; // Nạp kết nối CSDL

// ========================
// TRUY VẤN CHÍNH: HAVING COUNT > 5
// ========================
$sql = "
    SELECT
        c.category_name,
        COUNT(p.product_id) AS total_products       -- Đếm số SP trong mỗi loại
    FROM categories c
    JOIN products p ON c.category_id = p.category_id  -- INNER JOIN: loại không có SP bị bỏ qua
    GROUP BY c.category_name                           -- Nhóm theo tên loại hàng
    HAVING COUNT(p.product_id) > 5                     -- Lọc SAU KHI nhóm (khác WHERE lọc trước nhóm)
    ORDER BY total_products DESC
";
// Lưu ý HAVING vs WHERE:
//   WHERE  lọc từng HÀNG trước khi nhóm  → không dùng được COUNT/SUM/AVG
//   HAVING lọc từng NHÓM sau khi GROUP BY → dùng được với hàm tổng hợp

$stmt    = $pdo->query($sql);
$results = $stmt->fetchAll();

// ========================
// TRUY VẤN PHỤ: lấy tất cả loại để hiển thị tham khảo
// ========================
$sqlAll = "
    SELECT c.category_name, COUNT(p.product_id) AS total_products
    FROM categories c
    JOIN products p ON c.category_id = p.category_id
    GROUP BY c.category_name
    ORDER BY total_products DESC
";
$allResults = $pdo->query($sqlAll)->fetchAll();
// Cú pháp chain: gọi fetchAll() ngay trên đối tượng query() trả về → gọn hơn
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 03 – Loại hàng có trên 5 sản phẩm</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2   { color: #e65100; border-left: 5px solid #FF9800; padding-left: 10px; }
        h3   { color: #555; margin-top: 30px; }
        table { border-collapse: collapse; width: 55%; background: white;
                border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th, td { border: 1px solid #ddd; padding: 10px 15px; }
        th { background: #FF9800; color: white; }
        tr:nth-child(even) { background: #fff8e1; } /* vàng rất nhạt */
        tr:hover { background: #ffe0b2; }
        /* Hộp thông báo cảnh báo */
        .info { background: #fff3cd; border: 1px solid #ffc107; padding: 10px 15px;
                border-radius: 5px; margin-bottom: 15px; font-size: 14px; }
    </style>
</head>
<body>
    <h2>Bài 03: Loại hàng có trên 5 sản phẩm</h2>
    <p><a href="index.php" style="color:#FF9800;font-size:14px">← Quay lại trang chủ</a></p>

    <!-- Thông báo giải thích dữ liệu mẫu -->
    <div class="info">
        ⚠ Dữ liệu mẫu chỉ có tối đa 4 SP/loại → Kết quả HAVING &gt; 5 sẽ trống.
        Xem bảng tham khảo bên dưới để kiểm chứng.
    </div>

    <!-- KẾT QUẢ CHÍNH: HAVING COUNT > 5 -->
    <h3>Kết quả chính (HAVING COUNT &gt; 5):</h3>

    <!-- empty($results): trả về true nếu mảng rỗng -->
    <?php if (empty($results)): ?>
        <p style="color:#888;font-style:italic">Không có loại hàng nào thỏa điều kiện.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Loại hàng</th><th>Số sản phẩm</th></tr></thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['category_name']) ?></td>
                        <td><?= $row['total_products'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- BẢNG THAM KHẢO: tất cả loại hàng -->
    <h3>Tham khảo: Tất cả loại hàng trong dữ liệu mẫu</h3>
    <table>
        <thead><tr><th>Loại hàng</th><th>Số sản phẩm</th></tr></thead>
        <tbody>
            <?php foreach ($allResults as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                    <td><?= $row['total_products'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
