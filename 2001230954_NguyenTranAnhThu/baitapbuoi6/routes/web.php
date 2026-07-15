<?php

/*
|--------------------------------------------------------------------------
| routes/web.php – Định nghĩa tất cả các Route của ứng dụng
|--------------------------------------------------------------------------
| Mỗi Route ánh xạ một URL (đường dẫn) tới một hành động xử lý cụ thể.
| Laravel đọc file này khi khởi động và đăng ký toàn bộ các URL hợp lệ.
*/

// Import lớp Route – cung cấp các phương thức để đăng ký route (get, post, put, delete…)
use Illuminate\Support\Facades\Route;

// Import controller xử lý logic liên quan đến sinh viên
use App\Http\Controllers\StudentController;

// Import controller xử lý các trang nội dung chung (về, giới thiệu…)
use App\Http\Controllers\PageController;


// ============================================================
// ROUTE GỐC – Trang chủ mặc định khi truy cập vào "/"
// ============================================================
Route::get('/', function () {
    // Trả về view welcome.blade.php (trang chào mừng mặc định của Laravel)
    return view('welcome');
});


// ============================================================
// BÀI 2: Các route trả về dữ liệu trực tiếp (không qua controller)
// ============================================================

// Route GET /hello – Trả về chuỗi văn bản chào mừng
Route::get('/hello', function () {
    return 'Xin chào Laravel 12!'; // Trả thẳng chuỗi ra trình duyệt
});

// Route GET /time – Trả về giờ và ngày hiện tại của máy chủ
Route::get('/time', function () {
    // now() trả về đối tượng Carbon (thư viện xử lý thời gian)
    // ->format('H:i:s d/m/Y') định dạng: giờ:phút:giây ngày/tháng/năm
    return now()->format('H:i:s d/m/Y');
});

// Route GET /sum/{a}/{b} – Nhận 2 tham số trên URL và trả về tổng
// {a} và {b} là các tham số động (wildcard) – sẽ được truyền vào hàm
Route::get('/sum/{a}/{b}', function ($a, $b) {
    // is_numeric() kiểm tra xem giá trị có phải số hay không
    // Dùng || (hoặc): nếu một trong hai không phải số thì trả lỗi
    if (!is_numeric($a) || !is_numeric($b)) {
        // response() tạo HTTP response tùy chỉnh
        // Tham số 2 (400) là HTTP status code: "Bad Request" – yêu cầu không hợp lệ
        return response('Tham số phải là số nguyên', 400);
    }
    // (int) ép kiểu về số nguyên rồi cộng lại → trả kết quả ra trình duyệt
    return (int)$a + (int)$b;
});


// ============================================================
// BÀI 3: Danh sách sinh viên từ mảng tĩnh (không cần DB)
// ============================================================

// Route GET /students → gọi phương thức index() trong StudentController
// Cú pháp [ControllerClass::class, 'tênPhươngThức']
Route::get('/students', [StudentController::class, 'index']);


// ============================================================
// BÀI 4 & 6: Danh sách sinh viên lấy từ CSDL (Eloquent) + lọc giới tính
// ============================================================

// Route GET /students/db → gọi phương thức indexDb() trong StudentController
Route::get('/students/db', [StudentController::class, 'indexDb']);


// ============================================================
// BÀI 5: So sánh mảng tĩnh và dữ liệu từ CSDL trên cùng trang
// ============================================================

// Route GET /students/combined → gọi phương thức combined()
Route::get('/students/combined', [StudentController::class, 'combined']);


// ============================================================
// BÀI 7: Trang "Giới thiệu khóa học" – dùng PageController
// ============================================================

// Route GET /about → gọi phương thức about() trong PageController
Route::get('/about', [PageController::class, 'about']);


// ============================================================
// BÀI 8: Form tạo sinh viên mới – cần 2 route (GET + POST)
// ============================================================

// Route GET /students/create → hiển thị form thêm sinh viên (phương thức create)
// ⚠ Route này phải khai báo TRƯỚC /students/{id} để Laravel không nhầm 'create' là tham số id
Route::get('/students/create', [StudentController::class, 'create']);

// Route POST /students → nhận dữ liệu từ form gửi lên và lưu vào DB (phương thức store)
// Dùng POST vì đây là hành động gửi dữ liệu (không phải đọc) → an toàn hơn GET
Route::post('/students', [StudentController::class, 'store']);