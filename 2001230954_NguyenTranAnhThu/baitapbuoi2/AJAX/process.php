<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? 'Khách';
    $age = $_POST['age'] ?? '0';
    echo "Server phản hồi: Xin chào " . $name . ", bạn " . $age . " tuổi.";
}
?>