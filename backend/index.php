<?php
require_once __DIR__ . '/config/database.php';

$code = trim($_GET['code'] ?? '');

if (empty($code)) {
    // No code — serve the frontend
    // In production, your web server (Apache/Nginx) should serve the React build directly.
    // This fallback is for local dev with PHP's built-in server.
    $frontendIndex = __DIR__ . '/../frontend/dist/index.html';
    if (file_exists($frontendIndex)) {
        readfile($frontendIndex);
    } else {
        http_response_code(200);
        echo '<p>Frontend not built yet. Run <code>npm run build</code> inside /frontend.</p>';
    }
    exit;
}

// Sanitise: only allow alphanumeric codes
if (!preg_match('/^[a-zA-Z0-9]{4,10}$/', $code)) {
    http_response_code(400);
    echo 'Invalid short code.';
    exit;
}

$pdo  = getDBConnection();
$stmt = $pdo->prepare('SELECT original_url FROM urls WHERE short_code = ? LIMIT 1');
$stmt->execute([$code]);
$row  = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    echo '404 — Short link not found.';
    exit;
}

header('Location: ' . $row['original_url'], true, 302);
exit;
