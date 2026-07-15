<?php

/*
|--------------------------------------------------------------------------
| Migration: Thêm cột class_name vào bảng students (Bài 9)
|--------------------------------------------------------------------------
| Đây là "evolution migration" – không tạo bảng mới mà chỉ SỬA bảng đã có.
| Thực tế phát triển phần mềm, yêu cầu thay đổi liên tục → cần thêm cột mới
| mà không xóa dữ liệu cũ → dùng Schema::table() thay vì Schema::create()
|
| Thứ tự chạy: file này chạy SAU 000001_create_students_table
| (tên file được đặt số thứ tự 000002 để đảm bảo chạy đúng thứ tự)
*/

// Import Migration, Blueprint, Schema – giống file migration tạo bảng
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Anonymous class kế thừa Migration
return new class extends Migration
{
    /**
     * up(): Chạy khi migrate – thêm cột class_name vào bảng students đang tồn tại
     */
    public function up(): void
    {
        // Schema::table('students', ...): MỞ bảng đã có để chỉnh sửa
        // (khác với Schema::create() dùng để TẠO bảng mới)
        Schema::table('students', function (Blueprint $table) {

            // string('class_name'): Tạo cột `class_name` kiểu VARCHAR(255) – lưu tên lớp học
            // ->nullable(): Cho phép giá trị NULL (sinh viên cũ chưa có lớp → không bị lỗi)
            // ->after('email'): Đặt cột này ngay sau cột `email` trong cấu trúc bảng
            //   (Chỉ hoạt động với MySQL/MariaDB; SQLite không hỗ trợ nhưng cột vẫn được thêm)
            $table->string('class_name')->nullable()->after('email');
        });
    }

    /**
     * down(): Chạy khi rollback – xóa cột class_name để đưa bảng về trạng thái trước
     * Nguyên tắc: down() phải đảo ngược hoàn toàn những gì up() đã làm
     */
    public function down(): void
    {
        // Schema::table() mở bảng students để chỉnh sửa
        Schema::table('students', function (Blueprint $table) {

            // dropColumn('class_name'): Xóa cột class_name khỏi bảng
            // ⚠ Cẩn thận: xóa cột sẽ mất toàn bộ dữ liệu trong cột đó!
            $table->dropColumn('class_name');
        });
    }
};