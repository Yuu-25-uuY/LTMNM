<div style="font-size: 14px; margin-bottom: 20px; color: #6B7280;">
    <a href="{{ route('articles.index') }}" style="color: #3B82F6; text-decoration: none;">Trang chủ</a> 
    
    {{-- Kiểm tra tên của Route hiện tại đang chạy --}}
    @if(Route::is('articles.create'))
        > <span>Tạo bài viết mới</span>
    @elseif(Route::is('articles.edit'))
        > <span>Chỉnh sửa bài viết</span>
    @elseif(Route::is('articles.show'))
        > <span>Chi tiết bài viết</span>
    @endif
</div>