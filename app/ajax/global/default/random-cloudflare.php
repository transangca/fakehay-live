<?php
require $_SERVER['DOCUMENT_ROOT'].'/function/connect/config.ini.php';
header('Content-Type: application/json; charset=utf-8');

if (!class_exists('PDO')) {
    http_response_code(500);
    echo json_encode(['error' => 'PHP PDO extension is not enabled']);
    exit;
}

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=utf8mb4',
    $config['server'] ?? 'localhost',
    $config['database'] ?? ''
);

$pdoOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $db = new PDO(
        $dsn,
        $config['username'] ?? '',
        $config['password'] ?? '',
        $pdoOptions
    );
} catch (Throwable $firstError) {
    try {
        $db = new PDO($dsn, 'root', '', $pdoOptions);
    } catch (Throwable $secondError) {
        http_response_code(500);
        echo json_encode(['error' => 'Database unavailable: '.$secondError->getMessage()]);
        exit;
    }
}

$db->exec("CREATE TABLE IF NOT EXISTS edge_random_records (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kind VARCHAR(40) NOT NULL,
    value_text VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

function jsonInput(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $parsed = json_decode($raw, true);
    return is_array($parsed) ? $parsed : [];
}

function makeRandom(string $kind, int $size): string {
    $size = max(6, min(64, $size));
    if ($kind === 'email') {
        $name = substr(bin2hex(random_bytes(8)), 0, max(6, min(14, $size - 8)));
        return $name.'@edge-random.io';
    }
    if ($kind === 'username') {
        $alphabet = 'abcdefghijklmnopqrstuvwxyz0123456789';
        $out = 'edge_';
        while (strlen($out) < $size) {
            $out .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        return substr($out, 0, $size);
    }
    if ($kind === 'slug') {
        $words = ['edge','zone','cloud','warp','neo','scale','mesh','core','node','flux','ray'];
        shuffle($words);
        $slug = implode('-', array_slice($words, 0, 3)).'-'.random_int(100, 9999);
        return substr($slug, 0, $size);
    }
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $out = '';
    for ($i = 0; $i < $size; $i++) {
        $out .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
    return $out;
}

$mode = $_GET['mode'] ?? 'list';

if ($mode === 'generate') {
    $input = jsonInput();
    $kind = isset($input['kind']) ? trim((string)$input['kind']) : 'token';
    $size = isset($input['size']) ? (int)$input['size'] : 18;
    $item = [
        'kind' => $kind,
        'value' => makeRandom($kind, $size),
    ];
    echo json_encode(['item' => $item], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($mode === 'save') {
    $input = jsonInput();
    $kind = isset($input['kind']) ? trim((string)$input['kind']) : '';
    $value = isset($input['value']) ? trim((string)$input['value']) : '';
    if ($kind === '' || $value === '') {
        http_response_code(422);
        echo json_encode(['error' => 'Missing kind/value'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $stmt = $db->prepare("INSERT INTO edge_random_records (kind, value_text) VALUES (:kind, :value)");
    $stmt->execute([
        ':kind' => $kind,
        ':value' => $value,
    ]);
    echo json_encode(['message' => 'Luu SQL thanh cong'], JSON_UNESCAPED_UNICODE);
    exit;
}

$items = [];
$result = $db->query("SELECT kind, value_text, DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:%s') AS created_at FROM edge_random_records ORDER BY id DESC LIMIT 20");
foreach ($result as $row) {
    $items[] = [
        'kind' => $row['kind'],
        'value' => $row['value_text'],
        'created_at' => $row['created_at'],
    ];
}
$countResult = $db->query("SELECT COUNT(*) AS total FROM edge_random_records");
$countRow = $countResult->fetch();
$total = (int)($countRow['total'] ?? 0);
echo json_encode(['items' => $items, 'total' => $total], JSON_UNESCAPED_UNICODE);
