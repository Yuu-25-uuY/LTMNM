<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TinTuc extends Model
{
    protected $table = 'tin_tucs';
    protected $fillable = ['danhmuc_id', 'tieude', 'tomtat', 'noidung', 'hinhanh', 'ngaydang'];

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(DanhMuc::class, 'danhmuc_id');
    }
}
