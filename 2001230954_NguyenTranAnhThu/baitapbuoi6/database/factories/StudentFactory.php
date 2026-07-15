<?php

/*
|--------------------------------------------------------------------------
| StudentFactory – Tạo dữ liệu mẫu (fake data) cho model Student (Bài 4 & 9)
|--------------------------------------------------------------------------
| Factory dùng thư viện Faker (fake()) để sinh dữ liệu ngẫu nhiên.
| Mục đích: tạo nhanh nhiều bản ghi test mà không phải nhập tay.
|
| Cách dùng:
|   Student::factory()->create()          – tạo 1 bản ghi vào DB
|   Student::factory()->count(20)->create() – tạo 20 bản ghi vào DB
|   Student::factory()->make()            – tạo đối tượng nhưng KHÔNG lưu vào DB
*/

// Khai báo namespace – Factory nằm trong namespace Database\Factories
namespace Database\Factories;

// Import lớp Factory gốc của Eloquent – lớp cha chứa logic tạo dữ liệu mẫu
use Illuminate\Database\Eloquent\Factories\Factory;

// Lớp StudentFactory kế thừa Factory
// Laravel tự động liên kết lớp này với Model Student
// (theo quy ước: StudentFactory → Student model)
class StudentFactory extends Factory
{
    /**
     * definition(): Định nghĩa dữ liệu mẫu cho một bản ghi Student
     * Phương thức này được gọi mỗi khi factory tạo ra một sinh viên mới
     *
     * @return array Mảng chứa các cặp [tên_cột => giá_trị_mẫu]
     */
    public function definition(): array
    {
        return [
            // fake()->name(): Tạo tên người ngẫu nhiên theo locale en_US (mặc định)
            // Ví dụ: "John Doe", "Jane Smith", ...
            'name'       => fake()->name(),

            // fake()->unique(): Đảm bảo mỗi lần gọi factory, email là duy nhất
            // ->safeEmail(): Tạo email có định dạng hợp lệ và an toàn (không spam thật)
            // Ví dụ: "user.1234@example.com", "test.abc@example.net"
            'email'      => fake()->unique()->safeEmail(),

            // fake()->randomElement([...]): Chọn ngẫu nhiên 1 phần tử từ mảng cho trước
            // Lớp học sẽ là một trong: '12A1', '12A2', '12A3', '12A4'
            // Bài 9 thêm cột này vào để mở rộng thông tin sinh viên
            'class_name' => fake()->randomElement(['12A1', '12A2', '12A3', '12A4']),

            // fake()->numberBetween(16, 25): Tạo số nguyên ngẫu nhiên trong khoảng [16, 25]
            // Tuổi sinh viên thường từ 16 đến 25 tuổi
            'age'        => fake()->numberBetween(16, 25),

            // fake()->randomElement(['male', 'female']): Chọn ngẫu nhiên giới tính
            // Xác suất 50/50 giữa male và female
            'gender'     => fake()->randomElement(['male', 'female']),
        ];
    }
}