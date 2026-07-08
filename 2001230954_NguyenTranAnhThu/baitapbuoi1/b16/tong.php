<?php
if (isset($_GET['n']) && is_numeric($_GET['n'])) {
    $n = (int)$_GET['n'];
    $tong = 0;

    for ($i = 1; $i <= $n; $i++) {
        $tong += $i;
    }

    echo "Tổng các số từ 1 đến $n là: $tong";
} else {
    echo "Vui lòng nhập một số nguyên hợp lệ.";
}
?>