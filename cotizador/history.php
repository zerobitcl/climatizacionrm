<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/store.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
cotizador_require_json();

$rows = [];
foreach (cotizador_history() as $row) {
    $rows[] = [
        'id' => $row['id'] ?? '',
        'fecha' => $row['fecha'] ?? '',
        'cliente' => $row['cliente'] ?? '',
        'servicio' => $row['servicio'] ?? '',
        'total' => $row['total'] ?? 0,
        'pdfUrl' => $row['pdfUrl'] ?? '',
        'payload' => $row['payload'] ?? null,
    ];
}

echo json_encode(['success' => true, 'quotes' => $rows, 'next' => cotizador_next_number()], JSON_UNESCAPED_UNICODE);
