<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhMucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $danhMucs = [
            ['tendm' => 'Lập trình',            'slug' => 'lap-trinh'],
            ['tendm' => 'Cơ sở dữ liệu',         'slug' => 'co-so-du-lieu'],
            ['tendm' => 'Công cụ phát triển',    'slug' => 'cong-cu-phat-trien'],
        ];

        foreach ($danhMucs as $dm) {
            DB::table('danh_mucs')->insert($dm + [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $idLapTrinh   = DB::table('danh_mucs')->where('slug', 'lap-trinh')->value('id');
        $idCoSoDuLieu = DB::table('danh_mucs')->where('slug', 'co-so-du-lieu')->value('id');
        $idCongCu     = DB::table('danh_mucs')->where('slug', 'cong-cu-phat-trien')->value('id');

        // Gán danh mục cho dữ liệu tin tức mẫu đã có sẵn từ TinTucSeeder
        DB::table('tin_tucs')->where('tieude', 'Laravel 11 chính thức ra mắt')->update(['danhmuc_id' => $idLapTrinh]);
        DB::table('tin_tucs')->where('tieude', 'PHP 8.3 được cộng đồng đón nhận tích cực')->update(['danhmuc_id' => $idLapTrinh]);
        DB::table('tin_tucs')->where('tieude', 'MySQL tung ra bản cập nhật 9.0')->update(['danhmuc_id' => $idCoSoDuLieu]);
        DB::table('tin_tucs')->where('tieude', 'VS Code trở thành IDE phổ biến nhất năm 2025')->update(['danhmuc_id' => $idCongCu]);
        DB::table('tin_tucs')->where('tieude', 'GitHub ra mắt tính năng AI Commit Summarizer')->update(['danhmuc_id' => $idCongCu]);
    }
}
