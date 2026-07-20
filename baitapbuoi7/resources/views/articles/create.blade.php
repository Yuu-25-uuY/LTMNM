@extends('layouts.app')
@section('title', 'Tạo bài viết')

{{-- Sử dụng @push để "nhét" đoạn CSS đặc thù này lên phần <head> (nơi chứa @stack('styles')) của layout --}}
@push('styles')
    <style>
        /* CSS này chỉ xuất hiện trên trang Tạo bài viết, không làm nặng trang khác */
        .form-wrapper { background: #f9fafb; padding: 20px; border-radius: 8px; }
    </style>
@endpush

@section('content')
    <h2>Tạo bài viết</h2>
    
    <div class="form-wrapper">
        <form action="{{ route('articles.store') }}" method="post">
            @csrf
            <x-input name="title" label="Tiêu đề" />
            
            <label style="display:block;margin:8px 0 4px">Nội dung</label>
            <textarea name="body" rows="6" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px">{{ old('body') }}</textarea>
            @error('body')
                <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
            @enderror
            
            <br><br>
            {{-- Sử dụng x-button. Truyền color="primary" để hiển thị màu xanh --}}
            <x-button type="submit" color="primary">Lưu bài viết</x-button>
        </form>
    </div>
@endsection