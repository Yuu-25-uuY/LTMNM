<?php
// Kiểm tra nếu request là POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // htmlspecialchars: tránh lỗi bảo mật XSS (chuyển ký tự đặc biệt thành mã HTML)
    // trim: xóa khoảng trắng thừa ở đầu và cuối
    $hoten = htmlspecialchars(trim($_POST['hoten'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    
    echo "Họ tên: $hoten<br>Email: $email<br>Phone: $phone";
} else {
    echo "Phải gửi dữ liệu bằng phương thức POST.";
}
?>