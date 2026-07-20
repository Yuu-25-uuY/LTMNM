<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    {{-- @yield('title', 'Articles') sẽ lấy nội dung từ section tên 'title' ở trang con đổ vào đây. 
         Nếu trang con không có section 'title', nó sẽ mặc định hiển thị chữ 'Articles'. --}}
    <title>@yield('title', 'Articles')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* CSS cơ bản dùng chung cho toàn bộ layout */
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
        .container { max-width: 960px; margin: 24px auto; }
        .flash { padding: 10px; margin-bottom: 12px; background: #ECFDF5; color:#065F46; border-radius:8px; }
        nav a { margin-right: 8px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
    {{-- @stack('styles') tạo ra một ngăn xếp (stack) để các trang con có thể 'đẩy' (@push) thẻ <style> hoặc file CSS riêng của chúng vào vị trí này --}}
    @stack('styles')
</head>
<body>
    {{-- @include('partials.nav') sẽ nhúng nguyên phần code HTML từ file resources/views/partials/nav.blade.php vào vị trí này --}}
    @include('partials.nav')

        <div class="container">
        
        {{-- Nhúng thanh điều hướng phụ (breadcrumb) vào đầu trang nội dung --}}
        @include('partials.breadcrumb')

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>

    {{-- Nhúng file footer vào vị trí này --}}
    @include('partials.footer')

    {{-- @stack('scripts') là vị trí để các trang con có thể chèn thêm mã JavaScript riêng ở cuối thẻ body --}}
    @stack('scripts')
</body>
</html>