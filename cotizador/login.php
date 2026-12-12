<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once dirname(__DIR__) . '/includes/config.php';

if (cotizador_authed()) {
    header('Location: /cotizador/');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pin = trim((string)($_POST['pin'] ?? ''));
    $lock = (int)($_SESSION['cotizador_lock'] ?? 0);
    if ($lock > time()) {
        $error = 'Demasiados intentos. Espera unos minutos.';
    } elseif (cotizador_login($pin)) {
        header('Location: /cotizador/');
        exit;
    } else {
        $error = 'PIN incorrecto.';
    }
}
?>
<!DOCTYPE html>
<html lang="es-CL">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>Acceso cotizador | Climatización RM</title>
  <link rel="stylesheet" href="/assets/css/cotizador.css?v=1">
</head>
<body class="login">
  <main class="login__card">
    <img src="/assets/img/climatizacion-rm-isotipo.webp" width="48" height="48" alt="">
    <p class="login__k">Uso interno</p>
    <h1>Cotizador</h1>
    <p class="login__ally">
      <img src="/assets/img/boreal-integrales-spa-logo.png" width="36" height="36" alt="Boreal Integrales SpA">
      <span>Ejecución técnica<br><b>Boreal Integrales SpA</b></span>
    </p>
    <form method="post" action="/cotizador/login" autocomplete="off">
      <label for="pin">PIN de acceso</label>
      <input id="pin" name="pin" type="password" inputmode="numeric" maxlength="12" required autofocus>
      <button type="submit">Ingresar</button>
      <?php if ($error !== ''): ?><p class="login__err" role="alert"><?= e($error) ?></p><?php endif; ?>
    </form>
  </main>
</body>
</html>
