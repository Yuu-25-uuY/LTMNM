<?php
/**
 * shared/connect.php – Kết nối PDO dùng chung cho tất cả bài tập
 * BT01: Kết nối tới CSDL bằng PDO
 */
$dsn      = "mysql:host=localhost;dbname=labdb;charset=utf8mb4";
$username = "root";
$password = "";

try {
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE,         PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('<div style="color:#dc3545;padding:16px;font-family:sans-serif;border:1px solid #dc3545;border-radius:6px;margin:16px">'
        . '❌ Kết nối CSDL thất bại: ' . htmlspecialchars($e->getMessage())
        . '</div>');
}
?>
