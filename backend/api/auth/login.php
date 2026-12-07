<?php
require __DIR__ . '/../config/cors.php';
require __DIR__ . '/../config/auth.php';
requireMethod('POST');

$input = jsonInput();
$name = $input['nombre_de_usuario'] ?? null;
$password = $input['password'] ?? null;
if (!is_string($name) || !is_string($password) || strlen($password) > 72 || strpos($password, "\0") !== false) {
    fail(401, 'Usuario o clave incorrectos.');
}
$user = query('SELECT id, nombre_de_usuario, password, foto FROM usuarios WHERE nombre_de_usuario = ?', [trim($name)])->fetch();
if (!$user || !password_verify($password, $user['password'])) fail(401, 'Usuario o clave incorrectos.');

$token = bin2hex(random_bytes(32));
query('UPDATE usuarios SET token = ?, token_expiracion = DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 1 DAY) WHERE id = ?', [$token, $user['id']]);
respond(200, [
    'success' => true,
    'message' => 'Inicio de sesión exitoso',
    'token' => $token,
    'usuario' => publicUser($user),
]);
