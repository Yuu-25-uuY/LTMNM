<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TinTucRequest;
use App\Models\TinTuc;
use App\Models\DanhMuc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TinTucAdminController extends Controller
{
    public function index(Request $request)
    {
        $q = TinTuc::query()->with('danhMuc');

        // Tìm kiếm nâng cao (BT7)
        $q->when($request->filled('kw'), function ($x) use ($request) {
            $kw = trim((string) $request->kw);
            $x->where('tieude', 'like', "%{$kw}%");
        })
        ->when($request->filled('danhmuc_id'), function ($x) use ($request) {
            $x->where('danhmuc_id', $request->danhmuc_id);
        })
        ->when($request->filled('trang_thai'), function ($x) use ($request) {
            $x->where('trang_thai', $request->trang_thai);
        })
        ->when($request->filled('from'), function ($x) use ($request) {
            $x->whereDate('ngaydang', '>=', $request->from);
        })
        ->when($request->filled('to'), function ($x) use ($request) {
            $x->whereDate('ngaydang', '<=', $request->to);
        });

        // Xử lý Thùng rác
        if ($request->boolean('trash')) {
            $q->onlyTrashed();
        }

        $rows = $q->orderByDesc('id')->paginate(10)->withQueryString();
        $dm = DanhMuc::orderBy('ten')->get();

        return view('admin.tin.index', compact('rows', 'dm'));
    }

    public function create()
    {
        $dm = DanhMuc::orderBy('ten')->get();
        return view('admin.tin.create', compact('dm'));
    }

    public function store(TinTucRequest $request)
    {
        $data = $request->validated();

        // Chuẩn hóa ngày đăng (BT3 & BT5)
        if (empty($data['ngaydang'])) {
            $data['ngaydang'] = now()->toDateString();
        }

        // Tạo slug tự động (BT6)
        $base = blank($data['slug']) ? $data['tieude'] : $data['slug'];
        $data['slug'] = $this->makeUniqueSlug($base);

        // Upload ảnh nếu có (BT3)
        if ($request->hasFile('hinhanh_up')) {
            $data['hinhanh_path'] = $request->file('hinhanh_up')->store('news', 'public');
        }

        TinTuc::create($data);

        return redirect()->route('admin.tin.index')->with('ok', 'Đã thêm bài viết mới.');
    }

    public function edit(TinTuc $tin)
    {
        $dm = DanhMuc::orderBy('ten')->get();
        return view('admin.tin.edit', compact('tin', 'dm'));
    }

    public function update(TinTucRequest $request, TinTuc $tin)
    {
        $data = $request->validated();

        // Cập nhật ngày đăng khi chuyển từ draft -> published (BT5)
        if (isset($data['trang_thai']) && $data['trang_thai'] === 'published' && $tin->trang_thai === 'draft') {
            if (empty($data['ngaydang']) || $data['ngaydang'] == $tin->ngaydang) {
                $data['ngaydang'] = now()->toDateString();
            }
        }

        // Tạo slug tự động (BT6)
        $base = blank($data['slug']) ? $data['tieude'] : $data['slug'];
        $data['slug'] = $this->makeUniqueSlug($base, $tin->id);

        // Upload ảnh mới và xóa ảnh cũ nếu có (BT3)
        if ($request->hasFile('hinhanh_up')) {
            if ($tin->hinhanh_path) {
                Storage::disk('public')->delete($tin->hinhanh_path);
            }
            $data['hinhanh_path'] = $request->file('hinhanh_up')->store('news', 'public');
        }

        $tin->update($data);

        return redirect()->route('admin.tin.index')->with('ok', 'Đã cập nhật bài viết.');
    }

    public function destroy(TinTuc $tin)
    {
        $tin->delete(); // soft delete
        return back()->with('ok', 'Đã đưa bài viết vào thùng rác.');
    }

    public function restore($id)
    {
        $tin = TinTuc::onlyTrashed()->findOrFail($id);
        $tin->restore();
        return back()->with('ok', 'Đã khôi phục bài viết.');
    }

    public function forceDelete($id)
    {
        $tin = TinTuc::onlyTrashed()->findOrFail($id);
        
        // Xóa file ảnh vật lý nếu có (BT3)
        if ($tin->hinhanh_path) {
            Storage::disk('public')->delete($tin->hinhanh_path);
        }
        
        $tin->forceDelete();
        return back()->with('ok', 'Đã xóa vĩnh viễn bài viết.');
    }

    private function makeUniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: Str::random(8);
        $original = $slug;
        $i = 2;
        while (
            TinTuc::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '<>', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$i}";
            $i++;
        }
        return $slug;
    }
}
