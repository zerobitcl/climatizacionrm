<?php
declare(strict_types=1);

function cotizador_data_file(): string {
    return __DIR__ . '/data/history.json';
}

function cotizador_history(): array {
    $file = cotizador_data_file();
    if (!is_readable($file)) {
        return [];
    }
    $raw = file_get_contents($file);
    $data = json_decode($raw ?: '[]', true);
    return is_array($data) ? $data : [];
}

function cotizador_next_number(): string {
    $prefix = 'CRM-' . date('Ymd') . '-';
    $max = 0;
    foreach (cotizador_history() as $row) {
        $id = (string)($row['id'] ?? '');
        if (str_starts_with($id, $prefix)) {
            $max = max($max, (int)substr($id, strlen($prefix)));
        }
    }
    return $prefix . str_pad((string)($max + 1), 3, '0', STR_PAD_LEFT);
}

function cotizador_save(array $record): void {
    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $file = cotizador_data_file();
    $fp = fopen($file, 'c+');
    if (!$fp) {
        return;
    }
    flock($fp, LOCK_EX);
    $raw = stream_get_contents($fp);
    $history = json_decode($raw ?: '[]', true);
    if (!is_array($history)) {
        $history = [];
    }
    $history = array_values(array_filter($history, static fn($row) => ($row['id'] ?? '') !== ($record['id'] ?? '')));
    array_unshift($history, $record);
    $history = array_slice($history, 0, 200);
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($history, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n");
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
}
