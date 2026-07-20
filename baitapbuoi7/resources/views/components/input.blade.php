{{-- Khai báo các props nhận vào --}}
@props(['name', 'label' => null, 'type' => 'text', 'value' => ''])

{{-- Toán tử ?? kiểm tra xem nếu biến $label CÓ ĐƯỢC TRUYỀN VÀO thì in ra. Nếu $label bị null, nó tự động lấy biến $name và in hoa chữ cái đầu bằng hàm ucfirst() --}}
<label style="display:block;margin:8px 0 4px">{{ $label ?? ucfirst($name) }}</label>

{{-- Helper old($name, $value) rất mạnh mẽ. Nó kiểm tra xem request trước đó có flash session lưu dữ liệu nhập dở dang của input tên $name không. 
     Nếu form bị submit lỗi (ví dụ không đạt validation), old() sẽ tự fill lại chữ người dùng đã gõ để họ không phải gõ lại từ đầu. Nếu không có old, nó lấy giá trị mặc định $value --}}
<input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
       style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px">

{{-- Lệnh @error($name) sẽ kiểm tra xem trong danh sách lỗi validation trả về có tồn tại lỗi cho trường tên là $name hay không. --}}
@error($name)
    {{-- Nếu có lỗi, nó cấp sẵn biến $message chứa thông báo lỗi chi tiết để ta in ra. --}}
    <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
@enderror