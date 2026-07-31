<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanhMuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;

class TinTucAdminController extends Controller
{
    public function index()
    {
        $dsTin = TinTuc::with('danhMuc')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.tintuc.index', compact('dsTin'));
    }

    public function create()
    {
        $danhMucs = DanhMuc::orderBy('tendm')->get();
        return view('admin.tintuc.form', [
            'tin' => new TinTuc(),
            'danhMucs' => $danhMucs,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        TinTuc::create($data);

        return redirect()->route('admin.tintuc.index')->with('ok', 'Đã thêm tin tức mới.');
    }

    public function edit(TinTuc $tintuc)
    {
        $danhMucs = DanhMuc::orderBy('tendm')->get();
        return view('admin.tintuc.form', [
            'tin' => $tintuc,
            'danhMucs' => $danhMucs,
        ]);
    }

    public function update(Request $request, TinTuc $tintuc)
    {
        $data = $this->validated($request);
        $tintuc->update($data);

        return redirect()->route('admin.tintuc.index')->with('ok', 'Đã cập nhật tin tức.');
    }

    public function destroy(TinTuc $tintuc)
    {
        $tintuc->delete();
        return redirect()->route('admin.tintuc.index')->with('ok', 'Đã xóa tin tức.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'danhmuc_id' => ['nullable', 'exists:danh_mucs,id'],
            'tieude'     => ['required', 'string', 'max:200'],
            'tomtat'     => ['nullable', 'string', 'max:300'],
            'noidung'    => ['required', 'string'],
            'hinhanh'    => ['nullable', 'string', 'max:100'],
            'ngaydang'   => ['required', 'date'],
        ]);
    }
}
