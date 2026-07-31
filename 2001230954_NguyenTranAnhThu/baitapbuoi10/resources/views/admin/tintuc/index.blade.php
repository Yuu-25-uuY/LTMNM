@extends('layout')

@section('title', 'Quản trị tin tức')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Quản trị tin tức</h1>
    <a href="{{ route('admin.tintuc.create') }}" class="btn btn-primary">+ Thêm tin tức</a>
  </div>

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Tiêu đề</th>
          <th>Danh mục</th>
          <th>Ngày đăng</th>
          <th class="text-center" style="width:160px">Hành động</th>
        </tr>
      </thead>
      <tbody>
        @forelse($dsTin as $tin)
          <tr>
            <td>{{ $tin->id }}</td>
            <td>{{ $tin->tieude }}</td>
            <td>{{ $tin->danhMuc?->tendm ?? '—' }}</td>
            <td>{{ \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y') }}</td>
            <td class="text-center">
              <a href="{{ route('admin.tintuc.edit', $tin) }}" class="btn btn-sm btn-warning">Sửa</a>
              <form action="{{ route('admin.tintuc.destroy', $tin) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Xóa tin này?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted">Chưa có tin tức nào.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-center">
    {{ $dsTin->links() }}
  </div>
@endsection
