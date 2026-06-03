<?php
// quanly/save_token.php
header('Content-Type: application/json');

// Lấy dữ liệu Token gửi lên từ file index.html
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['token']) && !empty($data['token'])) {
    $token = trim($data['token']);
    $file = 'tokens.txt';

    // Đọc danh sách token hiện có trong file (nếu có)
    $existing_tokens = [];
    if (file_exists($file)) {
        $existing_tokens = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    }

    // Kiểm tra xem token này đã được lưu chưa để tránh lưu trùng lặp
    if (!in_array($token, $existing_tokens)) {
        // Thêm token mới vào cuối file
        file_put_contents($file, $token . PHP_EOL, FILE_APPEND | LOCK_EX);
        echo json_encode(['status' => 'success', 'message' => 'Đã lưu token mới thành công']);
    } else {
        echo json_encode(['status' => 'success', 'message' => 'Token này đã tồn tại trên hệ thống']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Dữ liệu token bị trống']);
}
?>