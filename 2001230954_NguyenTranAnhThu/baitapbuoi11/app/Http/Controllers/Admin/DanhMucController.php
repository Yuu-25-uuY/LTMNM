<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanhMuc;
use Illuminate\Http\Request;
use App\Http\Requests\DanhMucRequest;
use Illuminate\Support\Str;

class DanhMucController extends Controller
{
    public function index(Request $request)
    {
        $q = DanhMuc::query();
        if ($kw = trim((string) $request->get('kw', ''))) {
            $q->where(function($x) use ($kw){
                $x->where('ten', 'like', "%{$kw}%")
                  ->orWhere('slug', 'like', "%{$kw}%");
            });
        }
        $rows = $q->latest('id')->paginate(10)->withQueryString();
        return view('admin.danh_muc.index', compact('rows', 'kw'));
    }

    public function create()
    {
        return view('admin.danh_muc.create');
    }

    public function store(DanhMucRequest $request)
    {
        $data = $request->validated();
        $base = blank($data['slug']) ? $data['ten'] : $data['slug'];
        $data['slug'] = $this->makeUniqueSlug($base);

        DanhMuc::create($data);
        return redirect()->route('admin.danhmuc.index')->with('ok', 'Thêm danh mục thành công');
    }

    public function show(DanhMuc $danhmuc)
    {
        //
    }

    public function edit(DanhMuc $danhmuc)
    {
        return view('admin.danh_muc.edit', compact('danhmuc'));
    }

    public function update(DanhMucRequest $request, DanhMuc $danhmuc)
    {
        $data = $request->validated();
        $base = blank($data['slug']) ? $data['ten'] : $data['slug'];
        $data['slug'] = $this->makeUniqueSlug($base, $danhmuc->id);

        $danhmuc->update($data);
        return redirect()->route('admin.danhmuc.index')->with('ok', 'Cập nhật danh mục thành công');
    }

    public function destroy(DanhMuc $danhmuc)
    {
        if ($danhmuc->tinTucs()->exists()) {
            return back()->withErrors(['error' => 'Danh mục này vẫn còn bài viết, không thể xóa!']);
        }
        $danhmuc->delete();
        return back()->with('ok', 'Đã xóa danh mục');
    }

    private function makeUniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: Str::random(8);
        $original = $slug;
        $i = 2;
        while (
            DanhMuc::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '<>', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$i}";
            $i++;
        }
        return $slug;
    }
}
