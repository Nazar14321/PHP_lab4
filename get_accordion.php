<?php
header('Content-Type: application/json; charset=utf-8');

$file = __DIR__ . '/data/accordion.json';

if (!is_file($file)) {
    echo json_encode(['items' => []], JSON_UNESCAPED_UNICODE);
    exit;
}

$json = file_get_contents($file);
if ($json === false) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Не вдалося прочитати файл',
        'items' => [],
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$data = json_decode($json, true);
if (!is_array($data) || !isset($data['items']) || !is_array($data['items'])) {
    echo json_encode(['items' => []], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['items' => $data['items']], JSON_UNESCAPED_UNICODE);