<?php
header('Content-Type: application/json; charset=utf-8');

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data) || !isset($data['items']) || !is_array($data['items'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Невірний формат даних'], JSON_UNESCAPED_UNICODE);
    exit;
}

$items = [];
foreach ($data['items'] as $item) {
    $title   = trim((string)($item['title']   ?? ''));
    $content = trim((string)($item['content'] ?? ''));

    if ($title === '' && $content === '') {
        continue;
    }

    $items[] = [
        'title'   => $title,
        'content' => $content,
    ];
}

if (!$items) {
    http_response_code(400);
    echo json_encode(['error' => 'Порожній акордеон'], JSON_UNESCAPED_UNICODE);
    exit;
}

$payload = [
    'saved_at' => date('c'),
    'items'    => $items,
];

$file = __DIR__ . '/data/accordion.json';

$dir = dirname($file);
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

if (file_put_contents($file, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)) === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Не вдалося записати файл'], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['ok' => true, 'count' => count($items)], JSON_UNESCAPED_UNICODE);
