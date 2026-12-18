<?php require __DIR__ . '/../src/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $author = trim((string)($_POST['author'] ?? ''));
    $body   = trim((string)($_POST['body'] ?? ''));
    if ($author === '' || $body === '' || strlen($author) > 200 || strlen($body) > 4000) {
        $err = "Заповніть ім'я та повідомлення.";
    } else {
        $st = $pdo->prepare('INSERT INTO messages (author, body) VALUES (?, ?)');
        $st->execute([$author, $body]);
    }
}
page_start('Гостьова книга');
if ($err !== '') echo '<p>' . h($err) . '</p>';
?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  Ім'я: <input name="author" maxlength="100"><br><textarea name="body" rows="3" cols="40" maxlength="1000"></textarea><br><button>Надіслати</button>
</form><hr>
<?php
foreach ($pdo->query('SELECT author, body, created_at FROM messages ORDER BY id DESC') as $m) {
    echo '<p><b>' . h($m['author']) . '</b> (' . h($m['created_at']) . '):<br>' . h($m['body']) . '</p>';
}
page_end();
