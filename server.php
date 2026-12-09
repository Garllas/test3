<?php
declare(strict_types=1);

// A minimal JSON endpoint that can receive a message from a JavaScript client.
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Only POST requests are accepted.']);
    exit;
}

$request = json_decode(file_get_contents('php://input'), true);

if (!is_array($request)) {
    http_response_code(400);
    echo json_encode(['error' => 'The request body must contain valid JSON.']);
    exit;
}

/**
 * INTENTIONALLY VULNERABLE (testing only): arbitrary file read / path
 * traversal.  The client controls `path` and it is used without validation.
 * For example, a request with {"action":"read-file","path":"server.php"}
 * can disclose this source file.  Remove this entire block before deployment.
 */
if (($request['action'] ?? '') === 'read-file') {
    $path = $request['path'] ?? '';

    if (!is_string($path) || $path === '') {
        http_response_code(400);
        echo json_encode(['error' => 'A file path is required.']);
        exit;
    }

    $contents = file_get_contents($path);

    if ($contents === false) {
        http_response_code(404);
        echo json_encode(['error' => 'The requested file could not be read.']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'path' => $path,
        'contents' => $contents,
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Message received by the server.',
    'received' => $request,
    'serverTime' => gmdate('c'),
]);