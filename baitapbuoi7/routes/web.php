<?php

use Illuminate\Support\Facades\Route; // Import class Route để sử dụng
use App\Http\Controllers\ArticleController; // Import controller vừa tạo để khai báo route
// 1. Route có tham số động
Route::get('/articles/page/{page}', function ($page) { // Định nghĩa route GET, {page} là tham số động trên URL
    return "Trang bài viết số: " . (int)$page; // Ép kiểu $page về số nguyên và trả về chuỗi hiển thị
})->whereNumber('page') // Ràng buộc (Regex): tham số 'page' bắt buộc phải là số
  ->name('articles.page'); // Đặt tên cho route là 'articles.page' để dễ dàng gọi lại sau này bằng hàm route()

// 2. Tham số tuỳ chọn + regex slug
Route::get('/articles/slug/{slug?}', function ($slug = 'khong-co-slug') { // {slug?} có dấu '?' nghĩa là tham số này có thể có hoặc không. Nếu không có, mặc định gán là 'khong-co-slug'
    return "Slug: " . $slug; // Trả về chuỗi hiển thị giá trị slug
})->where('slug', '[a-z0-9-]+'); // Ràng buộc Regex: tham số 'slug' chỉ được chứa các chữ cái thường, số và dấu gạch ngang '-'

// 3. Route group với prefix
Route::prefix('admin')->group(function () {
    Route::get('/articles', fn() => 'Quản trị bài viết')
        ->name('admin.articles.index');
});

// Route::resource tự động tạo ra 7 routes chuẩn tương ứng với 7 actions trong ArticleController. 
Route::resource('articles', ArticleController::class);

// Thêm route cho trang chủ để tự động chuyển hướng sang danh sách bài viết
Route::get('/', function () {
    return redirect()->route('articles.index');
});