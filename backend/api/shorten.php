<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Parse JSON body
$body = json_decode(file_get_contents('php://input'), true);
$url  = trim($body['url'] ?? '');

// Validate input
if (empty($url)) {
    http_response_code(400);
    echo json_encode(['error' => 'URL cannot be empty.']);
    exit;
}

if (!filter_var($url, FILTER_VALIDATE_URL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid URL format.']);
    exit;
}

$pdo = getDBConnection();

// Check if URL already exists — return existing short code
$stmt = $pdo->prepare('SELECT short_code FROM urls WHERE original_url = ? LIMIT 1');
$stmt->execute([$url]);
$existing = $stmt->fetch();

if ($existing) {
    $shortCode = $existing['short_code'];
} else {
    // Generate a unique 6-character code
    do {
        $shortCode = generateShortCode(6);
        $check = $pdo->prepare('SELECT id FROM urls WHERE short_code = ?');
        $check->execute([$shortCode]);
    } while ($check->fetch());

    $insert = $pdo->prepare('INSERT INTO urls (short_code, original_url) VALUES (?, ?)');
    $insert->execute([$shortCode, $url]);
}

$baseUrl = getBaseUrl();
echo json_encode([
    'short_url'  => $baseUrl . '/' . $shortCode,
    'short_code' => $shortCode,
    'original_url' => $url,
]);

// ── Helpers ──────────────────────────────────────────────────────────────────

function generateShortCode(int $length): string {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $code  = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $code;
}

function getBaseUrl(): string {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host     = $_SERVER['HTTP_HOST'] ?? 'short.me';
    return $protocol . '://' . $host;
}
