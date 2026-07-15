<?php
// ============================================================
// FILE: bai01.php
// BÀI TẬP 01: Thống kê số lượng sản phẩm trong từng loại hàng
// KỸ THUẬT: LEFT JOIN + GROUP BY + COUNT()
// ============================================================

// require 'db.php': nạp file kết nối CSDL
// Sau lệnh này, biến $pdo đã có sẵn để dùng
// require vs include: require sẽ báo lỗi nghiêm trọng nếu file không tồn tại
require 'db.php';

// ========================
// PHẦN 1: TRUY VẤN SQL
// ========================
// Chuỗi SQL nhiều dòng lưu vào biến $sql
// Heredoc hoặc chuỗi thường đều được dùng ở đây
$sql = "
    SELECT
        c.category_name,                         -- Lấy tên loại hàng từ bảng categories
        COUNT(p.product_id) AS total_products     -- Đếm số sản phẩm, đặt bí danh total_products
    FROM categories c                             -- Bảng chính: categories, bí danh c
    LEFT JOIN products p                          -- LEFT JOIN: giữ tất cả loại hàng kể cả không có SP
        ON c.category_id = p.category_id         -- Điều kiện nối: khóa ngoại trong products phải khớp khóa chính categories
    GROUP BY c.category_name                      -- Nhóm theo tên loại → COUNT hoạt động trên từng nhóm
    ORDER BY total_products DESC                  -- Sắp xếp giảm dần theo số sản phẩm
";

// $pdo->query($sql): thực thi câu SELECT không có tham số biến đổi
// Trả về đối tượng PDOStatement chứa kết quả
// Chỉ dùng query() khi SQL KHÔNG chứa dữ liệu do người dùng nhập
// (nếu có input người dùng → phải dùng prepare() + execute() để tránh SQL Injection)
$stmt = $pdo->query($sql);

// fetchAll(): lấy TẤT CẢ hàng kết quả, trả về mảng 2 chiều
// Ví dụ kết quả: [
//   ['category_name' => 'Điện thoại', 'total_products' => 3],
//   ['category_name' => 'Laptop',     'total_products' => 3],
//   ['category_name' => 'Phụ kiện',   'total_products' => 4],
// ]
$results = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <!-- Khai báo bộ mã ký tự UTF-8 để hiển thị tiếng Việt đúng -->
    <meta charset="UTF-8">
    <!-- Responsive: điều chỉnh viewport cho thiết bị di động -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tiêu đề tab trình duyệt -->
    <title>Bài 01 – Thống kê sản phẩm theo loại</title>
    <style>
        /* font-family: Arial → font không có serif, dễ đọc */
        /* margin: 30px → lề tứ phía 30px */
        /* background: #f9f9f9 → màu nền xám nhạt */
        body { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }

        /* Tiêu đề h2: màu xanh lá, đường viền trái 5px */
        h2   { color: #2e7d32; border-left: 5px solid #4CAF50; padding-left: 10px; }

        /* Bảng: xóa khoảng cách giữa ô (border-collapse:collapse) */
        /* width: 55% → chiếm 55% chiều rộng trang */
        /* border-radius: bo tròn góc; overflow:hidden để góc bo tròn hiệu lực */
        table { border-collapse: collapse; width: 55%; background: white;
                border-radius: 8px; overflow: hidden;
                box-shadow: 0 2px 8px rgba(0,0,0,.1); /* đổ bóng nhẹ */ }

        /* Ô th và td: viền, padding, canh trái */
        th, td { border: 1px solid #ddd; padding: 10px 15px; text-align: left; }

        /* Hàng tiêu đề: nền xanh, chữ trắng */
        th { background: #4CAF50; color: white; }

        /* Hàng chẵn: nền xanh rất nhạt (zebra striping) */
        tr:nth-child(even) { background: #f1f8f1; }

        /* Hover: đổi màu khi di chuột vào */
        tr:hover { background: #c8e6c9; }
    </style>
</head>
<body>
    <!-- Tiêu đề trang -->
    <h2>Bài 01: Thống kê số lượng sản phẩm trong từng loại hàng</h2>

    <!-- Nút quay lại trang chủ -->
    <p><a href="index.php" style="color:#4CAF50;font-size:14px">← Quay lại trang chủ</a></p>

    <table>
        <!-- THEAD: hàng tiêu đề cột -->
        <thead>
            <tr>
                <th>Loại hàng</th>
                <th>Số sản phẩm</th>
            </tr>
        </thead>

        <!-- TBODY: nội dung dữ liệu -->
        <tbody>
            <!-- foreach: lặp qua từng phần tử mảng $results -->
            <!-- $row là mỗi hàng kết quả, dạng mảng kết hợp -->
            <?php foreach ($results as $row): ?>
                <!-- Mỗi vòng lặp tạo ra 1 hàng <tr> trong bảng -->
                <tr>
                    <!-- htmlspecialchars(): chuyển ký tự &, <, >, " thành HTML entity -->
                    <!-- Ngăn chặn tấn công XSS (Cross-Site Scripting) -->
                    <!-- ENT_QUOTES: chuyển cả dấu nháy đơn và đôi -->
                    <td><?= htmlspecialchars($row['category_name']) ?></td>

                    <!-- $row['total_products']: là số nguyên, không cần htmlspecialchars -->
                    <td><?= $row['total_products'] ?></td>
                </tr>
            <!-- endforeach: kết thúc vòng lặp (cú pháp thay thế cho dấu '}') -->
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Hiển thị tổng số dòng kết quả -->
    <!-- count($results): đếm số phần tử mảng -->
    <p style="color:#888;font-size:13px;margin-top:8px">
        Tổng: <?= count($results) ?> loại hàng.
    </p>
</body>
</html>
