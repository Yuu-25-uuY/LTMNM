@extends('layouts.app')

@section('title', 'Danh sách sinh viên (DB)')

@section('content')
<h2>Danh sách sinh viên – CSDL (Eloquent)</h2>

{{-- Bài 6: Lọc theo giới tính với @selected --}}
<form method="get" action="{{ url('/students/db') }}" style="margin-bottom:12px">
  <label>Lọc giới tính: </label>
  <select name="gender" onchange="this.form.submit()">
    <option value="" @selected(empty($gender))>Tất cả</option>
    <option value="male" @selected(($gender ?? '') === 'male')>Nam</option>
    <option value="female" @selected(($gender ?? '') === 'female')>Nữ</option>
  </select>
</form>

<table>
  <thead>
    <tr>
      <th>STT</th>
      <th>Họ tên</th>
      <th>Tuổi</th>
      <th>Giới tính</th>
      <th>Email</th>
      <th>Lớp</th>
      <th>Nhãn tuổi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($students as $s)
      <tr>
        <td>{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</td>
        <td>{{ $s->name }}</td>
        {{-- Bài 6: @class() để tô màu tuổi >= 18 --}}
        <td @class(['adult' => ($s->age ?? 0) >= 18])>{{ $s->age }}</td>
        <td>{{ $s->gender }}</td>
        <td>{{ $s->email }}</td>
        <td>{{ $s->class_name ?? '—' }}</td>
        <td>
          {{-- Bài 6: Component <x-badge> --}}
          <x-badge :age="$s->age"/>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

<div style="margin-top:12px">
  {{ $students->links() }}
</div>
@endsection
