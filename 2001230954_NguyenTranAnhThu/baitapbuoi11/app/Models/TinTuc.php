<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TinTuc extends Model
{
    use SoftDeletes;

    protected $table = 'tin_tucs';
    protected $fillable = [
        'tieude', 'tomtat', 'noidung', 'ngaydang',
        'danhmuc_id', 'hinhanh', 'hinhanh_path',
        'trang_thai', 'slug'
    ];

    protected $casts = [
        'ngaydang' => 'date',
    ];

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(DanhMuc::class, 'danhmuc_id');
    }

    public function getThumbUrlAttribute(): string
    {
        return $this->hinhanh_path
            ? asset('storage/' . $this->hinhanh_path)
            : asset('images/news/' . ($this->hinhanh ?? 'no-image.jpg'));
    }
}
