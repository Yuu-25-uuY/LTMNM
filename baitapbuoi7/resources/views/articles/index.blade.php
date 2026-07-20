{{-- Lệnh @extends chỉ định file view này sẽ kế thừa toàn bộ cấu trúc từ file 'layouts/app.blade.php' --}}
@extends('layouts.app')

{{-- Lệnh @section('title', ...) truyền dữ liệu dạng chuỗi 'Danh sách bài viết' lên đúng vị trí @yield('title') của layout --}}
@section('title', 'Danh sách bài viết')

{{-- @section('content') báo hiệu bắt đầu khối nội dung HTML sẽ được "gắn" vào vị trí @yield('content') trên layout --}}
@section('content')
    <h2>Danh sách bài viết</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Tiêu đề</th><th>Hành động</th></tr>
        </thead>
        <tbody>
            {{-- @forelse giống @foreach, lặp qua mảng $articles truyền từ Controller. Nhưng hay hơn ở chỗ có khối @empty để xử lý khi mảng rỗng --}}
            @forelse($articles as $a)
                <tr>
                    {{-- {{ }} là cú pháp echo dữ liệu ra HTML an toàn (đã tự động lọc mã độc XSS) --}}
                    <td>{{ $a['id'] }}</td>
                    <td>{{ $a['title'] }}</td>
                    <td>
                        {{-- Hàm route() truyền thêm tham số thứ 2 là $a['id'] để sinh ra URL có ID tương ứng (VD: /articles/1) --}}
                        <a href="{{ route('articles.show', $a['id']) }}">Xem</a> |
                        <a href="{{ route('articles.edit', $a['id']) }}">Sửa</a> |
                        
                        {{-- Xóa bài viết cần gửi request dạng DELETE. Do thẻ <form> HTML mặc định chỉ hỗ trợ GET và POST, 
                             ta phải thiết lập method="post" và sử dụng method spoofing ở dòng dưới. --}}
                        <form action="{{ route('articles.destroy', $a['id']) }}" method="post" style="display:inline">
                            {{-- @csrf sinh ra một input ẩn chứa token bảo mật. Đây là YÊU CẦU BẮT BUỘC của Laravel khi submit form (POST/PUT/DELETE) để chống tấn công CSRF. --}}
                            @csrf
                            
                            {{-- @method('DELETE') sinh ra một input ẩn báo cho Laravel biết: "Thực chất tôi muốn thực hiện hành động DELETE" --}}
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Xoá?')">Xoá</button>
                        </form>
                    </td>
                </tr>
            @empty
                {{-- Khối lệnh này sẽ chạy nếu mảng $articles không có phần tử nào --}}
                <tr><td colspan="3">Chưa có bài viết.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection

{{-- @push('scripts') sẽ đem đoạn code <script> bên dưới nhét vào đúng vị trí @stack('scripts') trên file layout chính --}}
@push('scripts')
<script>
    // Demo chạy thử log để xem stack có hoạt động không
    console.log('Articles index loaded');
</script>
@endpush