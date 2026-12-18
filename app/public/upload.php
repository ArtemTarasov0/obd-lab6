<?php require __DIR__ . '/../src/db.php';
if (!isset($_SESSION['uid'])) { page_start('Завантаження файлів'); echo 'Спершу увійдіть.'; page_end(); exit; }
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['f'])) {
    csrf_check();
    $f = $_FILES['f'];
    $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'application/pdf' => 'pdf'];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024 || !is_uploaded_file($f['tmp_name'])) {
        $msg = 'Помилка завантаження або завеликий файл';
    } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if (!isset($allowed[$mime])) {
            $msg = 'Недозволений тип файлу';
        } else {
            $dir = __DIR__ . '/uploads';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
            if (move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) {
                $msg = "Файл збережено: <a href='/uploads/" . h($name) . "'>" . h($name) . "</a>";
            } else {
                $msg = 'Не вдалося зберегти файл';
            }
        }
    }
}
page_start('Завантаження файлів');
if ($msg !== '') echo $msg;
?>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <input type="file" name="f"> <button>Завантажити</button>
</form>
<?php page_end();
