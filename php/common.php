<?php
// 登入和通訊錄共用的設定
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function reply($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// 只接受本站 JavaScript 送出的表單，不開放跨站請求。
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'XMLHttpRequest') {
    reply(['error' => '請由網站操作。'], 403);
}

session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);

function field($key) {
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}

function database() {
    // XAMPP 預設值；不同的連線設定放在本機 config.php。
    $host = getenv('B38_DB_HOST') ?: 'localhost';
    $user = getenv('B38_DB_USER') ?: 'root';
    $password = getenv('B38_DB_PASSWORD') ?: '';
    if (is_file(__DIR__ . '/config.php')) {
        require __DIR__ . '/config.php';
    }
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli($host, $user, $password, 'b38_final');
    $db->set_charset('utf8mb4');
    return $db;
}

set_exception_handler(function ($exception) {
    error_log($exception->getMessage());
    reply(['error' => '資料庫操作失敗，請確認 MySQL 已啟動、連線設定正確且已匯入 database.sql。'], 500);
});

$action = field('action');
