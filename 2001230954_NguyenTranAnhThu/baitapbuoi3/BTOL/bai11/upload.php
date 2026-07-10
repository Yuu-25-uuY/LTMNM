<?php
if (isset($_FILES['avatar'])) {
    $f = $_FILES['avatar']; // Lấy thông tin file
    if ($f['error'] === 0) { // Kiểm tra lỗi (0 là không lỗi)
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION); // Lấy đuôi file
        $allowed = ['jpg','jpeg','png','gif'];
        if (!in_array(strtolower($ext), $allowed)) { die("Chỉ cho phép ảnh."); }
        
        // Tạo đường dẫn mới, dùng time() để tránh trùng tên file
        $target = 'uploads/' . time() . "_" . basename($f['name']);
        
        // Di chuyển file từ thư mục tạm vào thư mục lưu trữ
        if (move_uploaded_file($f['tmp_name'], $target)) {
            echo "Upload thành công!<br><img src='$target' style='max-width:300px;'>";
        } else { echo "Không thể di chuyển file."; }
    }
}
?>