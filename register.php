<?php
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';
  $name  = trim($_POST['name'] ?? '');

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Geçersiz e-posta';
  } elseif (strlen($pass) < 8) {
    $error = 'Şifre en az 8 karakter olmalı';
  } elseif ($name === '') {
    $error = 'İsim gerekli';
  }

  if (empty($error)) {
    try {
      $pdo = db();
      $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
      $stmt->execute([$email]);
      if ($stmt->fetch()) {
        $error = 'Bu e-posta zaten kayıtlı';
      } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$name, $email, $hash]);
        header('Location: login.php?registered=1');
        exit;
      }
    } catch (Throwable $e) {
      $error = 'Beklenmeyen bir hata oluştu';
    }
  }
}
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kayıt Ol</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
<main class="container">
  <h1>Kayıt Ol</h1>
  <?php if (!empty($error)): ?>
    <article class="contrast"><strong><?=htmlspecialchars($error)?></strong></article>
  <?php endif; ?>
  <form method="post" autocomplete="off">
    <label>İsim
      <input name="name" required value="<?=htmlspecialchars($name ?? '')?>">
    </label>
    <label>E-posta
      <input type="email" name="email" required value="<?=htmlspecialchars($email ?? '')?>">
    </label>
    <label>Şifre
      <input type="password" name="password" required minlength="8">
    </label>
    <button type="submit">Kayıt Ol</button>
    <a href="login.php">Girişe dön</a>
  </form>
</main>
</body>
</html>
