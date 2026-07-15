<?php
// ============================================================
// FILE: bai02.php
// BÀI TẬP 02: Tính tổng doanh thu từng ngày
// KỸ THUẬT: INNER JOIN + GROUP BY + SUM()
// ============================================================

// Nạp file kết nối CSDL, biến $pdo sẵn sàng sau dòng này
require 'db.php';

// ========================
// PHẦN 1: TRUY VẤN SQL
// ========================
$sql = "
    SELECT
        o.order_date,                              -- Ngày đặt hàng từ bảng orders
        SUM(od.quantity * od.price) AS total_revenue  -- Tổng tiền: cộng dồn (số lượng × đơn giá) mỗi dòng
    FROM orders o                                  -- Bảng chính: orders, bí danh o
    JOIN order_details od                          -- INNER JOIN: chỉ lấy đơn hàng có chi tiết
        ON o.order_id = od.order_id               -- Điều kiện nối: order_id phải khớp
    GROUP BY o.order_date                          -- Nhóm theo ngày → SUM tính riêng từng ngày
    ORDER BY o.order_date ASC                      -- Sắp xếp theo ngày tăng dần (cũ → mới)
";

// Thực thi truy vấn, lấy toàn bộ kết quả vào mảng $results
$stmt    = $pdo->query($sql);
$results = $stmt->fetchAll(); // Mảng 2 chiều: mỗi phần tử là 1 hàng kết quả
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 02 – Doanh thu từng ngày</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2   { color: #1565c0; border-left: 5px solid #2196F3; padding-left: 10px; }
        table { border-collapse: collapse; width: 55%; background: white;
                border-radius: 8px; overflow: hidden;
                box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th, td { border: 1px solid #ddd; padding: 10px 15px; }
        th { background: #2196F3; color: white; }
        tr:nth-child(even) { background: #e3f2fd; }  /* nền xanh nhạt hàng chẵn */
        tr:hover { background: #bbdefb; }
        /* Cột tiền: canh phải, in đậm, màu đỏ */
        .money { text-align: right; font-weight: bold; color: #c62828; }
    </style>
</head>
<body>
    <h2>Bài 02: Tổng doanh thu từng ngày</h2>
    <p><a href="index.php" style="color:#2196F3;font-size:14px">← Quay lại trang chủ</a></p>

    <table>
        <thead>
            <tr>
                <th>Ngày đặt hàng</th>
                <th>Tổng doanh thu (VNĐ)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
                <tr>
                    <!-- In ngày đặt hàng (định dạng YYYY-MM-DD từ MySQL) -->
                    <td><?= $row['order_date'] ?></td>

                    <!-- number_format(): định dạng số có dấu phân cách -->
                    <!-- Cú pháp: number_format(số, số_thập_phân, dấu_thập_phân, dấu_hàng_nghìn) -->
                    <!-- Ví dụ: 44970000 → '44.970.000' -->
                    <td class="money"><?= number_format($row['total_revenue'], 0, ',', '.') ?> đ</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p style="color:#888;font-size:13px;margin-top:8px">
        Tổng: <?= count($results) ?> ngày có doanh thu.
    </p>
</body>
</html>
