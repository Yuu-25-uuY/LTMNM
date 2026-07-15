@extends('layouts.app')
@section('title', 'Giới thiệu khóa học')

@section('content')
    {{-- Bài 7: Trang giới thiệu, dùng x-card (Bài 10) --}}

    <x-card title="Mục tiêu học phần">
        <p>Sinh viên sẽ làm chủ được Laravel Framework, cách tổ chức mã MVC, tương tác với Database thông qua Eloquent ORM và xây dựng được một website hoàn chỉnh.</p>
        <ul>
            <li>Hiểu và áp dụng mô hình <strong>MVC</strong> trong Laravel.</li>
            <li>Sử dụng <strong>Eloquent ORM</strong> để thao tác cơ sở dữ liệu.</li>
            <li>Xây dựng <strong>Blade template</strong> với layout, component và partial.</li>
            <li>Làm quen với <strong>Migration, Seeder, Factory</strong>.</li>
        </ul>
    </x-card>

    <div style="margin-top: 20px;"></div>

    <x-card title="Lịch 7 buổi Lab">
        <ol>
            <li><strong>Lab 1:</strong> PHP Cơ bản – Biến, hàm, mảng, điều kiện, vòng lặp.</li>
            <li><strong>Lab 2:</strong> Lập trình hướng đối tượng (OOP) – Class, interface, kế thừa.</li>
            <li><strong>Lab 3:</strong> Cơ sở dữ liệu MySQL – Thiết kế bảng, truy vấn SQL.</li>
            <li><strong>Lab 4:</strong> PDO &amp; PHP – Kết nối và thao tác DB thuần PHP.</li>
            <li><strong>Lab 5:</strong> Luyện tập truy vấn CSDL – JOIN, GROUP BY, subquery.</li>
            <li><strong>Lab 6:</strong> Giới thiệu Laravel Framework – Routing, Controller, Blade, Eloquent.</li>
            <li><strong>Lab 7:</strong> Xây dựng đồ án nhóm – Ứng dụng CRUD hoàn chỉnh.</li>
        </ol>
    </x-card>

    <div style="margin-top: 20px;"></div>

    <x-card title="Chuẩn đầu ra mong đợi">
        <ul>
            <li>✅ Cài đặt và cấu hình được môi trường Laravel.</li>
            <li>✅ Xây dựng được ứng dụng web với đầy đủ CRUD (Create, Read, Update, Delete).</li>
            <li>✅ Viết được Migration, Factory, Seeder để quản lý dữ liệu.</li>
            <li>✅ Sử dụng thành thạo Blade template, component và partial.</li>
            <li>✅ Áp dụng được Validate form và bảo mật CSRF.</li>
            <li>✅ Viết được PHPUnit test cơ bản cho các route.</li>
        </ul>
    </x-card>
@endsection