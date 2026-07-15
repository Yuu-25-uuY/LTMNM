<?php
// ============================================================
// FILE: bai05.php
// BÀI TẬP 05: Tìm sản phẩm có giá cao nhất trong từng loại hàng
// KỸ THUẬT: Correlated Subquery (Truy vấn con tương quan)
// ============================================================

require 'db.php'; // Nạp kết nối CSDL, $pdo sẵn sàng

// ========================
// TRUY VẤN SQL: Subquery tương quan
// ========================
$sql = "
    SELECT
        c.category_name,           -- Tên loại hàng
        p.name AS product_name,    -- Tên sản phẩm, đặt bí danh product_name
        p.price                    -- Giá sản phẩm
    FROM products p                -- Duyệt qua từng sản phẩm
    JOIN categories c              -- Nối để lấy tên loại hàng
        ON p.category_id = c.category_id
    WHERE p.price = (              -- Điều kiện: giá sản phẩm bằng giá MAX của loại đó
        SELECT MAX(p2.price)       -- Subquery: tìm giá cao nhất
        FROM products p2           -- Trong bảng products (alias khác p2 để phân biệt)
        WHERE p2.category_id = p.category_id  -- CÙNG loại hàng với sản phẩm p đang xét
    )
    -- ĐÂY LÀ 'Correlated Subquery' (truy vấn con tương quan):
    -- → Subquery tham chiếu đến p.category_id từ truy vấn cha
    -- → Subquery chạy lại cho MỖI hàng của truy vấn cha
    -- → Nếu SP có giá = MAX của loại đó → thỏa điều kiện WHERE
    ORDER BY c.category_name       -- Sắp xếp theo tên loại hàng A→Z
";

$stmt    = $pdo->query($sql);
$results = $stmt->fetchAll(); // Lấy toàn bộ kết quả
// Lưu ý: nếu 2 SP cùng loại có cùng giá cao nhất → cả 2 đều xuất hiện
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 05 – Sản phẩm đắt nhất theo loại</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2    { color: #b71c1c; border-left: 5px solid #F44336; padding-left: 10px; }
        table { border-collapse: collapse; width: 65%; background: white;
                border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th, td { border: 1px solid #ddd; padding: 10px 15px; }
        th { background: #F44336; color: white; }
        tr:nth-child(even) { background: #ffebee; } /* đỏ rất nhạt */
        tr:hover { background: #ffcdd2; }
        /* Cột giá: canh phải, đậm, màu đỏ đậm */
        .price { text-align: right; font-weight: bold; color: #b71c1c; }
    </style>
</head>
<body>
    <h2>Bài 05: Sản phẩm có giá cao nhất trong từng loại hàng</h2>
    <p><a href="index.php" style="color:#F44336;font-size:14px">← Quay lại trang chủ</a></p>

    <table>
        <thead>
            <tr>
                <th>Loại hàng</th>
                <th>Tên sản phẩm đắt nhất</th>
                <th>Giá (VNĐ)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                    <!-- product_name là bí danh đặt trong SELECT (AS product_name) -->
                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                    <!-- Định dạng số tiền với dấu chấm ngăn cách hàng nghìn -->
                    <td class="price">
                        <?= number_format($row['price'], 0, ',', '.') ?> đ
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <!-- Chú thích thêm cho người dùng -->
    <p style="color:#888;font-size:13px;margin-top:10px">
        * Nếu 2 sản phẩm trong cùng loại có cùng giá cao nhất, cả hai đều được hiển thị.
    </p>
</body>
</html>
