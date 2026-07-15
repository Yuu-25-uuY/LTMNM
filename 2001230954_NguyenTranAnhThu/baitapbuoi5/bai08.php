<?php
// ============================================================
// FILE: bai08.php
// BÀI TẬP 08: Thống kê tổng số lượng và doanh thu theo loại sản phẩm
// KỸ THUẬT: 3 bảng JOIN + GROUP BY + 2 hàm SUM cùng lúc
// ============================================================

require 'db.php';

$sql = "
    SELECT
        c.category_name,
        -- Chuỗi JOIN 3 bảng: categories → products → order_details
        SUM(od.quantity) AS total_quantity,            -- Tổng số lượng bán theo loại
        SUM(od.quantity * od.price) AS total_revenue   -- Tổng doanh thu theo loại
    FROM categories c
    JOIN products p       ON c.category_id = p.category_id   -- Loại → Sản phẩm
    JOIN order_details od ON p.product_id = od.product_id    -- Sản phẩm → Chi tiết đơn
    GROUP BY c.category_id, c.category_name
    -- GROUP BY cần category_id (khóa chính) để tránh lỗi ONLY_FULL_GROUP_BY
    ORDER BY total_revenue DESC  -- Doanh thu cao nhất lên đầu
";

$stmt    = $pdo->query($sql);
$results = $stmt->fetchAll();

// Tính tổng doanh thu để vẽ thanh tiến trình %
// array_column($results, 'total_revenue'): trích xuất mảng 1 chiều từ cột 'total_revenue'
// array_sum(): cộng tất cả phần tử của mảng
$grandTotal = array_sum(array_column($results, 'total_revenue'));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 08 – Thống kê doanh thu theo loại</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2    { color: #283593; border-left: 5px solid #3F51B5; padding-left: 10px; }
        table { border-collapse: collapse; width: 75%; background: white;
                border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th, td { border: 1px solid #ddd; padding: 10px 15px; }
        th { background: #3F51B5; color: white; }
        tr:nth-child(even) { background: #e8eaf6; } /* tím nhạt */
        tr:hover { background: #c5cae9; }
        .right   { text-align: right; }               /* Canh phải số liệu */
        .revenue { color: #c62828; font-weight: bold; } /* Doanh thu màu đỏ đậm */
        /* Thanh tiến trình (progress bar) */
        .bar-wrap { background: #e0e0e0; border-radius: 4px; height: 10px; min-width: 80px; }
        /* Phần tô màu của thanh tiến trình */
        .bar      { background: #3F51B5; height: 10px; border-radius: 4px; }
        /* Hàng tổng cộng ở cuối bảng */
        tfoot td  { font-weight: bold; background: #3F51B5; color: white; }
    </style>
</head>
<body>
    <h2>Bài 08: Thống kê tổng số lượng và doanh thu từng loại sản phẩm</h2>
    <p><a href="index.php" style="color:#3F51B5;font-size:14px">← Quay lại trang chủ</a></p>

    <table>
        <thead>
            <tr>
                <th>Loại hàng</th>
                <th class="right">Tổng SL bán</th>
                <th class="right">Doanh thu (VNĐ)</th>
                <th>Tỷ lệ doanh thu</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row):
                // Tính phần trăm doanh thu của loại này so với tổng
                // round(x, 1): làm tròn 1 chữ số thập phân
                // Kiểm tra $grandTotal > 0 để tránh chia cho 0
                $pct = $grandTotal > 0
                    ? round($row['total_revenue'] / $grandTotal * 100, 1)
                    : 0;
            ?>
                <tr>
                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                    <td class="right"><?= number_format($row['total_quantity']) ?></td>
                    <td class="right revenue">
                        <?= number_format($row['total_revenue'], 0, ',', '.') ?> đ
                    </td>
                    <td>
                        <!-- Thanh tiến trình trực quan -->
                        <!-- width được set inline theo % tính được -->
                        <div class="bar-wrap">
                            <div class="bar" style="width:<?= $pct ?>%"></div>
                        </div>
                        <!-- Hiển thị % dưới thanh -->
                        <small><?= $pct ?>%</small>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <!-- TFOOT: hàng tổng cộng -->
        <tfoot>
            <tr>
                <td>Tổng cộng</td>
                <td class="right">
                    <!-- array_sum + array_column để tính tổng cột total_quantity -->
                    <?= number_format(array_sum(array_column($results, 'total_quantity'))) ?>
                </td>
                <td class="right">
                    <?= number_format($grandTotal, 0, ',', '.') ?> đ
                </td>
                <td>100%</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
