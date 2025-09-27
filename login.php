<?php
require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';

$loginError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';

  try {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    usleep(200000);

    if ($user && password_verify($pass, $user['password_hash'])) {
      on_successful_login($user['id']);
      header('Location: dashboard.php');
      exit;
    } else {
      $loginError = 'E-posta veya şifre hatalı';
    }
  } catch (Throwable $e) {
    $loginError = 'Beklenmeyen bir hata oluştu';
  }
}
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Giriş Yap</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
<main class="container">
  <h1>Giriş Yap</h1>
  <?php if ($loginError): ?>
    <article class="contrast"><strong><?=htmlspecialchars($loginError)?></strong></article>
  <?php elseif (!empty($_GET['registered'])): ?>
    <article class="contrast"><strong>Kayıt başarılı! Giriş yapabilirsiniz.</strong></article>
  <?php elseif (!empty($_GET['timeout'])): ?>
    <article class="contrast"><strong>Oturum süreniz doldu, tekrar giriş yapın.</strong></article>
  <?php endif; ?>
  <form method="post" autocomplete="off">
    <label>E-posta
      <input type="email" name="email" required>
    </label>
    <label>Şifre
      <input type="password" name="password" required minlength="8">
    </label>
    <button type="submit">Giriş</button>
    <a href="register.php">Kayıt Ol</a>
  </form>
</main>
</body>
</html>
