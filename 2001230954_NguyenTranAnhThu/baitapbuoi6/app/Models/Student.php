<?php

/*
|--------------------------------------------------------------------------
| Student Model – Đại diện cho bảng `students` trong cơ sở dữ liệu
|--------------------------------------------------------------------------
| Trong Eloquent ORM, mỗi Model ánh xạ tới một bảng trong DB:
|   - Model Student  ↔  Bảng students
|   - Một đối tượng Student  ↔  Một dòng (row) trong bảng students
|
| Quy ước đặt tên: Model viết hoa số ít → bảng viết thường số nhiều
|   Student → students (Laravel tự suy ra, không cần khai báo thêm)
*/

// Khai báo namespace – file này thuộc không gian tên App\Models
namespace App\Models;

// Import trait HasFactory – cho phép dùng cú pháp Student::factory() để tạo dữ liệu mẫu
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Import lớp Model gốc của Eloquent – cung cấp toàn bộ các phương thức ORM
// (create, find, where, orderBy, paginate, v.v.)
use Illuminate\Database\Eloquent\Model;

// Student kế thừa Model → tự động kết nối với bảng students trong CSDL
class Student extends Model
{
    // Kích hoạt trait HasFactory → cho phép dùng Student::factory()
    // Trait này sẽ tự tìm lớp StudentFactory trong database/factories/
    use HasFactory;

    // $fillable: danh sách các cột được phép ghi khi dùng create() hoặc fill()
    // ⚠ Bảo mật Mass Assignment: nếu không khai báo $fillable, Laravel sẽ từ chối
    //   việc ghi hàng loạt (để tránh hacker gửi thêm trường không mong muốn vào DB)
    protected $fillable = [
        'name',        // Họ tên sinh viên – kiểu string
        'email',       // Địa chỉ email – kiểu string, duy nhất trong bảng
        'age',         // Tuổi – kiểu integer, có thể null (nullable)
        'gender',      // Giới tính – chuỗi 'male' hoặc 'female', có thể null
        'class_name',  // Tên lớp học – thêm ở Bài 9, có thể null
    ];

    // Laravel tự động quản lý 2 cột: created_at và updated_at
    // → Không cần khai báo thêm vì Model kế thừa từ Eloquent đã xử lý sẵn
}