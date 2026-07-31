<form method="GET" class="row g-2 mb-4">
  <div class="col-auto flex-grow-1">
    <input type="text" name="q" class="form-control" placeholder="Tìm theo tiêu đề..." value="{{ $tuKhoa ?? '' }}">
  </div>
  <div class="col-auto">
    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
    @if(!empty($tuKhoa))
      <a href="{{ $urlXoaLoc }}" class="btn btn-outline-secondary">Xóa lọc</a>
    @endif
  </div>
</form>
