@php
    // Dùng code PHP để ánh xạ màu sắc dựa theo biến $color truyền vào
    $bg = $color === 'danger' ? '#DC2626' : '#2563EB'; // Đỏ hoặc Xanh dương
    $hover = $color === 'danger' ? '#B91C1C' : '#1D4ED8';
@endphp
{{-- 
    $attributes->merge() là một tính năng siêu mạnh của Laravel Component.
    Nó cho phép ta thiết lập class/style mặc định (như padding, border...), 
    nhưng nếu lúc gọi component mà người dùng truyền thêm thuộc tính (ví dụ class="mt-4"), nó sẽ TỰ ĐỘNG GỘP (merge) vào với nhau chứ không bị ghi đè mất.
--}}
<button type="{{ $type }}" {{ $attributes->merge(['style' => "padding:8px 16px; color:white; border:none; border-radius:4px; cursor:pointer; background-color: $bg;"]) }} 
        onmouseover="this.style.backgroundColor='{{ $hover }}'" 
        onmouseout="this.style.backgroundColor='{{ $bg }}'">
    
    {{-- $slot để hiển thị chữ nằm giữa <x-button> ... </x-button> --}}
    {{ $slot }}
</button>