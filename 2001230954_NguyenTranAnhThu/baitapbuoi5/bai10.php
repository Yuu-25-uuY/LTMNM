<?php
// ============================================================
// FILE: bai10.php
// BÀI TẬP 10: Liệt kê 5 khách hàng chi tiêu nhiều nhất
// KỸ THUẬT: Multi-JOIN + COUNT DISTINCT + SUM + LIMIT 5
// ============================================================

require 'db.php'; // Nạp kết nối CSDL

$sql = "
    SELECT
        c.customer_id,
        c.name,
        c.email,
        COUNT(DISTINCT o.order_id) AS total_orders,  -- Số đơn hàng duy nhất
        -- DISTINCT: vì mỗi đơn có nhiều dòng trong order_details
        -- → Nếu không có DISTINCT, COUNT đếm trùng mỗi dòng chi tiết
        SUM(od.quantity * od.price) AS total_spent   -- Tổng tiền chi tiêu
    FROM customers c
    JOIN orders o         ON c.customer_id = o.customer_id  -- Khách → đơn hàng
    JOIN order_details od ON o.order_id = od.order_id        -- Đơn → chi tiết
    GROUP BY c.customer_id, c.name, c.email                  -- Nhóm từng khách
    ORDER BY total_spent DESC    -- Người chi nhiều nhất lên đầu
    LIMIT 5                      -- Top 5
";

$stmt    = $pdo->query($sql);
$results = $stmt->fetchAll();

// Mảng icon huy chương cho top 3 đầu tiên
$rankIcons = ['🥇', '🥈', '🥉'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 10 – Top 5 khách hàng chi tiêu nhiều nhất</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2    { color: #004d40; border-left: 5px solid #009688; padding-left: 10px; }
        table { border-collapse: collapse; width: 80%; background: white;
                border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th, td { border: 1px solid #ddd; padding: 11px 15px; }
        th { background: #009688; color: white; }
        tr:nth-child(even) { background: #e0f2f1; } /* xanh ngọc nhạt */
        tr:hover { background: #b2dfdb; }
        /* Hàng đứng đầu nổi bật nền vàng */
        tr.top1 td { background: #FFF9C4 !important; font-weight: bold; }
        .right  { text-align: right; }
        .center { text-align: center; }
        /* Tổng chi tiêu: màu đỏ, in đậm */
        .spent  { color: #c62828; font-weight: bold; }
        /* Cột số thứ tự: cỡ chữ lớn hơn */
        .rank   { font-size: 18px; font-weight: bold; color: #555; }
    </style>
</head>
<body>
    <h2>Bài 10: Top 5 khách hàng chi tiêu nhiều nhất</h2>
    <p><a href="index.php" style="color:#009688;font-size:14px">← Quay lại trang chủ</a></p>

    <table>
        <thead>
            <tr>
                <th class="center">Hạng</th>
                <th>Tên khách hàng</th>
                <th>Email</th>
                <th class="right">Số đơn</th>
                <th class="right">Tổng chi tiêu (VNĐ)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $index => $row): ?>
                <!-- $index === 0: hàng đầu tiên (hạng 1) → thêm class top1 để highlight -->
                <tr <?= $index === 0 ? 'class="top1"' : '' ?>>
                    <td class="center rank">
                        <?php
                        // Nếu $index < 3: dùng icon huy chương
                        // Nếu $index >= 3: dùng số thứ tự thông thường ($index+1 vì index bắt đầu từ 0)
                        echo $rankIcons[$index] ?? ($index + 1);
                        ?>
                    </td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td class="right"><?= $row['total_orders'] ?></td>
                    <td class="right spent">
                        <?= number_format($row['total_spent'], 0, ',', '.') ?> đ
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p style="color:#888;font-size:13px;margin-top:8px">
        * Dữ liệu mẫu chỉ có 3 khách hàng nên hiển thị tối đa 3 hàng.
    </p>
</body>
</html>
