@extends('layouts.app')
@section('title', 'So sánh nguồn dữ liệu')

@section('content')
    <h2>So sánh nguồn dữ liệu: Mảng tĩnh vs CSDL (Eloquent)</h2>
    
    <nav style="margin-bottom:15px">
        <a href="{{ url('/students/combined?source=array') }}" style="font-weight: {{ $source === 'array' ? 'bold' : 'normal' }}">Tab: Tĩnh (Array)</a> |
        <a href="{{ url('/students/combined?source=db') }}" style="font-weight: {{ $source === 'db' ? 'bold' : 'normal' }}">Tab: CSDL (Eloquent)</a>
    </nav>

    @if($source === 'array')
        <h3>Nguồn: Mảng tĩnh</h3>
        <table>
            <thead>
                <tr><th>STT</th><th>Họ tên</th><th>Tuổi</th><th>Giới tính</th><th>Email</th></tr>
            </thead>
            <tbody>
                @foreach($static as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $s['name'] }}</td>
                        <td>{{ $s['age'] }}</td>
                        <td>{{ $s['gender'] ?? '—' }}</td>
                        <td>{{ $s['email'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <h3>Nguồn: CSDL (Eloquent) – có phân trang</h3>
        <table>
            <thead>
                <tr><th>STT</th><th>Họ tên</th><th>Tuổi</th><th>Giới tính</th><th>Email</th></tr>
            </thead>
            <tbody>
                @foreach($db as $s)
                    <tr>
                        <td>{{ $loop->iteration + ($db->currentPage() - 1) * $db->perPage() }}</td>
                        <td>{{ $s->name }}</td>
                        <td>{{ $s->age }}</td>
                        <td>{{ $s->gender }}</td>
                        <td>{{ $s->email }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top:15px">
            {{ $db->appends(['source' => 'db'])->links() }}
        </div>
    @endif
@endsection