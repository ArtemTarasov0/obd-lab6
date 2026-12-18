<?php require __DIR__ . '/../src/db.php';
if (!isset($_SESSION['uid'])) { page_start('Переказ коштів'); echo 'Спершу увійдіть.'; page_end(); exit; }
$uid = (int)$_SESSION['uid'];
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $to = filter_var($_POST['to'] ?? '', FILTER_VALIDATE_INT);
    $amount = v_amount($_POST['amount'] ?? null);
    if ($to === false || $to <= 0 || $to === $uid || $amount === null) {
        $msg = 'Невірний отримувач або сума';
    } else {
        try {
            $pdo->beginTransaction();
            $st = $pdo->prepare('SELECT id FROM users WHERE id = ?');
            $st->execute([$to]);
            if (!$st->fetchColumn()) {
                $pdo->rollBack();
                $msg = 'Отримувача не знайдено';
            } else {
                $st = $pdo->prepare('UPDATE users SET balance = balance - ? WHERE id = ? AND balance >= ?');
                $st->execute([$amount, $uid, $amount]);
                if ($st->rowCount() !== 1) {
                    $pdo->rollBack();
                    $msg = 'Недостатньо коштів';
                } else {
                    $st = $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?');
                    $st->execute([$amount, $to]);
                    $pdo->commit();
                    $msg = "Переказано $amount користувачу #$to";
                }
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log($e->getMessage());
            $msg = 'Помилка під час переказу';
        }
    }
}
page_start('Переказ коштів');
if ($msg !== '') echo h($msg);
$st = $pdo->prepare('SELECT balance FROM users WHERE id = ?');
$st->execute([$uid]);
$bal = $st->fetchColumn();
echo '<p>Ваш баланс: ' . h($bal) . '</p>';
?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  Кому (ID): <input name="to"> Сума: <input name="amount"> <button>Надіслати</button>
</form>
<?php page_end();
