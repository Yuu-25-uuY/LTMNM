<?php
// ============================================================
// FILE: bai11.php
// BÀI TẬP 11: Tìm loại hàng có doanh thu cao nhất
// KỸ THUẬT: Multi-JOIN + SUM + ORDER BY DESC + LIMIT 1
// ============================================================

require 'db.php'; // Nạp kết nối CSDL

// Lấy tất cả loại hàng (không LIMIT) để hiển thị bảng so sánh
// Sau đó dùng PHP logic để highlight loại có doanh thu cao nhất
$sql = "
    SELECT
        c.category_id,
        c.category_name,
        COUNT(DISTINCT p.product_id) AS total_products, -- Số sản phẩm trong loại
        SUM(od.quantity)             AS total_sold,     -- Tổng số lượng bán
        SUM(od.quantity * od.price)  AS total_revenue   -- Tổng doanh thu
    FROM categories c
    JOIN products      p  ON c.category_id = p.category_id   -- Loại → Sản phẩm
    JOIN order_details od ON p.product_id  = od.product_id   -- Sản phẩm → Chi tiết đơn
    GROUP BY c.category_id, c.category_name
    ORDER BY total_revenue DESC   -- Cao nhất lên đầu → $results[0] là đáp án
";

$stmt    = $pdo->query($sql);
$results = $stmt->fetchAll();

// Lấy doanh thu cao nhất từ hàng đầu tiên (vì đã ORDER BY DESC)
// empty($results): kiểm tra mảng trống trước khi truy cập [0]
$maxRevenue = !empty($results) ? $results[0]['total_revenue'] : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 11 – Loại hàng doanh thu cao nhất</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2    { color: #bf360c; border-left: 5px solid #FF5722; padding-left: 10px; }
        /* Hộp hiển thị winner nổi bật */
        .winner-box {
            background: #E8F5E9; border: 2px solid #4CAF50; border-radius: 10px;
            padding: 15px 20px; display: inline-block; margin-bottom: 20px;
        }
        table { border-collapse: collapse; width: 70%; background: white;
                border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th, td { border: 1px solid #ddd; padding: 11px 15px; }
        th { background: #FF5722; color: white; }
        tr:nth-child(even) { background: #fbe9e7; } /* cam nhạt */
        tr:hover { background: #ffccbc; }
        /* Hàng thắng cuộc: nền xanh nhạt, chữ xanh đậm */
        tr.winner td { background: #E8F5E9 !important; font-weight: bold; border-color: #81C784; }
        .right   { text-align: right; }
        .center  { text-align: center; font-size: 20px; }
        .revenue { color: #b71c1c; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Bài 11: Loại hàng có doanh thu cao nhất</h2>
    <p><a href="index.php" style="color:#FF5722;font-size:14px">← Quay lại trang chủ</a></p>

    <!-- Hiển thị kết quả winner nổi bật ở trên -->
    <?php if (!empty($results)): ?>
        <div class="winner-box">
            <span style="font-size:32px">👑</span>
            <!-- Truy cập $results[0]: loại có doanh thu cao nhất (sau ORDER BY DESC) -->
            <strong style="font-size:20px;color:#1b5e20">
                <?= htmlspecialchars($results[0]['category_name']) ?>
            </strong>
            <span style="color:#555"> — Doanh thu:</span>
            <strong style="color:#c62828;font-size:20px">
                <?= number_format($results[0]['total_revenue'], 0, ',', '.') ?> đ
            </strong>
        </div>
    <?php endif; ?>

    <!-- Bảng so sánh tất cả loại -->
    <h3>So sánh tất cả loại hàng:</h3>
    <table>
        <thead>
            <tr>
                <th class="center"></th>          <!-- Cột icon -->       
                <th>Loại hàng</th>
                <th class="right">Số sản phẩm</th>
                <th class="right">Tổng SL bán</th>
                <th class="right">Doanh thu (VNĐ)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <!-- So sánh doanh thu với giá trị max → nếu bằng thì là winner -->
                <!-- (int) casting để so sánh số, tránh lỗi so sánh chuỗi -->
                <tr <?= $row['total_revenue'] == $maxRevenue ? 'class="winner"' : '' ?>>
                    <td class="center">
                        <!-- Chỉ hiển thị 👑 cho hàng có doanh thu = max -->
                        <?= $row['total_revenue'] == $maxRevenue ? '👑' : '' ?>
                    </td>
                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                    <td class="right"><?= $row['total_products'] ?></td>
                    <td class="right"><?= number_format($row['total_sold']) ?></td>
                    <td class="right revenue">
                        <?= number_format($row['total_revenue'], 0, ',', '.') ?> đ
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
