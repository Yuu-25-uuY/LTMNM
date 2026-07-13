<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LTMNM - Bài 4: PDO & MySQL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .exercise-card { transition: transform 0.2s, box-shadow 0.2s; }
        .exercise-card:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    </style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"></head>
<body class="bg-light">

<div class="container mt-5 mb-5" style="max-width: 900px;">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-primary">Hệ Thống Quản Lý Sinh Viên</h2>
        <p class="text-muted">Tổng hợp 11 bài tập PHP & PDO - Lập trình mạng mã nguồn mở</p>
    </div>

    <!-- Nút dẫn sang trang tổng hợp -->
    <div class="text-center mb-5">
        <a href="he_thong_tong_hop.php" class="btn btn-lg btn-success shadow-lg px-5 py-3 rounded-pill fw-bold" style="font-size: 1.2rem; transition: transform 0.2s;">
            <i class="bi bi-star-fill text-warning me-2"></i> TRẢI NGHIỆM HỆ THỐNG QUẢN LÝ HỢP NHẤT <i class="bi bi-arrow-right-circle ms-2"></i>
        </a>
    </div>

    <!-- Hướng dẫn chạy -->
    <div class="alert alert-info shadow-sm">
        <h5 class="alert-heading fw-bold">🚀 Hướng dẫn chạy lần đầu:</h5>
        <ol class="mb-0">
            <li>Bật <strong>Laragon</strong> (chạy Apache và MySQL).</li>
            <li>Đảm bảo CSDL <strong>labdb</strong> đã được tạo. Nếu chưa, click vào <strong>Bài tập 02</strong> để lấy mã SQL.</li>
            <li>Các bài tập đã được chia vào từng thư mục riêng biệt để chạy độc lập, không bị lỗi xung đột giao diện.</li>
        </ol>
    </div>

    <!-- Danh sách bài tập -->
    <div class="row row-cols-1 row-cols-md-2 g-4 mt-2">
        <!-- BT01 -->
        <div class="col">
            <a href="bt01_ket_noi/index.php" class="text-decoration-none text-dark">
                <div class="card h-100 exercise-card border-primary border-opacity-50">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Bài tập 01</h5>
                        <p class="card-text">Kết nối tới CSDL MySQL bằng PDO, cấu hình Exception.</p>
                    </div>
                </div>
            </a>
        </div>
        
        <!-- BT02 -->
        <div class="col">
            <a href="bt02_tao_bang/index.php" class="text-decoration-none text-dark">
                <div class="card h-100 exercise-card border-primary border-opacity-50">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Bài tập 02</h5>
                        <p class="card-text">Tạo bảng <code>students</code> và chèn dữ liệu mẫu (Kèm mã SQL).</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- BT03 -->
        <div class="col">
            <a href="bt03_danh_sach/index.php" class="text-decoration-none text-dark">
                <div class="card h-100 exercise-card border-success border-opacity-50">
                    <div class="card-body">
                        <h5 class="card-title text-success">Bài tập 03</h5>
                        <p class="card-text">Hiển thị danh sách sinh viên từ CSDL ra table HTML.</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- BT04 -->
        <div class="col">
            <a href="bt04_them/index.php" class="text-decoration-none text-dark">
                <div class="card h-100 exercise-card border-success border-opacity-50">
                    <div class="card-body">
                        <h5 class="card-title text-success">Bài tập 04</h5>
                        <p class="card-text">Thêm sinh viên mới, kiểm tra dữ liệu và email trùng lặp.</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- BT05 & 06 (Gộp chung với Danh sách vì là Thao tác) -->
        <div class="col">
            <a href="bt03_danh_sach/index.php" class="text-decoration-none text-dark">
                <div class="card h-100 exercise-card border-warning border-opacity-50">
                    <div class="card-body">
                        <h5 class="card-title text-warning">Bài tập 05 & 06</h5>
                        <p class="card-text">Cập nhật và Xóa sinh viên (Tích hợp nút Sửa/Xóa trong Danh sách).</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- BT07 -->
        <div class="col">
            <a href="bt07_phan_trang/index.php" class="text-decoration-none text-dark">
                <div class="card h-100 exercise-card border-info border-opacity-50">
                    <div class="card-body">
                        <h5 class="card-title text-info">Bài tập 07</h5>
                        <p class="card-text">Tìm kiếm và Phân trang danh sách sinh viên (OFFSET & LIMIT).</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- BT08 -->
        <div class="col">
            <a href="bt08_birthday/index.php" class="text-decoration-none text-dark">
                <div class="card h-100 exercise-card border-secondary border-opacity-50">
                    <div class="card-body">
                        <h5 class="card-title text-secondary">Bài tập 08</h5>
                        <p class="card-text">Thêm cột <code>birthday</code> và làm form cập nhật ngày sinh.</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- BT09 -->
        <div class="col">
            <a href="bt09_tim_kiem/index.php" class="text-decoration-none text-dark">
                <div class="card h-100 exercise-card border-secondary border-opacity-50">
                    <div class="card-body">
                        <h5 class="card-title text-secondary">Bài tập 09</h5>
                        <p class="card-text">Form tìm kiếm sinh viên theo tên (Sử dụng <code>LIKE</code>).</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- BT10 -->
        <div class="col">
            <a href="bt10_prepared/index.php" class="text-decoration-none text-dark">
                <div class="card h-100 exercise-card border-danger border-opacity-50">
                    <div class="card-body">
                        <h5 class="card-title text-danger">Bài tập 10</h5>
                        <p class="card-text">Mô phỏng Prepared Statement chống SQL Injection.</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- BT11 -->
        <div class="col">
            <a href="bt11_sap_xep/index.php" class="text-decoration-none text-dark">
                <div class="card h-100 exercise-card border-dark border-opacity-50">
                    <div class="card-body">
                        <h5 class="card-title text-dark">Bài tập 11</h5>
                        <p class="card-text">Sắp xếp dữ liệu sinh viên tăng/giảm theo từng cột.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Footer -->
    <hr class="mt-5">
    <p class="text-muted text-center small">2001230954 – Nguyễn Trần Anh Thư | LTMNM Buổi 4 | Cơ sở dữ liệu: labdb</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
