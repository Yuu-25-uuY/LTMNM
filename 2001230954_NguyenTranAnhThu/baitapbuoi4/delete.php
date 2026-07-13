<?php
require 'shared/connect.php';
session_start();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Check if exists
    $stmt = $conn->prepare("SELECT name FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch();

    if ($student) {
        $del = $conn->prepare("DELETE FROM students WHERE id = ?");
        $del->execute([$id]);
        $_SESSION['flash'] = 'Xóa sinh viên "' . htmlspecialchars($student['name']) . '" thành công!';
        $_SESSION['flash_type'] = 'success';
    } else {
        $_SESSION['flash'] = 'Sinh viên không tồn tại!';
        $_SESSION['flash_type'] = 'danger';
    }
}
header("Location: he_thong_tong_hop.php");
exit;
?>
