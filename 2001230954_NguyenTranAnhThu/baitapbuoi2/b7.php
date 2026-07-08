<?php
interface Downloadable {
    public function download();
}

class Book {
    protected $title;
    protected $author;
    protected $price;

    public function __construct($title, $author, $price) {
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
    }

    public function showInfo() {
        return "Sách: {$this->title} - Tác giả: {$this->author} - Giá: " .
               number_format($this->price) . " VND";
    }
}

class Ebook extends Book implements Downloadable {
    private $fileSize;

    public function __construct($title, $author, $price, $fileSize) {
        parent::__construct($title, $author, $price);
        $this->fileSize = $fileSize;
    }

    public function showInfo() {
        return parent::showInfo() . "<br>&rarr; Dung lượng file: {$this->fileSize} (Ebook)";
    }

    public function download() {
        return "Đang tải Ebook '{$this->title}' ({$this->fileSize})...";
    }
}

$result = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type   = $_POST['type'] ?? 'book';
    // Escape dữ liệu người dùng nhập trước khi đưa vào object / in ra HTML
    $title  = htmlspecialchars(trim($_POST['title'] ?? ''));
    $author = htmlspecialchars(trim($_POST['author'] ?? ''));
    $price  = (float)($_POST['price'] ?? 0);

    if ($type === 'ebook') {
        $fileSize = htmlspecialchars(trim($_POST['fileSize'] ?? ''));
        $obj = new Ebook($title, $author, $price, $fileSize);
        $result = $obj->showInfo() . "<br>" . $obj->download();
    } else {
        $obj = new Book($title, $author, $price);
        $result = $obj->showInfo();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Bài 07 - Book / Ebook</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 480px; margin: 40px auto; }
  input[type=text], input[type=number] { width: 100%; padding: 6px; margin: 4px 0 10px; box-sizing: border-box; }
  .result { padding: 10px; background: #eef; border-left: 4px solid #339; margin-top: 20px; }
</style>
<script>
  function toggleFileSize() {
      var type = document.querySelector('input[name="type"]:checked').value;
      document.getElementById('fileSizeRow').style.display = (type === 'ebook') ? 'block' : 'none';
  }
</script>
</head>
<body>
<h2>Bài 07: Quản lý sách (Book / Ebook)</h2>

<form method="post">
    Loại:
    <label><input type="radio" name="type" value="book" checked onclick="toggleFileSize()"> Book</label>
    <label><input type="radio" name="type" value="ebook" onclick="toggleFileSize()"> Ebook</label><br>

    Tên sách:
    <input type="text" name="title" required>

    Tác giả:
    <input type="text" name="author" required>

    Giá (VND):
    <input type="number" name="price" min="0" required>

    <div id="fileSizeRow" style="display:none;">
        Dung lượng file (VD: 5MB):
        <input type="text" name="fileSize">
    </div>

    <input type="submit" value="Tạo sách">
</form>

<?php if (!empty($result)): ?>
    <div class="result"><?= $result ?></div>
<?php endif; ?>

</body>
</html>