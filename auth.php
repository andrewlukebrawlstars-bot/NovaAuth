<?php
session_start();

$file = __DIR__ . '/users.json';

/* asigură existența fișierului */
if (!file_exists($file)) {
  file_put_contents($file, '[]');
}

/* citește userii */
$users = json_decode(file_get_contents($file), true);
if (!is_array($users)) {
  $users = [];
}

function save_users(array $users, string $file): void {
  file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));
}

$action = $_POST['action'] ?? '';

/* ================= REGISTER ================= */
if ($action === 'register') {
  $email = strtolower(trim($_POST['email'] ?? ''));
  $pass  = $_POST['password'] ?? '';

  if ($email === '' || strlen($pass) < 6) {
    $_SESSION['flash'] = [
      'type' => 'bad',
      'msg'  => 'Date invalide'
    ];
    header('Location: index.php');
    exit;
  }

  foreach ($users as $u) {
    if ($u['email'] === $email) {
      $_SESSION['flash'] = [
        'type' => 'bad',
        'msg'  => 'Email deja existent'
      ];
      header('Location: index.php');
      exit;
    }
  }

  $users[] = [
    'email'    => $email,
    'password' => password_hash($pass, PASSWORD_DEFAULT)
  ];

  save_users($users, $file);

  $_SESSION['flash'] = [
    'type' => 'ok',
    'msg'  => 'Cont creat cu succes. Te poți autentifica.'
  ];

  header('Location: index.php');
  exit;
}

/* ================= LOGIN ================= */
if ($action === 'login') {
  $email = strtolower(trim($_POST['email'] ?? ''));
  $pass  = $_POST['password'] ?? '';

  foreach ($users as $u) {
    if ($u['email'] === $email && password_verify($pass, $u['password'])) {
      $_SESSION['user'] = $email;
      header('Location: dashboard.php');
      exit;
    }
  }

  $_SESSION['flash'] = [
    'type' => 'bad',
    'msg'  => 'Email sau parolă greșită'
  ];

  header('Location: index.php');
  exit;
}

/* fallback */
header('Location: index.php');
exit;








