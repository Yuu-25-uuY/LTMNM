<?php
session_start();
require 'autoload.php';

use App\Students\Student;

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

// Xóa toàn bộ danh sách
if (isset($_GET['clear'])) {
    $_SESSION['students'] = [];
    header('Location: index.php');
    exit;
}

// Thêm sinh viên mới từ form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['students'][] = [
        'name'      => trim($_POST['name'] ?? ''),
        'age'       => (int)($_POST['age'] ?? 0),
        'studentID' => trim($_POST['studentID'] ?? ''),
    ];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Bài 08 - Quản lý sinh viên</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 480px; margin: 40px auto; }
  input[type=text], input[type=number] { width: 100%; padding: 6px; margin: 4px 0 10px; box-sizing: border-box; }
  ul { padding-left: 20px; }
  li { margin-bottom: 6px; }
</style>
</head>
<body>
<h2>Bài 08: Quản lý sinh viên (namespace + autoloading)</h2>

<form method="post">
    Họ tên:
    <input type="text" name="name" required>
    Tuổi:
    <input type="number" name="age" min="1" required>
    Mã sinh viên:
    <input type="text" name="studentID" required>
    <input type="submit" value="Thêm sinh viên">
</form>

<h3>Danh sách sinh viên</h3>
<?php if (empty($_SESSION['students'])): ?>
    <p>Chưa có sinh viên nào.</p>
<?php else: ?>
    <ul>
    <?php foreach ($_SESSION['students'] as $sv): ?>
        <?php
        // Dựng lại object Student thật sự từ dữ liệu đã lưu, rồi gọi display()
        $student = new Student(
            htmlspecialchars($sv['name']),
            $sv['age'],
            htmlspecialchars($sv['studentID'])
        );
        ?>
        <li><?= $student->display() ?></li>
    <?php endforeach; ?>
    </ul>
    <p><a href="?clear=1">Xóa toàn bộ danh sách</a></p>
<?php endif; ?>

</body>
</html>