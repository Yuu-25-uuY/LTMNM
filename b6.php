<?php
session_start();

class BankAccount {
    private $accountNumber;
    private $ownerName;
    private $balance;

    public function __construct($accountNumber, $ownerName, $initialBalance = 0) {
        $this->accountNumber = $accountNumber;
        $this->ownerName = $ownerName;
        $this->balance = $initialBalance;
    }

    public function deposit($amount) {
        if ($amount <= 0) return "Số tiền nạp phải lớn hơn 0.";
        $this->balance += $amount;
        return "Nạp thành công " . number_format($amount) . " VND.";
    }

    public function withdraw($amount) {
        if ($amount <= 0) return "Số tiền rút phải lớn hơn 0.";
        if ($amount > $this->balance) {
            return "Số dư không đủ để rút " . number_format($amount) . " VND.";
        }
        $this->balance -= $amount;
        return "Rút thành công " . number_format($amount) . " VND.";
    }

    public function getBalance() { return $this->balance; }

    public function showBalance() {
        return "Tài khoản {$this->accountNumber} ({$this->ownerName}) — Số dư: " .
               number_format($this->balance) . " VND";
    }
}

$message = '';

// Reset tài khoản (tạo lại từ đầu)
if (isset($_GET['reset'])) {
    unset($_SESSION['account']);
    header('Location: bai06.php');
    exit;
}

// Bước 1: Tạo tài khoản mới từ form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $_SESSION['account'] = [
        'accountNumber' => trim($_POST['accountNumber']),
        'ownerName'     => trim($_POST['ownerName']),
        'balance'       => (float)($_POST['initialBalance'] ?? 0),
    ];
    $message = "Đã tạo tài khoản mới.";
}

// Bước 2: Nạp / rút tiền trên tài khoản đã có trong session
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && in_array($_POST['action'] ?? '', ['deposit', 'withdraw'])
    && isset($_SESSION['account'])) {

    // Dựng lại object từ dữ liệu đang lưu trong session
    $acc = new BankAccount(
        $_SESSION['account']['accountNumber'],
        $_SESSION['account']['ownerName'],
        $_SESSION['account']['balance']
    );

    $amount = (float)($_POST['amount'] ?? 0);

    $message = ($_POST['action'] === 'deposit')
        ? $acc->deposit($amount)
        : $acc->withdraw($amount);

    // Lưu số dư mới nhất trở lại session
    $_SESSION['account']['balance'] = $acc->getBalance();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Bài 06 - BankAccount</title>
<style>
  body { font-family: Arial, sans-serif; max-width: 480px; margin: 40px auto; }
  fieldset { margin-bottom: 20px; padding: 15px; }
  input[type=text], input[type=number] { width: 100%; padding: 6px; margin: 4px 0 10px; box-sizing: border-box; }
  button, input[type=submit] { padding: 8px 16px; margin-right: 8px; cursor: pointer; }
  .msg { padding: 10px; background: #eef; border-left: 4px solid #339; margin-bottom: 15px; }
</style>
</head>
<body>
<h2>Bài 06: Quản lý tài khoản ngân hàng</h2>

<?php if (!empty($message)): ?>
    <div class="msg"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if (!isset($_SESSION['account'])): ?>

    <fieldset>
        <legend>Tạo tài khoản mới</legend>
        <form method="post">
            <input type="hidden" name="action" value="create">
            Số tài khoản:
            <input type="text" name="accountNumber" required>
            Tên chủ tài khoản:
            <input type="text" name="ownerName" required>
            Số dư ban đầu (VND):
            <input type="number" name="initialBalance" value="0" min="0">
            <input type="submit" value="Tạo tài khoản">
        </form>
    </fieldset>

<?php else: ?>

    <fieldset>
        <legend>Thông tin tài khoản</legend>
        Số tài khoản: <strong><?= htmlspecialchars($_SESSION['account']['accountNumber']) ?></strong><br>
        Chủ tài khoản: <strong><?= htmlspecialchars($_SESSION['account']['ownerName']) ?></strong><br>
        Số dư hiện tại: <strong><?= number_format($_SESSION['account']['balance']) ?> VND</strong>
    </fieldset>

    <fieldset>
        <legend>Nạp / Rút tiền</legend>
        <form method="post">
            Số tiền (VND):
            <input type="number" name="amount" min="1" required>
            <button type="submit" name="action" value="deposit">Nạp tiền</button>
            <button type="submit" name="action" value="withdraw">Rút tiền</button>
        </form>
    </fieldset>

    <p><a href="?reset=1">Tạo tài khoản khác (reset)</a></p>

<?php endif; ?>

</body>
</html>