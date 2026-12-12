<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
cotizador_logout();
header('Location: /cotizador/login');
exit;
