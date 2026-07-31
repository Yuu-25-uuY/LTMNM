@extends('layout')

@section('title', $tin->exists ? 'Sửa tin tức' : 'Thêm tin tức')

@section('content')
  <h1 class="h3 mb-4">{{ $tin->exists ? 'Sửa tin tức' : 'Thêm tin tức mới' }}</h1>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST"
        action="{{ $tin->exists ? route('admin.tintuc.update', $tin) : route('admin.tintuc.store') }}">
    @csrf
    @if($tin->exists) @method('PUT') @endif

    <div class="mb-3">
      <label class="form-label">Tiêu đề</label>
      <input type="text" name="tieude" class="form-control" maxlength="200"
             value="{{ old('tieude', $tin->tieude) }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Danh mục</label>
      <select name="danhmuc_id" class="form-select">
        <option value="">— Không chọn —</option>
        @foreach($danhMucs as $dm)
          <option value="{{ $dm->id }}" @selected(old('danhmuc_id', $tin->danhmuc_id) == $dm->id)>
            {{ $dm->tendm }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Tóm tắt</label>
      <textarea name="tomtat" class="form-control" rows="2" maxlength="300">{{ old('tomtat', $tin->tomtat) }}</textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Nội dung</label>
      <textarea name="noidung" class="form-control" rows="6" required>{{ old('noidung', $tin->noidung) }}</textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Tên file hình ảnh</label>
      <input type="text" name="hinhanh" class="form-control" maxlength="100"
             value="{{ old('hinhanh', $tin->hinhanh) }}" placeholder="vd: 1.jpg">
    </div>

    <div class="mb-3">
      <label class="form-label">Ngày đăng</label>
      <input type="datetime-local" name="ngaydang" class="form-control"
             value="{{ old('ngaydang', $tin->ngaydang ? \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
             required>
    </div>

    <button type="submit" class="btn btn-primary">Lưu</button>
    <a href="{{ route('admin.tintuc.index') }}" class="btn btn-secondary">Hủy</a>
  </form>
@endsection
