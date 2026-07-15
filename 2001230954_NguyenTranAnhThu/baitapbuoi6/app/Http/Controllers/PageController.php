<?php

/*
|--------------------------------------------------------------------------
| PageController – Xử lý các trang nội dung tĩnh của ứng dụng
|--------------------------------------------------------------------------
| Tách riêng controller này thay vì gộp vào StudentController
| giúp code có tổ chức rõ ràng theo từng chức năng (Single Responsibility)
*/

// Khai báo namespace – xác định vị trí file trong thư mục app/Http/Controllers
namespace App\Http\Controllers;

// Kế thừa từ lớp Controller gốc của Laravel (nằm trong cùng namespace)
// Controller gốc cung cấp sẵn các tiện ích: middleware(), authorize(), v.v.
class PageController extends Controller
{
    // ==========================================================================
    // BÀI 7: Hiển thị trang "Giới thiệu khóa học"
    // ==========================================================================

    // public: cho phép Route gọi phương thức này từ bên ngoài lớp
    // function about(): tên phương thức mô tả rõ chức năng (trang about)
    public function about()
    {
        // view('about') → Laravel tìm và load file resources/views/about.blade.php
        // Không cần truyền dữ liệu vì trang about chỉ hiển thị nội dung tĩnh
        return view('about');
    }
}
