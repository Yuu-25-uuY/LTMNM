<?php
// ============================================================
// FILE: bai12.php
// BÀI TẬP 12: Liệt kê tất cả sản phẩm và số lần được đặt hàng
// KỸ THUẬT: LEFT JOIN + COUNT (tự trả về 0 với NULL)
// ============================================================

require 'db.php'; // Nạp kết nối CSDL

$sql = "
    SELECT
        p.product_id,
        p.name,
        p.price,
        c.category_name,
        COUNT(od.order_id) AS order_count,
        -- COUNT(od.order_id) ≠ COUNT(*):
        -- COUNT(*): đếm TẤT CẢ hàng, kể cả hàng NULL → sẽ cho kết quả 1 thay vì 0
        -- COUNT(od.order_id): chỉ đếm hàng có giá trị KHÔNG NULL
        -- → SP chưa đặt: od.order_id = NULL → COUNT = 0 (tự động, không cần IFNULL)
        COALESCE(SUM(od.quantity), 0) AS total_qty_sold
        -- COALESCE(x, 0): nếu x là NULL thì trả về 0, ngược lại trả về x
        -- SP chưa đặt → SUM(NULL) = NULL → COALESCE trả về 0
    FROM products p
    LEFT JOIN order_details od ON p.product_id  = od.product_id
    -- LEFT JOIN: giữ TẤT CẢ sản phẩm, kể cả chưa có trong đơn hàng
    LEFT JOIN categories c     ON p.category_id = c.category_id
    GROUP BY p.product_id, p.name, p.price, c.category_name
    ORDER BY
        order_count DESC,  -- SP có nhiều đơn nhất lên đầu
        p.name ASC         -- Cùng số lần: sắp xếp tên A-Z
";

$stmt    = $pdo->query($sql);
$results = $stmt->fetchAll();

// Tính tổng thống kê bằng PHP thay vì truy vấn lại DB
$totalProducts   = count($results); // Tổng số sản phẩm
// array_filter($arr, $callback): lọc phần tử thỏa điều kiện hàm callback
// fn($r) => ...: arrow function (PHP 7.4+), tương đương function($r) { return ...; }
$orderedCount    = count(array_filter($results, fn($r) => $r['order_count'] > 0));
$notOrderedCount = $totalProducts - $orderedCount; // SP chưa đặt = tổng - đã đặt
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 12 – Tất cả sản phẩm và số lần đặt hàng</title>
    <style>
        body  { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h2    { color: #263238; border-left: 5px solid #455A64; padding-left: 10px; }
        /* Hàng thống kê nhanh ở đầu trang */
        .summary { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
        .stat-box {
            background: white; border-radius: 8px; padding: 14px 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,.08); text-align: center; min-width: 130px;
        }
        .stat-box .num { font-size: 28px; font-weight: bold; } /* Số lớn */
        .stat-box .lbl { font-size: 12px; color: #888; }        /* Nhãn nhỏ */
        table { border-collapse: collapse; width: 85%; background: white;
                border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        th, td { border: 1px solid #ddd; padding: 10px 14px; }
        th { background: #455A64; color: white; }
        tr:nth-child(even) { background: #eceff1; }
        tr:hover { background: #cfd8dc; }
        .right { text-align: right; }
        /* Badge: nhãn tròn hiển thị số lần đặt */
        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 12px; font-size: 13px; font-weight: bold;
        }
        /* Màu badge theo trạng thái */
        .badge-zero   { background: #FFEBEE; color: #c62828; } /* Đỏ: chưa đặt */
        .badge-low    { background: #FFF3E0; color: #e65100; } /* Cam: đặt ít */
        .badge-medium { background: #FFF9C4; color: #f57f17; } /* Vàng: trung bình */
        .badge-high   { background: #E8F5E9; color: #2E7D32; } /* Xanh: đặt nhiều */
    </style>
</head>
<body>
    <h2>Bài 12: Tất cả sản phẩm và số lần được đặt hàng</h2>
    <p><a href="index.php" style="color:#455A64;font-size:14px">← Quay lại trang chủ</a></p>

    <!-- THỐNG KÊ NHANH -->
    <div class="summary">
        <div class="stat-box">
            <div class="num"><?= $totalProducts ?></div>
            <div class="lbl">Tổng sản phẩm</div>
        </div>
        <!-- border-top: đường viền màu trên đỉnh card để phân biệt loại -->
        <div class="stat-box" style="border-top:3px solid #4CAF50">
            <div class="num" style="color:#2E7D32"><?= $orderedCount ?></div>
            <div class="lbl">Đã có đơn hàng</div>
        </div>
        <div class="stat-box" style="border-top:3px solid #F44336">
            <div class="num" style="color:#c62828"><?= $notOrderedCount ?></div>
            <div class="lbl">Chưa có đơn</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Loại hàng</th>
                <th class="right">Giá (VNĐ)</th>
                <th class="right">Tổng SL đã bán</th>
                <th>Số lần đặt</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row):
                // Chuyển về số nguyên để so sánh chính xác
                $cnt = (int)$row['order_count'];

                // Chọn class badge và text tương ứng với số lần đặt
                if ($cnt === 0) {
                    $badgeClass = 'badge-zero';   // Chưa đặt lần nào
                    $badgeText  = 'Chưa đặt';
                } elseif ($cnt === 1) {
                    $badgeClass = 'badge-low';    // Đặt 1 lần
                    $badgeText  = '1 lần';
                } elseif ($cnt <= 3) {
                    $badgeClass = 'badge-medium'; // Đặt 2-3 lần
                    $badgeText  = $cnt . ' lần';
                } else {
                    $badgeClass = 'badge-high';   // Đặt nhiều (> 3 lần)
                    $badgeText  = $cnt . ' lần';
                }
            ?>
                <tr>
                    <td><?= $row['product_id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['category_name']) ?></td>
                    <td class="right">
                        <?= number_format($row['price'], 0, ',', '.') ?> đ
                    </td>
                    <td class="right">
                        <!-- Toán tử ternary: nếu > 0 thì format số, ngược lại hiện '—' -->
                        <?= $row['total_qty_sold'] > 0
                            ? number_format($row['total_qty_sold'])
                            : '—' ?>
                    </td>
                    <td>
                        <!-- Hiển thị badge với class và text tương ứng -->
                        <span class="badge <?= $badgeClass ?>">
                            <?= $badgeText ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
