<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['note'])) {
    // Tạo định dạng dòng: thời gian | nội dung
    // str_replace: xóa các ký tự xuống dòng hoặc dấu | để dữ liệu không bị vỡ cấu trúc
    $line = date("Y-m-d H:i:s") . " | " . str_replace(["\r","\n","|"],"",trim($_POST['note'])) . PHP_EOL;
    
    // file_put_contents: ghi vào file
    // FILE_APPEND: ghi tiếp vào cuối file, không xóa nội dung cũ
    // LOCK_EX: khóa file khi đang ghi để tránh xung đột
    file_put_contents('data/data.txt', $line, FILE_APPEND | LOCK_EX);
    
    echo "Đã lưu.<hr>Toàn bộ nội dung:<br><pre>" . htmlspecialchars(file_get_contents('data/data.txt')) . "</pre>";
} else { echo "Vui lòng nhập nội dung."; }
?>