<?php
function upperCaseStr($s) {
    return mb_strtoupper($s, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['text'])) {
    $ketQua = upperCaseStr($_POST['text']);
    echo "Kết quả: " . htmlspecialchars($ketQua);
}
?>
<form method="post">
  Nhập chuỗi: <input type="text" name="text">
  <input type="submit" value="Chuyển in hoa">
</form>