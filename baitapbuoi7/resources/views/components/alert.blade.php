{{-- @props định nghĩa các tham số mà component này nhận vào từ bên ngoài, kèm theo giá trị mặc định của chúng --}}
@props(['type' => 'success', 'title' => 'Thông báo'])

{{-- Dùng code PHP nội tuyến để kiểm tra biến $type. Toán tử 3 ngôi (? :) dùng để đổi màu thẻ div tùy theo thuộc tính truyền vào --}}
<div style="padding:10px; border-radius:8px; margin-bottom:10px;
            background: {{ $type === 'success' ? '#ECFDF5' : '#FEF3C7' }};
            color: {{ $type === 'success' ? '#065F46' : '#92400E' }};">
    
    {{-- In ra biến tiêu đề --}}
    <strong>{{ $title }}:</strong> 
    
    {{-- Biến $slot rất đặc biệt. Nó đại diện cho TOÀN BỘ nội dung được người dùng bọc ở giữa thẻ mở <x-alert> và thẻ đóng </x-alert> --}}
    {{ $slot }}
</div>