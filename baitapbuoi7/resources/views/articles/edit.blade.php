@extends('layouts.app')
@section('title', 'Sửa bài viết')

@section('content')
    <h2>Sửa bài viết #{{ $article['id'] }}</h2>
    
    {{-- Trỏ tới route 'articles.update' và bắt buộc truyền tham số ID của bài viết cần sửa ($article['id']) vào tham số route --}}
    <form action="{{ route('articles.update', $article['id']) }}" method="post">
        @csrf
        
        {{-- Method Spoofing: báo cho Laravel biết hãy hiểu request POST này là phương thức PUT --}}
        @method('PUT')
        
        {{-- Truyền biến PHP vào component Blade bắt buộc phải thêm dấu hai chấm (:) ở trước tên thuộc tính, ví dụ: :value="..." --}}
        <x-input name="title" label="Tiêu đề" :value="$article['title']" />
        
        <label style="display:block;margin:8px 0 4px">Nội dung</label>
        
        {{-- Truyền tham số thứ 2 cho hàm old() là giá trị gốc (có sẵn) từ DB. Khi trang mới load chưa có lỗi, nó sẽ hiển thị giá trị DB. Nếu có lỗi, nó giữ giá trị vừa gõ sai. --}}
        <textarea name="body" rows="6" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px">{{ old('body', $article['body']) }}</textarea>
        
        @error('body')
            <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
        @enderror
        
        <button type="submit" style="margin-top:10px">Cập nhật</button>
    </form>
@endsection