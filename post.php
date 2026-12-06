<?php
session_start();

if (!$_POST['roots'] || !$_POST['subj'] || !$_POST['name'] || !$_POST['content']) {
  // print_r($_POST);
  exit('Заполните все поля');
}

if (!isset($_POST['captcha'], $_SESSION['captcha']) || (int)$_POST['captcha'] !== (int)$_SESSION['captcha']) {
  exit('Неверный ответ на капчу ' . $_POST['captcha'] . ' != ' . $_SESSION['captcha']);
}
unset($_SESSION['captcha']);

$uploadDir = __DIR__ . '/' . $_POST['ch'] . '/' . $_POST['roots'] . '/' . $_POST['subj'] . '/';
is_dir($uploadDir) || mkdir($uploadDir, 0777, true);

if (file_put_contents($fn=($uploadDir . $_POST['name']), $_POST['content'])) {
  chmod($fn, 0666);
  echo 'Файл успешно загружен: ' . htmlspecialchars($fn), "<br>";
} else {
  echo "<br>", error_get_last()['message'];
}
system('python3 update.py ' . $_POST['ch']);
