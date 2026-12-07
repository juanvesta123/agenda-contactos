<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Authorization, Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

ini_set('display_errors', '0');
set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);
    respond(500, ['success' => false, 'message' => 'Ocurrió un error interno.']);
});

function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function fail(int $status, string $message): void
{
    respond($status, ['success' => false, 'message' => $message]);
}

function requireMethod(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method . ', OPTIONS');
        fail(405, 'Método no permitido.');
    }
}

function jsonInput(): array
{
    $body = json_decode(file_get_contents('php://input'), true);
    if (!is_array($body)) fail(400, 'Envía un objeto JSON válido.');
    return $body;
}
