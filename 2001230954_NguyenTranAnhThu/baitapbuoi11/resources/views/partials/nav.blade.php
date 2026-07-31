<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ route('tin.index') }}">Lab10 News</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="mainNav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('tin.index') }}">Trang chủ</a>
        </li>
        @foreach($danhMucsMenu ?? [] as $dm)
          <li class="nav-item">
            <a class="nav-link" href="{{ route('tin.theodanhmuc', $dm->slug) }}">{{ $dm->ten }}</a>
          </li>
        @endforeach
        @auth
          <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.home') }}">Admin</a>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
