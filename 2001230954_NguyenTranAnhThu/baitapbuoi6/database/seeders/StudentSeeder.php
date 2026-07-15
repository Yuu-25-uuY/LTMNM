<?php

/*
|--------------------------------------------------------------------------
| StudentSeeder – Chèn dữ liệu mẫu vào bảng `students` (Bài 4 & 9)
|--------------------------------------------------------------------------
| Seeder dùng để thêm dữ liệu ban đầu hoặc dữ liệu test vào DB.
| Nó gọi Factory để sinh ra số lượng bản ghi mong muốn.
|
| Lệnh chạy seeder riêng lẻ: php artisan db:seed --class=StudentSeeder
*/

// Khai báo namespace – file thuộc thư mục database/seeders
namespace Database\Seeders;

// Import Model Student để thao tác với bảng students
use App\Models\Student;

// Import lớp Seeder gốc của Laravel
use Illuminate\Database\Seeder;

// Khai báo lớp StudentSeeder kế thừa Seeder
class StudentSeeder extends Seeder
{
    /**
     * run(): Phương thức được gọi khi thực thi lệnh seed
     * Nơi chứa logic sinh/chèn dữ liệu vào cơ sở dữ liệu
     */
    public function run(): void
    {
        // Gọi factory của model Student
        // ->count(20): Sinh ra 20 bản ghi (thay vì 10 như bài 4, bài 9 yêu cầu 20)
        // ->create(): Lưu trực tiếp 20 bản ghi này vào cơ sở dữ liệu (thực thi câu lệnh INSERT INTO)
        Student::factory()->count(20)->create();
    }
}
