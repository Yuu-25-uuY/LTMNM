<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;

class TinTucController extends Controller
{
    public function index(Request $request)
    {
        $tuKhoa = trim((string) $request->query('q'));

        $dsTin = TinTuc::query()
            ->with('danhMuc')
            ->when($tuKhoa !== '', fn ($q) => $q->where('tieude', 'like', '%' . $tuKhoa . '%'))
            ->orderByDesc('ngaydang')
            ->orderByDesc('id')
            ->paginate(3)
            ->withQueryString();

        $danhMucHienTai = null;

        return view('tintuc.index', compact('dsTin', 'danhMucHienTai', 'tuKhoa'));
    }

    public function show($id)
    {
        $tin = TinTuc::findOrFail($id);
        return view('tintuc.chitiet', compact('tin'));
    }

    public function theoDanhMuc(string $slug, Request $request)
    {
        $danhMucHienTai = DanhMuc::where('slug', $slug)->firstOrFail();
        $tuKhoa = trim((string) $request->query('q'));

        $dsTin = $danhMucHienTai->tinTucs()
            ->with('danhMuc')
            ->when($tuKhoa !== '', fn ($q) => $q->where('tieude', 'like', '%' . $tuKhoa . '%'))
            ->orderByDesc('ngaydang')
            ->orderByDesc('id')
            ->paginate(3)
            ->withQueryString();

        return view('tintuc.index', compact('dsTin', 'danhMucHienTai', 'tuKhoa'));
    }
}
