<?php

/*
|--------------------------------------------------------------------------
| Migration: Tạo bảng students (Bài 4)
|--------------------------------------------------------------------------
| Migration là công cụ kiểm soát phiên bản cơ sở dữ liệu của Laravel.
| Thay vì viết SQL thủ công, ta dùng PHP để định nghĩa cấu trúc bảng.
|
| Lệnh chạy migration:  php artisan migrate
| Lệnh rollback:        php artisan migrate:rollback
| Lệnh reset toàn bộ:  php artisan migrate:fresh
*/

// Import lớp Migration gốc – lớp cha mà mọi migration phải kế thừa
use Illuminate\Database\Migrations\Migration;

// Import Blueprint – công cụ định nghĩa cấu trúc cột trong bảng (column builder)
use Illuminate\Database\Schema\Blueprint;

// Import Schema Facade – cung cấp các phương thức thao tác với cơ sở dữ liệu
// (tạo bảng, xóa bảng, sửa bảng, v.v.)
use Illuminate\Support\Facades\Schema;

// Khai báo anonymous class (lớp vô danh) kế thừa Migration
// → Laravel dùng cú pháp này từ PHP 8+ để tránh đặt tên trùng giữa các migration
return new class extends Migration
{
    /**
     * up(): Phương thức chạy khi thực thi migration (php artisan migrate)
     * Chứa các thao tác tạo/sửa cấu trúc CSDL
     */
    public function up(): void
    {
        // Schema::create('students', ...): Tạo bảng mới tên là 'students'
        // Tham số 2 là hàm callback nhận đối tượng $table (Blueprint) để định nghĩa các cột
        Schema::create('students', function (Blueprint $table) {

            // id(): Tạo cột `id` kiểu BIGINT UNSIGNED, AUTO_INCREMENT, PRIMARY KEY
            // → Mỗi bản ghi sẽ có id duy nhất tăng tự động (1, 2, 3, ...)
            $table->id();

            // string('name'): Tạo cột `name` kiểu VARCHAR(255)
            // → Lưu họ tên sinh viên, không cho phép null (mặc định NOT NULL)
            $table->string('name');

            // string('email'): Tạo cột `email` kiểu VARCHAR(255)
            // ->unique(): Thêm ràng buộc UNIQUE – không cho phép 2 sinh viên cùng email
            $table->string('email')->unique();

            // unsignedInteger('age'): Tạo cột `age` kiểu INT UNSIGNED (số nguyên dương)
            // ->nullable(): Cho phép cột này lưu giá trị NULL (tuổi có thể không điền)
            $table->unsignedInteger('age')->nullable();

            // string('gender'): Tạo cột `gender` kiểu VARCHAR(255)
            // ->nullable(): Giới tính có thể bỏ trống
            // Giá trị hợp lệ: 'male' hoặc 'female' (kiểm tra ở tầng Controller/Validate)
            $table->string('gender')->nullable(); // 'male' | 'female'

            // timestamps(): Tạo 2 cột tự động:
            //   - `created_at`: thời điểm bản ghi được tạo
            //   - `updated_at`: thời điểm bản ghi được cập nhật lần cuối
            // Eloquent tự động cập nhật 2 cột này khi create()/save()
            $table->timestamps();
        });
    }

    /**
     * down(): Phương thức chạy khi rollback (php artisan migrate:rollback)
     * Phải làm ngược lại những gì up() đã làm
     */
    public function down(): void
    {
        // Schema::dropIfExists('students'): Xóa bảng students NẾU nó tồn tại
        // Dùng dropIfExists thay vì drop để tránh lỗi nếu bảng chưa được tạo
        Schema::dropIfExists('students');
    }
};
