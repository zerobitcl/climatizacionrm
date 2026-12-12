<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

function cotizador_config(): array {
    static $cfg = null;
    if ($cfg !== null) {
        return $cfg;
    }
    $defaults = ['api2pdf_key' => '', 'cotizador_pin' => '4821'];
    $file = dirname(__DIR__) . '/includes/config.local.php';
    $local = is_readable($file) ? include $file : [];
    $cfg = array_merge($defaults, is_array($local) ? $local : []);
    return $cfg;
}

function cotizador_pin(): string {
    $pin = trim((string)(cotizador_config()['cotizador_pin'] ?? '4821'));
    return $pin !== '' ? $pin : '4821';
}

function cotizador_authed(): bool {
    return !empty($_SESSION['cotizador_ok']) && $_SESSION['cotizador_ok'] === true;
}

function cotizador_csrf(): string {
    if (empty($_SESSION['cotizador_csrf'])) {
        $_SESSION['cotizador_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['cotizador_csrf'];
}

function cotizador_csrf_ok(?string $token): bool {
    return is_string($token) && hash_equals(cotizador_csrf(), $token);
}

function cotizador_require_page(): void {
    if (!cotizador_authed()) {
        header('Location: /cotizador/login');
        exit;
    }
}

function cotizador_require_json(): void {
    if (!cotizador_authed()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Sesión vencida. Vuelve a ingresar el PIN.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

function cotizador_login(string $pin): bool {
    $fails = (int)($_SESSION['cotizador_fails'] ?? 0);
    $lock = (int)($_SESSION['cotizador_lock'] ?? 0);
    if ($lock > time()) {
        return false;
    }
    if (hash_equals(cotizador_pin(), $pin)) {
        $_SESSION['cotizador_ok'] = true;
        $_SESSION['cotizador_fails'] = 0;
        session_regenerate_id(true);
        cotizador_csrf();
        return true;
    }
    $fails++;
    $_SESSION['cotizador_fails'] = $fails;
    if ($fails >= 8) {
        $_SESSION['cotizador_lock'] = time() + 300;
        $_SESSION['cotizador_fails'] = 0;
    }
    return false;
}

function cotizador_logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
