<?php

/*
|--------------------------------------------------------------------------
| StudentController – Xử lý logic liên quan đến sinh viên
|--------------------------------------------------------------------------
| Controller là tầng trung gian trong mô hình MVC:
|   - Nhận yêu cầu từ Route
|   - Xử lý dữ liệu (từ mảng tĩnh hoặc database)
|   - Trả kết quả về View để hiển thị cho người dùng
*/

// Khai báo namespace – xác định vị trí của file này trong cấu trúc thư mục
namespace App\Http\Controllers;

// Import Model Student để tương tác với bảng `students` trong CSDL
use App\Models\Student;

// Import lớp Request – đại diện cho HTTP request (dữ liệu gửi lên từ form)
use Illuminate\Http\Request;

// Lớp StudentController kế thừa từ Controller gốc của Laravel
// → Được thừa hưởng các tiện ích như middleware, helper, v.v.
class StudentController extends Controller
{
    // ==========================================================================
    // BÀI 3: Lấy danh sách sinh viên từ MẢNG TĨNH (không dùng database)
    // ==========================================================================

    // public: phương thức có thể gọi từ bên ngoài (route gọi được)
    // function index(): tên quy ước cho hành động "xem danh sách"
    public function index()
    {
        // Khai báo mảng PHP thuần chứa dữ liệu sinh viên cố định (hard-coded)
        // Mỗi phần tử là một mảng kết hợp (associative array) với các key: name, age, email
        $students = [
            ['name' => 'Nguyễn An',   'age' => 19, 'email' => 'an@huit.edu.vn'],
            ['name' => 'Trần Bình',   'age' => 18, 'email' => 'binh@huit.edu.vn'],
            ['name' => 'Lê Chi',      'age' => 17, 'email' => 'chi@huit.edu.vn'],
            ['name' => 'Phạm Dũng',  'age' => 20, 'email' => 'dung@huit.edu.vn'],
            ['name' => 'Đỗ Em',      'age' => 21, 'email' => 'em@huit.edu.vn'],
        ];

        // view('students.index') → load file resources/views/students/index.blade.php
        // compact('students') → tạo mảng ['students' => $students] rồi truyền vào view
        // Trong view, biến $students sẽ có thể dùng trực tiếp
        return view('students.index', compact('students'));
    }


    // ==========================================================================
    // BÀI 4 & 6: Lấy danh sách từ CSDL (Eloquent) + lọc theo giới tính
    // ==========================================================================

    public function indexDb()
    {
        // request('gender') đọc giá trị tham số ?gender=... từ URL
        // Ví dụ: /students/db?gender=male → $gender = 'male'
        // Nếu không có tham số → $gender = null
        $gender = request('gender'); // Có thể là: 'male' | 'female' | null

        // Student::query() khởi tạo một câu truy vấn Eloquent (ORM) trên bảng students
        // ->orderBy('id', 'desc') sắp xếp kết quả giảm dần theo id
        //   → Bản ghi mới thêm sẽ hiện lên đầu danh sách
        $query = Student::query()->orderBy('id', 'desc');

        // Nếu người dùng có chọn giới tính (gender không rỗng, không null)
        if ($gender) {
            // ->where('gender', $gender) thêm điều kiện SQL: WHERE gender = '...'
            // Kết quả chỉ trả về sinh viên có giới tính khớp
            $query->where('gender', $gender);
        }

        // ->paginate(5): lấy tối đa 5 bản ghi/trang, tự động xử lý tham số ?page=...
        // ->appends(compact('gender')): giữ lại tham số ?gender=... khi chuyển trang
        //   → Nếu không có appends, khi sang trang 2 bộ lọc gender sẽ bị mất
        $students = $query->paginate(5)->appends(compact('gender'));

        // Truyền cả $students (danh sách phân trang) và $gender (giá trị đang lọc) vào view
        // $gender cần truyền để view biết option nào đang được chọn trong select box
        return view('students.index_db', compact('students', 'gender'));
    }


    // ==========================================================================
    // BÀI 5: So sánh mảng tĩnh vs dữ liệu CSDL trên cùng một view
    // ==========================================================================

    public function combined()
    {
        // Mảng tĩnh – dữ liệu cố định trong code (không lưu trong DB)
        // Mỗi sinh viên có thêm trường 'gender' so với BT3
        $static = [
            ['name' => 'Nguyễn An',  'age' => 19, 'email' => 'an@huit.edu.vn',   'gender' => 'male'],
            ['name' => 'Trần Bình',  'age' => 18, 'email' => 'binh@huit.edu.vn', 'gender' => 'male'],
            ['name' => 'Lê Chi',     'age' => 17, 'email' => 'chi@huit.edu.vn',  'gender' => 'female'],
        ];

        // Lấy dữ liệu từ CSDL qua Eloquent – sắp xếp giảm dần, phân trang 5 bản/trang
        // Dùng \App\Models\Student:: vì trong hàm không có lệnh use ở đầu (gọi full namespace)
        $db = \App\Models\Student::orderBy('id', 'desc')->paginate(5);

        // request('source', 'db'): đọc ?source=... từ URL
        // Tham số thứ 2 là giá trị mặc định khi không có ?source trên URL
        // → Mặc định hiển thị tab "CSDL" (db)
        $source = request('source', 'db');

        // Truyền 3 biến vào view:
        // $static – mảng sinh viên tĩnh
        // $db     – danh sách phân trang từ Eloquent
        // $source – tab đang được chọn ('array' hoặc 'db')
        return view('students.combined', compact('static', 'db', 'source'));
    }


    // ==========================================================================
    // BÀI 8: Form tạo sinh viên mới – phần GET (hiển thị form trống)
    // ==========================================================================

    public function create()
    {
        // Chỉ đơn giản trả về view chứa form nhập liệu
        // Không cần truyền dữ liệu vì form đang trống (chưa có dữ liệu)
        return view('students.create');
    }


    // ==========================================================================
    // BÀI 8: Form tạo sinh viên mới – phần POST (xử lý & lưu dữ liệu)
    // ==========================================================================

    // Request $request: đối tượng chứa toàn bộ dữ liệu từ form gửi lên
    // Laravel tự động tiêm (inject) đối tượng này vào phương thức
    public function store(Request $request)
    {
        // $request->validate([...]): kiểm tra dữ liệu đầu vào theo quy tắc
        // Nếu dữ liệu không hợp lệ → Laravel tự động quay lại form và hiển thị lỗi
        // Nếu hợp lệ → trả về mảng chỉ chứa các trường đã khai báo (loại bỏ dữ liệu thừa)
        $validated = $request->validate([
            // 'name': bắt buộc (required), phải là chuỗi (string), tối đa 255 ký tự
            'name'       => 'required|string|max:255',

            // 'email': bắt buộc, đúng định dạng email, phải duy nhất trong bảng students cột email
            // unique:students,email → kiểm tra trùng email trong bảng students
            'email'      => 'required|email|unique:students,email',

            // 'age': không bắt buộc (nullable), nếu có phải là số nguyên (integer), tối thiểu 16
            'age'        => 'nullable|integer|min:16',

            // 'gender': không bắt buộc, nếu có thì chỉ chấp nhận giá trị 'male' hoặc 'female'
            'gender'     => 'nullable|in:male,female',

            // 'class_name': không bắt buộc, nếu có thì là chuỗi tối đa 50 ký tự
            'class_name' => 'nullable|string|max:50',
        ]);

        // Student::create($validated): tạo bản ghi mới trong bảng students
        // $validated đã được lọc sạch và an toàn (chỉ chứa các trường đã khai báo trong validate)
        // Chỉ các trường nằm trong $fillable của Model mới được ghi vào DB (tránh Mass Assignment)
        Student::create($validated);

        // redirect('/students/db'): chuyển hướng người dùng đến trang danh sách DB
        // ->with('success', '...'): đính kèm thông báo flash vào session
        //   → Thông báo chỉ tồn tại trong 1 request tiếp theo, sau đó tự động xóa
        //   → Trong layout app.blade.php sẽ có đoạn code hiển thị session('success')
        return redirect('/students/db')->with('success', 'Tạo mới sinh viên thành công!');
    }
}
