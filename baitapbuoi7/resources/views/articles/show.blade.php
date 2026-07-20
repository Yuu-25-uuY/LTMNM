@extends('layouts.app')
@section('title', $article->title)

@section('content')
    {{-- Hiển thị dữ liệu từ Object $article (truy cập thuộc tính bằng dấu ->) --}}
    <h2>{{ $article->title }}</h2>
    
    {{-- In ra nội dung bài viết --}}
    <p>{{ $article->body }}</p>
    
    <a href="{{ route('articles.index') }}">Quay lại</a>
@endsection
