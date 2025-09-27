<?php
$secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
session_set_cookie_params([
  'lifetime' => 0,
  'path'     => '/',
  'domain'   => '',
  'secure'   => $secure,
  'httponly' => true,
  'samesite' => 'Lax'
]);

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if (!isset($_SESSION['initiated'])) {
  session_regenerate_id(true);
  $_SESSION['initiated'] = true;
}

function require_login() {
  if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
  }
}

function on_successful_login($userId) {
  session_regenerate_id(true);
  $_SESSION['user_id'] = (int)$userId;
  $_SESSION['last_active'] = time();
}

function enforce_session_timeout($ttl = 3600) {
  if (!empty($_SESSION['last_active']) && time() - $_SESSION['last_active'] > $ttl) {
    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit;
  }
  $_SESSION['last_active'] = time();
}
