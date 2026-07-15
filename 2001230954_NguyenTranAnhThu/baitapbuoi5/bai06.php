<?php
// ============================================================
// FILE: bai06.php
// BÀI TẬP 06: Liệt kê sản phẩm chưa từng được đặt hàng
// KỸ THUẬT: LEFT JOIN + IS NULL (Anti-Join Pattern)
// ============================================================

require 'db.php'; // Nạp kết nối CSDL

$sql = "
    SELECT
        p.product_id,              -- ID sản phẩm
        p.name,                    -- Tên sản phẩm
        p.price,                   -- Giá sản phẩm
        c.category_name            -- Tên loại hàng (lấy thêm để thông tin rõ hơn)
    FROM products p

    -- LEFT JOIN order_details:
    -- Giữ TẤT CẢ sản phẩm từ bảng trái (products)
    -- SP đã đặt: od.product_id = số  (tìm được khớp bên phải)
    -- SP CHƯA đặt: od.product_id = NULL (không tìm được khớp)
    LEFT JOIN order_details od ON p.product_id = od.product_id

    -- LEFT JOIN categories: lấy thêm tên loại hàng
    LEFT JOIN categories c ON p.category_id = c.category_id

    -- WHERE od.product_id IS NULL:
    -- Chỉ giữ lại các hàng mà JOIN không tìm được khớp bên phải
    -- → Chính là các sản phẩm chưa bao giờ xuất hiện trong đơn hàng
    WHERE od.product_id IS NULL

    -- Cách khác (chậm hơn với dữ liệu lớn):
    -- WHERE p.product_id NOT IN (SELECT product_id FROM order_details)

    ORDER BY p.product_id          -- Sắp xếp theo ID sản phẩm tăng dần
";

$stmt    = $pdo->query($sql);
$results = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 06 – Sản phẩm chưa được đặt hàng</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2    { color: #37474f; border-left: 5px solid #607D8B; padding-left: 10px; }
        table { border-collapse: collapse; width: 70%; background: white;
                border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th, td { border: 1px solid #ddd; padding: 10px 15px; }
        th { background: #607D8B; color: white; }
        tr:nth-child(even) { background: #eceff1; } /* xám nhạt */
        tr:hover { background: #cfd8dc; }
        .price { text-align: right; } /* Giá canh phải */
        /* Badge: nhãn hiển thị số lượng */
        .count-badge {
            display: inline-block;           /* Hiển thị như khối inline */
            background: #607D8B;             /* Nền xám xanh */
            color: white;                    /* Chữ trắng */
            padding: 3px 10px;               /* Khoảng cách trong */
            border-radius: 12px;             /* Bo tròn để ra dạng pill */
            font-size: 14px;
        }
    </style>
</head>
<body>
    <h2>Bài 06: Sản phẩm chưa từng được đặt hàng</h2>
    <p><a href="index.php" style="color:#607D8B;font-size:14px">← Quay lại trang chủ</a></p>

    <!-- Hiển thị tổng số sản phẩm chưa đặt -->
    <!-- count($results): đếm số phần tử trong mảng kết quả -->
    <p>Tổng: <span class="count-badge"><?= count($results) ?> sản phẩm</span></p>

    <!-- Kiểm tra nếu không có sản phẩm nào chưa đặt -->
    <?php if (empty($results)): ?>
        <p style="color:#888">Tất cả sản phẩm đều đã có ít nhất một đơn hàng.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Loại hàng</th>
                    <th>Giá (VNĐ)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= $row['product_id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['category_name']) ?></td>
                        <td class="price">
                            <?= number_format($row['price'], 0, ',', '.') ?> đ
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
