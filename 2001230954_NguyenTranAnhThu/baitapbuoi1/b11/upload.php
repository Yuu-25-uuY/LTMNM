<?php
if (isset($_FILES['avatar'])) {
    $f = $_FILES['avatar'];

    if ($f['error'] === 0) {
        $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array(strtolower($ext), $allowed)) {
            echo "Chỉ cho phép file ảnh.";
            exit;
        }

        // Thư mục đích — dùng __DIR__ để luôn trỏ đúng vị trí file php này
        $uploadDir = __DIR__ . '/uploads/';

        // Tự tạo thư mục nếu chưa có
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $target = $uploadDir . time() . "_" . basename($f['name']);

        if (move_uploaded_file($f['tmp_name'], $target)) {
            echo "Upload thành công!<br>";
            echo "<img src='uploads/" . basename($target) . "' style='max-width:300px;'>";
        } else {
            echo "Không thể di chuyển file. Kiểm tra lại đường dẫn: $target";
        }
    } else {
        echo "Lỗi upload: " . $f['error'];
    }
} else {
    echo "Không có file được gửi.";
}
?>