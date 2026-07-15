<?php
// ============================================================
// FILE: bai09.php
// BÀI TẬP 09: Tìm 3 sản phẩm bán chạy nhất (theo số lượng)
// KỸ THUẬT: JOIN + GROUP BY + SUM + ORDER BY DESC + LIMIT 3
// ============================================================

require 'db.php'; // Nạp kết nối CSDL, $pdo sẵn sàng

$sql = "
    SELECT
        p.product_id,
        p.name,                                    -- Tên sản phẩm
        p.price,                                   -- Đơn giá
        c.category_name,                           -- Tên loại hàng
        SUM(od.quantity)            AS total_sold,  -- Tổng số lượng đã bán
        SUM(od.quantity * od.price) AS total_revenue -- Tổng doanh thu sản phẩm đó
    FROM products p
    JOIN order_details od ON p.product_id  = od.product_id  -- Sản phẩm → Chi tiết đơn
    JOIN categories c     ON p.category_id = c.category_id  -- Sản phẩm → Loại hàng
    -- INNER JOIN: chỉ lấy sản phẩm đã có trong đơn hàng (loại SP chưa bán)
    GROUP BY p.product_id, p.name, p.price, c.category_name -- Nhóm theo từng sản phẩm
    ORDER BY total_sold DESC   -- Sắp xếp số lượng bán GIẢM DẦN
    LIMIT 3                    -- Chỉ lấy 3 hàng đầu tiên = top 3 bán chạy nhất
";

$stmt    = $pdo->query($sql);
$results = $stmt->fetchAll();

// Mảng chứa dữ liệu huy chương cho top 3
// Mỗi phần tử là mảng với 'icon' (emoji) và 'color' (màu viền)
$medals = [
    ['icon' => '🥇', 'color' => '#FFD700'], // Vàng cho hạng 1
    ['icon' => '🥈', 'color' => '#C0C0C0'], // Bạc cho hạng 2
    ['icon' => '🥉', 'color' => '#CD7F32'], // Đồng cho hạng 3
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 09 – Top 3 sản phẩm bán chạy</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2    { color: #880e4f; border-left: 5px solid #E91E63; padding-left: 10px; }
        table { border-collapse: collapse; width: 80%; background: white;
                border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th, td { border: 1px solid #ddd; padding: 12px 15px; }
        th { background: #E91E63; color: white; }
        tr:nth-child(even) { background: #fce4ec; } /* hồng nhạt */
        .medal  { font-size: 24px; text-align: center; } /* Cột huy chương */
        .right  { text-align: right; }                    /* Canh phải */
        .sold   { font-weight: bold; color: #1a237e; font-size: 18px; } /* Số lượng bán */
        .price  { color: #777; }                           /* Giá nhạt hơn */
    </style>
</head>
<body>
    <h2>Bài 09: Top 3 sản phẩm bán chạy nhất (theo số lượng)</h2>
    <p><a href="index.php" style="color:#E91E63;font-size:14px">← Quay lại trang chủ</a></p>

    <table>
        <thead>
            <tr>
                <th>Hạng</th>
                <th>Tên sản phẩm</th>
                <th>Loại hàng</th>
                <th class="right">Đơn giá (VNĐ)</th>
                <th class="right">Tổng SL bán</th>
                <th class="right">Doanh thu (VNĐ)</th>
            </tr>
        </thead>
        <tbody>
            <!-- $index: biến chứa chỉ số (0, 1, 2) của vòng lặp -->
            <?php foreach ($results as $index => $row):
                // Lấy dữ liệu huy chương, fallback nếu vượt top 3
                // ?? là toán tử null coalescing: dùng giá trị bên phải nếu bên trái null
                $medal = $medals[$index] ?? ['icon' => ($index + 1), 'color' => '#eee'];
            ?>
                <!-- border-left: viền màu theo huy chương, set qua inline style -->
                <tr style="border-left: 4px solid <?= $medal['color'] ?>">
                    <td class="medal"><?= $medal['icon'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                    <td class="right price">
                        <?= number_format($row['price'], 0, ',', '.') ?> đ
                    </td>
                    <!-- In đậm, màu xanh navy để nổi bật số lượng bán -->
                    <td class="right sold"><?= $row['total_sold'] ?></td>
                    <td class="right">
                        <?= number_format($row['total_revenue'], 0, ',', '.') ?> đ
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
