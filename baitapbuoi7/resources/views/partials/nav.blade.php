<nav style="padding:12px;background:#111827;color:white">
    <!-- url('/') là helper function tạo ra URL trỏ về trang chủ gốc của domain -->
    <a href="{{ url('/') }}" style="color:#fff">Trang chủ</a>
    
    <!-- route('articles.index') tự động sinh ra URL dựa theo tên route, giúp linh hoạt hơn khi cần đổi URL. Trỏ tới danh sách bài viết. -->
    <a href="{{ route('articles.index') }}" style="color:#fff">Articles</a>
    
    <!-- route('articles.create') sinh ra URL trỏ tới trang tạo bài viết -->
    <a href="{{ route('articles.create') }}" style="color:#fff">Tạo bài viết</a>
</nav>