<?php
declare(strict_types=1);
session_start();

/*
  Dacă userul e deja logat, îl trimitem în dashboard
  (auth.php pe JSON setează $_SESSION['user'])
*/
if (isset($_SESSION['user'])) {
  header('Location: dashboard.php');
  exit;
}

/*
  Mesaj opțional (dacă vrei să afișezi erori din auth.php)
*/
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>NovaAuth — Modern Login</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- Background -->
  <div class="bg">
    <div class="blob b1"></div>
    <div class="blob b2"></div>
    <div class="blob b3"></div>
    <div class="noise" aria-hidden="true"></div>
  </div>

  <!-- Topbar -->
  <header class="topbar">
    <div class="brand">
      <div class="logo" aria-hidden="true"></div>
      <span>Nova<span class="muted">Auth</span></span>
    </div>

    <div class="top-actions">
      <button class="icon-btn" id="themeBtn" aria-label="Schimbă tema">
        <span id="themeIcon" aria-hidden="true">☾</span>
      </button>
      <a class="link" href="#" id="helpLink">Ajutor</a>
    </div>
  </header>

  <main class="shell">
    <section class="card">
      <div class="card-left">

        <h1>Autentificare modernă</h1>
        <p class="lead">
          Login / Register real cu PHP + JSON (fără bază de date).
        </p>

        <!-- Tabs -->
        <div class="pill-row" role="tablist">
          <button class="pill active" id="loginTab">Login</button>
          <button class="pill" id="registerTab">Register</button>
        </div>

        <!-- LOGIN -->
        <form id="loginForm" class="form active" method="post" action="auth.php" autocomplete="on">
          <input type="hidden" name="action" value="login">

          <div class="field">
            <label for="loginEmail">Email</label>
            <div class="input-wrap">
              <span class="ico">✉</span>
              <input
                id="loginEmail"
                name="email"
                type="email"
                placeholder="ex: nume@email.com"
                required
              />
            </div>
          </div>

          <div class="field">
            <label for="loginPass">Parolă</label>
            <div class="input-wrap">
              <span class="ico">🔒</span>
              <input
                id="loginPass"
                name="password"
                type="password"
                placeholder="••••••••"
                minlength="6"
                required
              />
              <button type="button" class="peek" data-peek="loginPass">👁</button>
            </div>
          </div>

          <button class="btn primary" type="submit">
            <span>Intră în cont</span>
            <span class="btn-glow"></span>
          </button>

          <p class="mini">
            Nu ai cont?
            <a class="link" href="#" id="toRegister">Creează unul</a>
          </p>
        </form>

        <!-- REGISTER -->
        <form id="registerForm" class="form" method="post" action="auth.php" autocomplete="on">
          <input type="hidden" name="action" value="register">

          <div class="field">
            <label for="regEmail">Email</label>
            <div class="input-wrap">
              <span class="ico">✉</span>
              <input
                id="regEmail"
                name="email"
                type="email"
                placeholder="ex: nume@email.com"
                required
              />
            </div>
          </div>

          <div class="field">
            <label for="regPass">Parolă</label>
            <div class="input-wrap">
              <span class="ico">🔒</span>
              <input
                id="regPass"
                name="password"
                type="password"
                placeholder="minim 6 caractere"
                minlength="6"
                required
              />
              <button type="button" class="peek" data-peek="regPass">👁</button>
            </div>
          </div>

          <button class="btn primary" type="submit">
            <span>Creează cont</span>
            <span class="btn-glow"></span>
          </button>

          <p class="mini">
            Ai deja cont?
            <a class="link" href="#" id="toLogin">Autentifică-te</a>
          </p>
        </form>

        <!-- Flash message -->
        <?php if ($flash): ?>
          <div class="flash <?= $flash['type'] === 'ok' ? 'ok' : 'bad' ?>">
            <?= htmlspecialchars($flash['msg']) ?>
          </div>
        <?php endif; ?>

      </div>

      <!-- Right panel -->
      <aside class="card-right">
        <div class="shine"></div>

        <div class="stat">
          <div class="kpi">⚡ Rapid</div>
          <div class="desc">PHP simplu + fișier JSON</div>
        </div>

        <div class="stat">
          <div class="kpi">🔐 Sigur</div>
          <div class="desc">Parole hash-uite + sesiuni</div>
        </div>

        <div class="stat">
          <div class="kpi">🎨 Elegant</div>
          <div class="desc">Design modern, neschimbat</div>
        </div>
      </aside>
    </section>

    <div class="toast" id="toast"></div>
  </main>

  <script src="app.js"></script>
</body>
</html>









