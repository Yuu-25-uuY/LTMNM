<?php
// ============================================================
// FILE: bai04.php
// BÀI TẬP 04: Danh sách khách hàng và tổng tiền đã mua
// KỸ THUẬT: 2 lần JOIN + GROUP BY + HAVING + SUM
// ============================================================

require 'db.php'; // Nạp kết nối, $pdo sẵn sàng

$sql = "
    SELECT
        c.customer_id,                              -- ID khách hàng
        c.name,                                     -- Tên khách hàng
        c.email,                                    -- Email khách hàng
        COUNT(DISTINCT o.order_id) AS total_orders, -- Số đơn: DISTINCT tránh đếm trùng
        SUM(od.quantity * od.price) AS total_spent  -- Tổng tiền = số lượng × đơn giá
    FROM customers c                                -- Bảng gốc: danh sách khách hàng
    JOIN orders o                                   -- JOIN lần 1: mỗi khách → nhiều đơn
        ON c.customer_id = o.customer_id
    JOIN order_details od                           -- JOIN lần 2: mỗi đơn → nhiều sản phẩm
        ON o.order_id = od.order_id
    -- Cần 2 lần JOIN vì: khách hàng → đơn hàng → chi tiết đơn hàng
    GROUP BY c.customer_id, c.name, c.email         -- Nhóm theo từng khách hàng
    -- GROUP BY cần liệt kê TẤT CẢ cột không phải hàm tổng hợp trong SELECT
    HAVING total_spent > 1000000                    -- Chỉ giữ khách chi > 1 triệu
    ORDER BY total_spent DESC                       -- Người chi nhiều nhất lên đầu
";

$stmt    = $pdo->query($sql);
$results = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 04 – Khách hàng và tổng tiền</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2    { color: #6a1b9a; border-left: 5px solid #9C27B0; padding-left: 10px; }
        table { border-collapse: collapse; width: 75%; background: white;
                border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th, td { border: 1px solid #ddd; padding: 10px 15px; }
        th { background: #9C27B0; color: white; }
        tr:nth-child(even) { background: #f3e5f5; } /* tím nhạt */
        tr:hover { background: #e1bee7; }
        /* Cột tiền: canh phải, in đậm, màu đỏ */
        .money  { text-align: right; font-weight: bold; color: #c62828; }
        /* Cột ID và số đơn: canh giữa */
        .center { text-align: center; }
    </style>
</head>
<body>
    <h2>Bài 04: Danh sách khách hàng và tổng tiền đã mua (&gt; 1.000.000 đ)</h2>
    <p><a href="index.php" style="color:#9C27B0;font-size:14px">← Quay lại trang chủ</a></p>

    <!-- Hiển thị số khách tìm được -->
    <p>Tìm thấy <strong><?= count($results) ?></strong> khách hàng thỏa điều kiện.</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên khách hàng</th>
                <th>Email</th>
                <th class="center">Số đơn hàng</th>
                <th>Tổng chi tiêu (VNĐ)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <td><?= $row['customer_id'] ?></td>
                    <!-- htmlspecialchars tránh XSS cho dữ liệu văn bản -->
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td class="center"><?= $row['total_orders'] ?></td>
                    <!-- number_format định dạng số tiền: 0 thập phân, dấu ',' và '.' -->
                    <td class="money">
                        <?= number_format($row['total_spent'], 0, ',', '.') ?> đ
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
