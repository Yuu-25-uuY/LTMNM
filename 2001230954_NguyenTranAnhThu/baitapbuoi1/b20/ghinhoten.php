<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ten'])) {
    // Lưu cookie 30 ngày
    setcookie('ten', $_POST['ten'], time() + 30 * 24 * 3600, '/');
    header('Location: ghinhoten.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Ghi nhớ tên</title></head>
<body>
<?php if (isset($_COOKIE['ten'])): ?>
    <h3>Chào mừng bạn quay lại, <?= htmlspecialchars($_COOKIE['ten']) ?>!</h3>
<?php else: ?>
    <h3>Lần đầu ghé thăm — vui lòng cho biết tên bạn:</h3>
    <form method="post">
        Tên của bạn: <input type="text" name="ten">
        <input type="submit" value="Lưu">
    </form>
<?php endif; ?>
</body>
</html>