<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/document.php';
require_once __DIR__ . '/store.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');

cotizador_require_json();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido.']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Payload inválido.']);
    exit;
}
if (!cotizador_csrf_ok($data['csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Token de sesión inválido. Recarga la página.']);
    exit;
}

unset($data['csrf']);
$quote = cot_sanitize($data);
if ($quote['client']['name'] === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'El nombre o razón social del cliente es obligatorio.']);
    exit;
}
if ($quote['items'] === []) {
    http_response_code(422);
    echo json_encode(['success' => false, 'error' => 'Agrega al menos una partida con descripción.']);
    exit;
}
if ($quote['number'] === '') {
    $quote['number'] = cotizador_next_number();
}

$html = cot_document_html($quote);
$key = trim((string)(cotizador_config()['api2pdf_key'] ?? ''));

$record = [
    'id' => $quote['number'],
    'fecha' => date('c'),
    'cliente' => $quote['client']['name'],
    'servicio' => $quote['serviceLabel'],
    'total' => $quote['total'],
    'payload' => $data,
    'pdfUrl' => '',
];

if ($key === '') {
    cotizador_save($record);
    echo json_encode([
        'success' => true,
        'previewOnly' => true,
        'number' => $quote['number'],
        'html' => $html,
        'message' => 'La cotización quedó guardada. Falta la clave de API2PDF: puedes imprimir la vista o guardarla como PDF desde el navegador.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$safe = preg_replace('/[^A-Za-z0-9\-]/', '_', $quote['number']) ?: 'COT';
$payload = [
    'html' => $html,
    'inline' => true,
    'fileName' => 'Cotizacion_' . $safe . '.pdf',
    'options' => [
        'delay' => 400,
        'displayHeaderFooter' => false,
        'printBackground' => true,
        'preferCSSPageSize' => true,
        'format' => 'A4',
        'margin' => ['top' => '0mm', 'right' => '0mm', 'bottom' => '0mm', 'left' => '0mm'],
        'marginTop' => '0',
        'marginBottom' => '0',
        'marginLeft' => '0',
        'marginRight' => '0',
    ],
];

$endpoints = [
    'https://v2.api2pdf.com/chrome/html',
    'https://v2.api2pdf.com/chrome/pdf/html',
];

$api = null;
$httpCode = 0;
$lastError = 'No se pudo generar el PDF.';

foreach ($endpoints as $endpoint) {
    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: ' . $key,
        ],
    ]);
    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        $lastError = 'Error de conexión con API2PDF: ' . $curlErr;
        continue;
    }
    $decoded = json_decode((string) $response, true);
    if (!is_array($decoded)) {
        $lastError = 'Respuesta inesperada de API2PDF (HTTP ' . $httpCode . ').';
        continue;
    }
    $url = (string)($decoded['pdf'] ?? $decoded['FileUrl'] ?? $decoded['fileUrl'] ?? '');
    $ok = ($httpCode === 200) && $url !== '' && (($decoded['Success'] ?? true) !== false);
    if ($ok) {
        $api = $url;
        break;
    }
    $lastError = (string)($decoded['error'] ?? $decoded['Error'] ?? $decoded['Message'] ?? ('API2PDF respondió HTTP ' . $httpCode . '.'));
    if ($httpCode === 401 || $httpCode === 403) {
        break;
    }
}

if ($api === null) {
    http_response_code(502);
    echo json_encode(['success' => false, 'error' => $lastError], JSON_UNESCAPED_UNICODE);
    exit;
}

$record['pdfUrl'] = $api;
$record['payload']['number'] = $quote['number'];
cotizador_save($record);

echo json_encode([
    'success' => true,
    'previewOnly' => false,
    'number' => $quote['number'],
    'pdfUrl' => $api,
], JSON_UNESCAPED_UNICODE);
