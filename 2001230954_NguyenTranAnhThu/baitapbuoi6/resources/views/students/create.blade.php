@extends('layouts.app')
@section('title', 'Thêm Sinh Viên')

@section('content')
    <h2>Thêm Sinh Viên Mới</h2>
    
    <form action="{{ url('/students') }}" method="POST">
        <!-- RẤT QUAN TRỌNG: Bảo mật CSRF -->
        @csrf
        
        <div class="form-group">
            <label>Họ tên:</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nhập họ tên...">
            @error('name') <span class="error-msg">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Nhập email...">
            @error('email') <span class="error-msg">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Tuổi:</label>
            <input type="number" name="age" value="{{ old('age') }}" placeholder="Tuổi (>=16)">
            @error('age') <span class="error-msg">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Giới tính:</label>
            <select name="gender">
                <option value="">-- Chọn giới tính --</option>
                <option value="male" @selected(old('gender') === 'male')>Nam</option>
                <option value="female" @selected(old('gender') === 'female')>Nữ</option>
            </select>
            @error('gender') <span class="error-msg">{{ $message }}</span> @enderror
        </div>

        <button type="submit">Lưu Sinh Viên</button>
    </form>
@endsection