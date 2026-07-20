<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Tạm thời giả lập hàm findOrFail (hàm này thường dùng để query CSDL thực tế)
    // Static function cho phép gọi trực tiếp Article::findOrFail($id)
    public static function findOrFail($id)
    {
        // Trả về một đối tượng (object) giả lập với ID tương ứng để phục vụ việc demo
        return (object) [
            'id' => $id,
            'title' => 'Tiêu đề bài viết số ' . $id,
            'body' => 'Nội dung chi tiết của bài viết số ' . $id
        ];
    }
}