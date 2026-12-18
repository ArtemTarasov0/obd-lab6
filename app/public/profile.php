<?php require __DIR__ . '/../src/db.php';
if (!isset($_SESSION['uid'])) { page_start('Профіль'); echo 'Спершу увійдіть.'; page_end(); exit; }
$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : (int)$_SESSION['uid'];
if ($id === false || $id <= 0) {
    http_response_code(400); page_start('Профіль'); echo 'Некоректний ID'; page_end(); exit;
}
if ($id !== (int)$_SESSION['uid'] && ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403); page_start('Профіль'); echo 'Доступ заборонено'; page_end(); exit;
}
page_start('Профіль');
$st = $pdo->prepare('SELECT login, email, secret_note, balance FROM users WHERE id = ?');
$st->execute([$id]);
$row = $st->fetch(PDO::FETCH_ASSOC);
if ($row) {
    echo '<p>Логін: ' . h($row['login']) . '<br>Email: ' . h($row['email']) . '<br>Баланс: ' . h($row['balance']) . '<br>Нотатка: ' . h($row['secret_note']) . '</p>';
} else echo 'Не знайдено';
page_end();
