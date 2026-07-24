<?php
declare(strict_types=1);

/**
 * Front Controller — MỘT CỬA duy nhất của toàn app.
 */

// 1. Khởi tạo session để dùng cho Flash Message
session_start(); 

// 2. Định nghĩa Whitelist (Ánh xạ controller sang file và tên class)
$controllerMap = [
    'category' => [
        'file'  => __DIR__ . '/../controllers/CategoryController.php',
        'class' => 'CategoryController'
    ],
    // Bạn có thể thêm các controller khác ở đây sau này
];

// Các action hợp lệ cho toàn bộ ứng dụng (hoặc có thể chia nhỏ theo controller)
$allowedActions = ['index', 'create', 'edit', 'delete'];

// 3. Lấy input từ URL
$controllerKey = $_GET['controller'] ?? 'category';
$action        = $_GET['action'] ?? 'index';

// 4. Kiểm tra Whitelist
if (!isset($controllerMap[$controllerKey])) {
    http_response_code(404);
    die('404 — Controller không tồn tại.');
}

if (!in_array($action, $allowedActions, true)) {
    http_response_code(404);
    die('404 — Action không hợp lệ.');
}

// 5. Nạp file Controller
require_once $controllerMap[$controllerKey]['file'];

// 6. Khởi tạo Controller và gọi Action
$className = $controllerMap[$controllerKey]['class'];

if (!class_exists($className)) {
    http_response_code(500);
    die("500 — Lỗi hệ thống: Không tìm thấy class $className.");
}

$controller = new $className();

if (!method_exists($controller, $action)) {
    http_response_code(404);
    die("404 — Controller không hỗ trợ action '$action'.");
}

// Gọi action
$controller->$action();
