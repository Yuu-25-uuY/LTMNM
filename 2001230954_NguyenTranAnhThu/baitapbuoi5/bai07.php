<?php
// ============================================================
// FILE: bai07.php
// BÀI TẬP 07: Khách hàng mua nhiều sản phẩm nhất
// KỸ THUẬT: Multi-JOIN + SUM + ORDER BY DESC + LIMIT 1
// ============================================================

require 'db.php'; // Nạp kết nối CSDL

$sql = "
    SELECT
        c.customer_id,
        c.name,
        c.email,
        SUM(od.quantity) AS total_items,           -- Tổng SỐ LƯỢNG SP đã mua
        -- SUM(od.quantity) khác COUNT(od.order_id):
        -- SUM → cộng dồn số lượng (vd: 2 iPhone + 3 cáp = 5)
        -- COUNT → chỉ đếm số dòng (vd: 2 lần mua khác nhau = 2)
        COUNT(DISTINCT o.order_id) AS total_orders, -- Số đơn hàng không trùng
        SUM(od.quantity * od.price) AS total_spent  -- Tổng tiền đã chi
    FROM customers c
    JOIN orders o         ON c.customer_id = o.customer_id  -- Khách → đơn hàng
    JOIN order_details od ON o.order_id = od.order_id        -- Đơn → chi tiết
    GROUP BY c.customer_id, c.name, c.email                  -- Nhóm theo từng khách
    ORDER BY total_items DESC    -- Sắp xếp tổng số lượng GIẢM DẦN → nhiều nhất lên đầu
    LIMIT 1                      -- Chỉ lấy 1 hàng đầu tiên = người mua nhiều nhất
";

// Dùng fetch() thay vì fetchAll() vì biết trước chỉ có 1 hàng kết quả (LIMIT 1)
$stmt     = $pdo->query($sql);
$customer = $stmt->fetch(); // Trả về 1 mảng kết hợp hoặc false nếu không có
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 07 – Khách hàng mua nhiều nhất</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2   { color: #f57f17; border-left: 5px solid #FF9800; padding-left: 10px; }
        /* Thẻ card hiển thị thông tin khách hàng */
        .card {
            border: 2px solid #FF9800;          /* Viền cam */
            border-radius: 12px;                /* Bo tròn góc */
            padding: 25px 30px;
            max-width: 450px;
            background: linear-gradient(135deg, #fff8e1, #fff3cd); /* Gradient nền vàng nhạt */
            box-shadow: 0 4px 15px rgba(255,152,0,.2); /* Bóng đổ */
        }
        .card h3 { margin: 0 0 20px; font-size: 22px; color: #e65100; }
        .info-row { margin-bottom: 12px; }          /* Khoảng cách giữa các dòng */
        .label { font-size: 13px; color: #888; text-transform: uppercase; } /* Nhãn nhỏ */
        .value { font-size: 18px; font-weight: bold; color: #333; }          /* Giá trị */
        .highlight { font-size: 36px; color: #e53935; font-weight: bold; }  /* Số lớn nổi bật */
    </style>
</head>
<body>
    <h2>Bài 07: Khách hàng mua nhiều sản phẩm nhất</h2>
    <p><a href="index.php" style="color:#FF9800;font-size:14px">← Quay lại trang chủ</a></p>

    <!-- Kiểm tra $customer: nếu fetch() không tìm được hàng nào → false -->
    <?php if ($customer): ?>
        <div class="card">
            <h3>🏆 Quán quân mua sắm</h3>

            <!-- Hiển thị từng trường thông tin -->
            <div class="info-row">
                <div class="label">Tên khách hàng</div>
                <div class="value"><?= htmlspecialchars($customer['name']) ?></div>
            </div>

            <div class="info-row">
                <div class="label">Email</div>
                <div class="value"><?= htmlspecialchars($customer['email']) ?></div>
            </div>

            <div class="info-row">
                <div class="label">Số đơn hàng đã đặt</div>
                <div class="value"><?= $customer['total_orders'] ?> đơn</div>
            </div>

            <div class="info-row">
                <div class="label">Tổng số lượng sản phẩm đã mua</div>
                <!-- Hiển thị lớn, nổi bật → thông tin chính của bài -->
                <div class="highlight"><?= $customer['total_items'] ?> sản phẩm</div>
            </div>

            <div class="info-row">
                <div class="label">Tổng chi tiêu</div>
                <div class="value" style="color:#c62828">
                    <?= number_format($customer['total_spent'], 0, ',', '.') ?> đ
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Hiển thị khi không có dữ liệu -->
        <p style="color:#888">Không có dữ liệu để hiển thị.</p>
    <?php endif; ?>
</body>
</html>
