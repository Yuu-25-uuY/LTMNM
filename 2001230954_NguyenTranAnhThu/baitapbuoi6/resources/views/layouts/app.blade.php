<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Lab 01')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; }
        th { background: #f3f4f6; text-align: left; }
        .adult { font-weight: bold; color: #15803d; }
        .alert { padding: 10px; background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; border-radius: 5px; margin-bottom: 15px; }
        .error-msg { color: #dc2626; font-size: 13px; display: block; margin-top: 5px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { padding: 8px; width: 100%; max-width: 400px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; background: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .card-container { border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; background: #f9fafb; max-width: 600px; }
        
        /* Fix lỗi hiển thị icon phân trang khổng lồ của Laravel */
        nav svg { width: 20px; height: 20px; display: inline-block; }
        .hidden { display: none !important; }
        nav p { margin-top: 10px; }
    </style>
</head>
<body>
    <header>
        <!-- Include partials header (Bài 10) -->
        @include('partials.header')
    </header>
    
    <main>
        <!-- Hiển thị thông báo Flash (Bài 8) -->
        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <hr>
        <small>&copy; 2026 HUIT – Khoa CNTT</small>
    </footer>
</body>
</html>