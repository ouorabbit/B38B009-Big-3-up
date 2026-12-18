<?php
require __DIR__ . '/common.php';

if (!isset($_SESSION['username'])) {
    reply(['error' => '請先登入。'], 401);
}

$db = database();
$user = $_SESSION['username'];
$name = field('name');
$tel = field('tel');
$id = (int)field('id');

// 搜尋姓名和電話，空白表示不限制該欄位。
if ($action === 'list') {
    $sql = 'SELECT id, name, tel FROM contact
            WHERE username = ? AND INSTR(name, ?) > 0 AND INSTR(tel, ?) > 0
            ORDER BY id DESC';
    $stmt = $db->prepare($sql);
    $stmt->bind_param('sss', $user, $name, $tel);
    $stmt->execute();
    reply($stmt->get_result()->fetch_all(MYSQLI_ASSOC));
}

if ($action === 'add' || $action === 'edit') {
    if (!preg_match('/^.{1,20}$/uD', $name) || !preg_match('/^(?=.*[0-9])[0-9+() -]{1,20}$/D', $tel)) {
        reply(['error' => '請填寫姓名與有效的電話，兩欄各限 20 字。'], 400);
    }
}

switch ($action) {
    case 'add':
        $stmt = $db->prepare('INSERT INTO contact (username, name, tel) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $user, $name, $tel);
        break;
    case 'edit':
        $stmt = $db->prepare('UPDATE contact SET name = ?, tel = ? WHERE id = ? AND username = ?');
        $stmt->bind_param('ssis', $name, $tel, $id, $user);
        break;
    case 'delete':
        $stmt = $db->prepare('DELETE FROM contact WHERE id = ? AND username = ?');
        $stmt->bind_param('is', $id, $user);
        break;
    default:
        reply(['error' => '操作錯誤。'], 400);
}
$stmt->execute();
reply(['ok' => true]);
