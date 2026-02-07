<?php
declare(strict_types=1);
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: index.php');
  exit;
}
$name = (string)($_SESSION['user_name'] ?? 'User');
$email = (string)($_SESSION['user_email'] ?? '');
?>
<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dashboard — NovaAuth</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="bg">
    <div class="blob b1"></div>
    <div class="blob b2"></div>
    <div class="blob b3"></div>
    <div class="noise" aria-hidden="true"></div>
  </div>

  <header class="topbar">
    <div class="brand">
      <div class="logo" aria-hidden="true"></div>
      <span>Nova<span class="muted">Auth</span></span>
    </div>
    <div class="top-actions">
      <button class="icon-btn" id="themeBtn" aria-label="Schimbă tema">
        <span id="themeIcon" aria-hidden="true">☾</span>
      </button>
      <a class="link" href="logout.php">Logout</a>
    </div>
  </header>

  <main class="shell">
    <section class="card" style="grid-template-columns: 1fr;">
      <div class="card-left">
        <h1>Bine ai venit, <?= htmlspecialchars($name) ?> 👋</h1>
        <p class="lead">Ești logat ca <b><?= htmlspecialchars($email) ?></b>. Aici pui orice conținut vrei (profil, setări etc.).</p>

        <div class="stat">
          <div class="kpi">✅ Autentificat</div>
          <div class="desc">Sesiune activă (PHP session)</div>
        </div>
      </div>
    </section>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>
    echo '<pre>';
var_dump($_SESSION);
die;

  </main>

  <script src="app.js"></script>
</body>
</html>





