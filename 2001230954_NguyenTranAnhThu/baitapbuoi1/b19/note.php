<?php
$file = 'note.txt';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['content'])) {
    $content = trim($_POST['content']);
    $line = date("Y-m-d H:i:s") . " | " . str_replace(["\r", "\n"], " ", $content) . PHP_EOL;
    file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Ghi chú</title></head>
<body>
  <form method="post">
    Nội dung: <textarea name="content" rows="4" cols="40"></textarea><br>
    <input type="submit" value="Lưu ghi chú">
  </form>

  <h3>Toàn bộ nội dung đã lưu:</h3>
  <pre><?php
    if (file_exists($file)) {
        echo htmlspecialchars(file_get_contents($file));
    } else {
        echo "Chưa có ghi chú nào.";
    }
  ?></pre>
</body>
</html>