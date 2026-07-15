<?php

/*
|--------------------------------------------------------------------------
| HelloRouteTest – Test đơn vị/tính năng cho Route (Bài 11)
|--------------------------------------------------------------------------
| Laravel dùng PHPUnit (và Pest) để viết test tự động.
| Lớp này thuộc loại Feature Test (Kiểm thử tính năng) - test toàn bộ luồng
| từ HTTP Request đến HTTP Response.
|
| Lệnh chạy test: php artisan test
*/

// Khai báo namespace – file thuộc thư mục tests/Feature
namespace Tests\Feature;

// Import TestCase gốc của thư mục tests
use Tests\TestCase;

// Lớp HelloRouteTest kế thừa TestCase (khởi tạo app Laravel ảo khi test)
class HelloRouteTest extends TestCase
{
    /**
     * Tên hàm test thường bắt đầu bằng chữ "test_" (quy ước của PHPUnit)
     * Hoặc dùng docblock @test. Ở đây dùng tiền tố test_
     * 
     * Mục tiêu: Kiểm tra Route GET /hello có trả về đúng mã 200 và chuỗi chào mừng không.
     */
    public function test_hello_route_returns_correct_response(): void
    {
        // ==========================================
        // 1. Thực thi hành động (Act)
        // ==========================================
        
        // $this->get('/hello'): Gửi một yêu cầu HTTP GET (ảo) tới đường dẫn '/hello'
        // Hàm này không mở trình duyệt mà giả lập request ngay trong bộ nhớ của Laravel.
        // Trả về một đối tượng Response
        $response = $this->get('/hello');

        // ==========================================
        // 2. Xác thực kết quả (Assert)
        // ==========================================

        // assertStatus(200): Kiểm tra HTTP status code trả về có phải là 200 (OK - Thành công) hay không.
        // Nếu route bị lỗi 500 hoặc 404, test này sẽ thất bại.
        $response->assertStatus(200);

        // assertSee('...'): Kiểm tra nội dung (body) của response trả về
        // có chứa chính xác chuỗi văn bản 'Xin chào Laravel 12!' hay không.
        $response->assertSee('Xin chào Laravel 12!');
    }
}