<?php
require 'shared/connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || $email === '') {
        $_SESSION['flash'] = 'Vui lòng nhập đủ Họ tên và Email!';
        $_SESSION['flash_type'] = 'danger';
    } else {
        // Kiểm tra email trùng
        $check = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $_SESSION['flash'] = 'Email đã tồn tại!';
            $_SESSION['flash_type'] = 'danger';
        } else {
            $stmt = $conn->prepare("INSERT INTO students (name, email, phone) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $phone]);
            $_SESSION['flash'] = 'Thêm sinh viên thành công!';
            $_SESSION['flash_type'] = 'success';
        }
    }
}

header("Location: he_thong_tong_hop.php");
exit;
?>
