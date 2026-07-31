@extends('admin.layouts.main')

@section('title', 'Tin tức')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tổng quan</a></li>
    <li class="breadcrumb-item active">Tin tức</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Danh sách bài viết</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('admin.tin.index', array_merge(request()->query(), ['trash' => request('trash') ? 0 : 1])) }}">
            {{ request('trash') ? 'Xem tất cả' : 'Xem thùng rác' }}
        </a>
        <a class="btn btn-primary" href="{{ route('admin.tin.create') }}">Thêm bài viết</a>
    </div>
</div>

<!-- Bộ lọc tìm kiếm nâng cao (BT7) -->
<form class="card card-body mb-4" method="get">
    <input type="hidden" name="trash" value="{{ request('trash') }}">
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label small text-muted">Từ khóa tiêu đề</label>
            <input name="kw" value="{{ request('kw') }}" class="form-control form-control-sm" placeholder="Tìm theo tiêu đề...">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted">Danh mục</label>
            <select name="danhmuc_id" class="form-select form-select-sm">
                <option value="">-- Tất cả danh mục --</option>
                @foreach($dm as $c)
                    <option value="{{ $c->id }}" @selected(request('danhmuc_id') == $c->id)>{{ $c->ten }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted">Trạng thái</label>
            <select name="trang_thai" class="form-select form-select-sm">
                <option value="">-- Tất cả --</option>
                <option value="draft" @selected(request('trang_thai') == 'draft')>Nháp</option>
                <option value="published" @selected(request('trang_thai') == 'published')>Đã đăng</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted">Từ ngày</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted">Đến ngày</label>
            <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm">
        </div>
    </div>
    <div class="mt-3 d-flex justify-content-end gap-2">
        <a href="{{ route('admin.tin.index', ['trash' => request('trash')]) }}" class="btn btn-sm btn-outline-secondary">Xóa bộ lọc</a>
        <button class="btn btn-sm btn-secondary">Lọc kết quả</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:80px">ID</th>
                    <th style="width:100px">Ảnh</th>
                    <th>Tiêu đề</th>
                    <th>Danh mục</th>
                    <th style="width:120px">Ngày đăng</th>
                    <th style="width:120px">Trạng thái</th>
                    <th style="width:220px">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $r)
                <tr class="{{ $r->deleted_at ? 'opacity-50' : '' }}">
                    <td>{{ $r->id }}</td>
                    <td>
                        <img src="{{ $r->thumb_url }}" class="rounded" style="width:90px;height:60px;object-fit:cover" onerror="this.src='{{ asset('images/news/no-image.jpg') }}'">
                    </td>
                    <td class="fw-semibold">
                        {{ $r->tieude }}
                        @if($r->slug)
                            <div class="small text-muted font-monospace">slug: {{ $r->slug }}</div>
                        @endif
                    </td>
                    <td class="text-muted">{{ $r->danhMuc->ten ?? '-' }}</td>
                    <td>{{ optional($r->ngaydang)->format('d/m/Y') }}</td>
                    <td>
                        @if($r->trang_thai === 'published')
                            <span class="badge bg-success">Đã đăng</span>
                        @else
                            <span class="badge bg-secondary">Nháp</span>
                        @endif
                    </td>
                    <td>
                        @if(!$r->deleted_at)
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.tin.edit', $r) }}">Sửa</a>
                            <form class="d-inline" method="post" action="{{ route('admin.tin.destroy', $r) }}" onsubmit="return confirm('Đưa bài viết vào thùng rác?')">
                                @csrf @method('delete')
                                <button class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        @else
                            <form class="d-inline" method="post" action="{{ route('admin.tin.restore', $r->id) }}">
                                @csrf
                                <button class="btn btn-sm btn-success">Khôi phục</button>
                            </form>
                            <form class="d-inline" method="post" action="{{ route('admin.tin.force-delete', $r->id) }}" onsubmit="return confirm('Xóa vĩnh viễn?')">
                                @csrf @method('delete')
                                <button class="btn btn-sm btn-danger">Xóa vĩnh viễn</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Không có dữ liệu</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rows->hasPages())
        <div class="card-footer">{{ $rows->links() }}</div>
    @endif
</div>
@endsection
