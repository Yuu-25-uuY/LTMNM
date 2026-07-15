<?php

/*
|--------------------------------------------------------------------------
| DatabaseSeeder – Điểm vào chính (main entry point) của quá trình seeding
|--------------------------------------------------------------------------
| Khi chạy `php artisan db:seed` (không chỉ định class), Laravel sẽ gọi
| phương thức run() trong file này. Bạn có thể gọi các seeder khác từ đây.
*/

// Khai báo namespace
namespace Database\Seeders;

// Import Model User (có sẵn của Laravel)
use App\Models\User;

// Import trait WithoutModelEvents (thường dùng để vô hiệu hóa event khi seed dữ liệu lớn cho nhanh)
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

// Import lớp Seeder gốc
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Dùng trait WithoutModelEvents (bị comment mặc định trong Laravel 11/12, tùy ý dùng)
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Hàm này được tự động gọi khi chạy lệnh db:seed
     */
    public function run(): void
    {
        // ==============================================================
        // TẠO DỮ LIỆU USER MẶC ĐỊNH
        // ==============================================================

        // Gọi factory của Model User để tạo 1 user cứng (hard-coded) phục vụ test
        // Truyền mảng dữ liệu để ghi đè dữ liệu ngẫu nhiên từ factory
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // ==============================================================
        // GỌI CÁC SEEDER KHÁC (Bài 4 & 9)
        // ==============================================================

        // $this->call(): phương thức giúp thực thi các lớp Seeder khác
        // Truyền mảng chứa tên class (có ::class để lấy tên đầy đủ kèm namespace)
        $this->call([
            // Chạy StudentSeeder để sinh 20 bản ghi sinh viên
            StudentSeeder::class,
        ]);
    }
}
