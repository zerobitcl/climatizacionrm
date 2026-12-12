<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/document.php';

cotizador_require_page();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);
if (!is_array($data)) {
    http_response_code(400);
    echo 'Payload inválido';
    exit;
}
if (!cotizador_csrf_ok($data['csrf'] ?? null)) {
    http_response_code(403);
    echo 'Token inválido';
    exit;
}

$quote = cot_sanitize($data);
header('Content-Type: text/html; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
echo cot_document_html($quote);
