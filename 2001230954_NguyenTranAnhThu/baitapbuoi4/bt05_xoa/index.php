<?php
// Bài tập 05: Xóa sinh viên theo id – Prepared Statement
require '../shared/connect.php';
session_start();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Lấy tên sinh viên để hiển thị thông báo
    $stmtName = $conn->prepare("SELECT name FROM students WHERE id = ?");
    $stmtName->execute([$id]);
    $student = $stmtName->fetch();

    if ($student) {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['flash'] = 'Xóa sinh viên "' . htmlspecialchars($student['name']) . '" thành công!';
    } else {
        $_SESSION['flash'] = 'Sinh viên không tồn tại!';
    }
}

// Redirect về danh sách
header("Location: ../bt03_danh_sach/index.php");
exit;
?>
