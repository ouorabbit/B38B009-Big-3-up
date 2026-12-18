<?php
require __DIR__ . '/common.php';

if ($action === 'status') {
    reply(['loggedIn' => isset($_SESSION['username'])]);
}

if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    reply(['loggedIn' => false]);
}

if ($action !== 'login') {
    reply(['error' => '操作錯誤。'], 400);
}

$db = database();
$username = field('username');
$password = $_POST['password'] ?? '';
$stmt = $db->prepare('SELECT username, password FROM students WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student || !is_string($password) || !password_verify($password, $student['password'])) {
    reply(['error' => '帳號或密碼錯誤，請重新輸入。'], 401);
}

session_regenerate_id(true);
$_SESSION['username'] = $student['username'];
reply(['loggedIn' => true]);
