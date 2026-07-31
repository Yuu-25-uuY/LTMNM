@extends('layout')

@section('title', $danhMucHienTai?->tendm ?? 'Danh sách tin tức')

@section('content')
  @include('partials.page-header', [
      'tieuDeTrang' => $danhMucHienTai ? 'Danh mục: ' . $danhMucHienTai->tendm : 'Danh sách tin tức',
      'nutXemTatCa' => $danhMucHienTai ? route('tin.index') : null,
  ])

  @include('partials.search-box', [
      'tuKhoa' => $tuKhoa ?? '',
      'urlXoaLoc' => $danhMucHienTai ? route('tin.theodanhmuc', $danhMucHienTai->slug) : route('tin.index'),
  ])

  @if(!empty($tuKhoa))
    <p class="text-muted">Kết quả tìm kiếm cho "<strong>{{ $tuKhoa }}</strong>": {{ $dsTin->total() }} bài viết.</p>
  @endif

  @if($dsTin->isEmpty())
    <div class="alert alert-info">Không tìm thấy bài viết nào phù hợp.</div>
  @else
    <div class="row g-4">
      @foreach($dsTin as $tin)
        <div class="col-md-6 col-lg-4">
          <x-news.card :tin="$tin" />
        </div>
      @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
      {{ $dsTin->links() }}
    </div>
  @endif
@endsection
