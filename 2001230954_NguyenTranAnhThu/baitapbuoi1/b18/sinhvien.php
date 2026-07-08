<?php
// Danh sách sinh viên: mảng các mảng kết hợp
$dsSinhVien = [
    ['ten' => 'Nguyễn Văn A', 'diem' => 7.5],
    ['ten' => 'Trần Thị B',   'diem' => 9.0],
    ['ten' => 'Lê Văn C',     'diem' => 6.8],
    ['ten' => 'Phạm Thị D',   'diem' => 8.2],
];

// Hàm tìm sinh viên có điểm cao nhất
function timSinhVienDiemCaoNhat($ds) {
    $caoNhat = $ds[0];
    foreach ($ds as $sv) {
        if ($sv['diem'] > $caoNhat['diem']) {
            $caoNhat = $sv;
        }
    }
    return $caoNhat;
}

// Hàm in danh sách
function inDanhSach($ds) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Họ tên</th><th>Điểm</th></tr>";
    foreach ($ds as $sv) {
        echo "<tr><td>" . htmlspecialchars($sv['ten']) . "</td><td>{$sv['diem']}</td></tr>";
    }
    echo "</table>";
}

echo "<h3>Danh sách sinh viên</h3>";
inDanhSach($dsSinhVien);

$svGioiNhat = timSinhVienDiemCaoNhat($dsSinhVien);
echo "<h3>Sinh viên có điểm cao nhất</h3>";
echo "Họ tên: " . htmlspecialchars($svGioiNhat['ten']) . " — Điểm: {$svGioiNhat['diem']}";
?>