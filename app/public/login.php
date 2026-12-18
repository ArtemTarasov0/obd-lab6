<?php
require __DIR__ . '/../src/db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $login = v_login((string)($_POST['login'] ?? ''));
    $pass  = (string)($_POST['password'] ?? '');
    $row   = false;
    if ($login !== null) {
        $st = $pdo->prepare('SELECT id, login, password_hash, role FROM users WHERE login = ?');
        $st->execute([$login]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
    }
    if ($row && password_verify($pass, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['uid']   = $row['id'];
        $_SESSION['login'] = $row['login'];
        $_SESSION['role']  = $row['role'];
        $msg = 'Вітаю, ' . h($row['login']) . '!';
    } else {
        $msg = 'Невірний логін або пароль';
    }
}
page_start('Вхід');
if ($msg !== '') echo $msg;
?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  Логін: <input name="login"> Пароль: <input name="password" type="password">
  <button>Увійти</button>
</form>
<?php page_end();
