<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // Import class Request để lấy dữ liệu từ form gửi lên
use Illuminate\Support\Facades\Storage; // Import Storage để làm việc với file

class ArticleController extends Controller
{
    // Tên file txt để lưu dữ liệu (nằm trong thư mục storage/app/)
    private $filePath = 'articles.txt';

    // Hàm phụ trợ: Đọc dữ liệu từ file txt
    private function getArticles()
    {
        // Kiểm tra xem file đã tồn tại chưa
        if (Storage::exists($this->filePath)) {
            $content = Storage::get($this->filePath);
            // Giải mã JSON thành mảng PHP, nếu file rỗng thì trả về mảng rỗng []
            return json_decode($content, true) ?? [];
        }
        return [];
    }

    // Hàm phụ trợ: Ghi dữ liệu vào file txt
    private function saveArticles($articles)
    {
        // Mã hóa mảng PHP thành JSON và ghi đè vào file (chuẩn JSON_PRETTY_PRINT để dễ đọc)
        Storage::put($this->filePath, json_encode($articles, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    // Hàm hiển thị danh sách bài viết
    public function index()
    {
        // Lấy danh sách từ file txt
        $articles = $this->getArticles();
        
        return view('articles.index', compact('articles'));
    }

    // Hàm hiển thị Form tạo bài viết mới
    public function create()
    {
        return view('articles.create');
    }

    // Hàm xử lý lưu dữ liệu khi submit Form tạo mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'min:10'],
        ]);

        $articles = $this->getArticles();
        
        // Tạo ID tự động tăng (lấy ID lớn nhất hiện tại + 1, nếu chưa có thì là 1)
        $newId = count($articles) > 0 ? max(array_column($articles, 'id')) + 1 : 1;
        
        $newArticle = [
            'id' => $newId,
            'title' => $validated['title'],
            'body' => $validated['body'],
        ];

        // Thêm bài viết mới vào mảng
        $articles[] = $newArticle;
        
        // Lưu mảng mới trở lại file txt
        $this->saveArticles($articles);

        return redirect()->route('articles.index')
                         ->with('success', 'Đã lưu bài viết vào file txt thành công!');
    }

    // Hàm hiển thị chi tiết 1 bài viết
    public function show(string $id)
    {
        $articles = $this->getArticles();
        $article = collect($articles)->firstWhere('id', (int)$id);
        
        if (!$article) abort(404);
        
        return "Xem chi tiết bài viết ID: " . (int)$id . "<br>Tiêu đề: " . $article['title'] . "<br>Nội dung: " . $article['body'];
    }

    // Hàm hiển thị Form chỉnh sửa bài viết
    public function edit(string $id)
    {
        $articles = $this->getArticles();
        $article = collect($articles)->firstWhere('id', (int)$id);
        
        if (!$article) abort(404); // Nếu không tìm thấy ID thì báo lỗi 404

        return view('articles.edit', compact('article'));
    }

    // Hàm xử lý lưu dữ liệu sau khi sửa
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'min:10'],
        ]);

        $articles = $this->getArticles();
        
        // Tìm và cập nhật dữ liệu của bài viết có ID tương ứng
        foreach ($articles as &$article) {
            if ($article['id'] == $id) {
                $article['title'] = $validated['title'];
                $article['body'] = $validated['body'];
                break;
            }
        }
        
        // Lưu lại vào file txt
        $this->saveArticles($articles);

        return redirect()->route('articles.index')
                         ->with('success', "Cập nhật bài viết #$id vào file txt thành công.");
    }

    // Hàm xử lý hành động xoá bài viết
    public function destroy(string $id)
    {
        $articles = $this->getArticles();
        
        // Lọc bỏ bài viết có ID tương ứng
        $articles = array_filter($articles, function($article) use ($id) {
            return $article['id'] != $id;
        });
        
        // Đặt lại chỉ số (index) của mảng sau khi xoá để json_encode không bị lỗi định dạng
        $articles = array_values($articles);
        
        // Lưu mảng đã xoá phần tử vào file txt
        $this->saveArticles($articles);

        return redirect()->route('articles.index')
                         ->with('success', "Đã xoá bài viết #$id khỏi file txt.");
    }
}