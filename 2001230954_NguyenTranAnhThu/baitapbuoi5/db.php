<?php
// ============================================================
// FILE: db.php
// MỤC ĐÍCH: Kết nối cơ sở dữ liệu MySQL bằng PDO
// File này được include() vào TẤT CẢ các file bài tập khác
// ============================================================

// --- THÔNG TIN KẾT NỐI ---
// Địa chỉ server MySQL (Laragon chạy MySQL trên máy cục bộ)
$host = 'localhost';

// Tên cơ sở dữ liệu đã tạo bằng câu lệnh CREATE DATABASE
$dbname = 'lab3_shop';

// Tên tài khoản đăng nhập MySQL (Laragon mặc định là 'root')
$user = 'root';

// Mật khẩu MySQL (Laragon mặc định để trống '')
$pass = '';

// --- KHỐI TRY-CATCH: xử lý lỗi kết nối ---
// try{} chứa code có thể gây lỗi
// Nếu xảy ra lỗi bên trong try{}, PHP nhảy ngay xuống catch{}
try {
    // Tạo đối tượng PDO (PHP Data Objects)
    // PDO là giao diện chuẩn để PHP giao tiếp với nhiều loại CSDL
    // Tham số 1 (DSN - Data Source Name): chỉ định loại DB, host, tên DB, encoding
    //   - 'mysql:'    : loại CSDL là MySQL
    //   - 'host=...'  : địa chỉ server
    //   - 'dbname=...' : tên cơ sở dữ liệu
    //   - 'charset=utf8mb4' : mã hóa UTF-8 đầy đủ (hỗ trợ tiếng Việt và emoji)
    // Tham số 2: tên đăng nhập
    // Tham số 3: mật khẩu
    // Tham số 4: mảng tùy chọn (options)
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            // Chế độ xử lý lỗi: ERRMODE_EXCEPTION
            // Khi có lỗi SQL, PDO sẽ ném ra Exception thay vì im lặng
            // → Dễ phát hiện và debug lỗi hơn
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            // Chế độ fetch mặc định: FETCH_ASSOC
            // Kết quả truy vấn trả về dạng mảng kết hợp ['tên_cột' => 'giá_trị']
            // Ví dụ: $row['name'], $row['price']
            // (thay vì mảng số $row[0], $row[1])
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

// catch(PDOException $e): bắt lỗi kết nối CSDL
// PDOException là lớp lỗi riêng của PDO
// $e là đối tượng chứa thông tin lỗi
} catch (PDOException $e) {
    // die(): dừng toàn bộ script PHP ngay lập tức
    // $e->getMessage(): lấy chuỗi mô tả lỗi từ đối tượng exception
    // htmlspecialchars(): chuyển ký tự đặc biệt thành HTML entity, tránh XSS
    die("<p style='color:red;font-family:monospace'>Kết nối CSDL thất bại: "
        . htmlspecialchars($e->getMessage()) . "</p>");
}
// Sau dòng này, biến $pdo đã sẵn sàng để thực thi các truy vấn SQL
?>
