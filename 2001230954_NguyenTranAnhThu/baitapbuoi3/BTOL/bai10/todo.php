<?php
$file = 'todo.json';
// Đọc dữ liệu từ file JSON, nếu file rỗng hoặc lỗi thì trả về mảng rỗng
$tasks = json_decode(file_get_contents($file), true) ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Thêm task mới
    if ($action == 'add' && !empty($_POST['task'])) {
        $tasks[] = ['id' => time(), 'task' => htmlspecialchars($_POST['task']), 'done' => false];
    } 
    // Xóa task
    elseif ($action == 'delete') {
        $tasks = array_values(array_filter($tasks, fn($t) => $t['id'] != $_POST['id']));
    } 
    // Đánh dấu hoàn thành
    elseif ($action == 'toggle') {
        foreach ($tasks as &$t) {
            if ($t['id'] == $_POST['id']) $t['done'] = !$t['done'];
        }
    }
    // Lưu lại vào file JSON
    file_put_contents($file, json_encode($tasks));
}

// Trả về danh sách hiện tại cho JS
echo json_encode($tasks);
?>