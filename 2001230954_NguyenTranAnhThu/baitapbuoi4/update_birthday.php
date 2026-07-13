<?php
require 'shared/connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['birthday'])) {
    $id = (int)$_POST['id'];
    $birthday = $_POST['birthday'] === '' ? null : $_POST['birthday'];

    $stmt = $conn->prepare("UPDATE students SET birthday = ? WHERE id = ?");
    $stmt->execute([$birthday, $id]);
    
    $_SESSION['flash'] = 'Cập nhật ngày sinh thành công!';
    $_SESSION['flash_type'] = 'success';
}

// Giữ nguyên các query params (page, keyword, sort) khi redirect
$redirectUrl = 'index.php?' . http_build_query(array_diff_key($_GET, array_flip(['id', 'birthday'])));
header("Location: $redirectUrl");
exit;
?>
