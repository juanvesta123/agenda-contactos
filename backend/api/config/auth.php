<?php
require_once __DIR__ . '/database.php';

function authenticatedUser(): array
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/^Bearer ([a-f0-9]{64})$/iD', $header, $matches)) {
        fail(401, 'Se requiere un token válido.');
    }
    $user = query(
        'SELECT id, nombre_de_usuario, foto, token FROM usuarios
         WHERE token = ? AND token_expiracion > CURRENT_TIMESTAMP',
        [$matches[1]]
    )->fetch();
    if (!$user || !hash_equals($user['token'], $matches[1])) fail(401, 'Token inválido o vencido.');
    return $user;
}

function publicUser(array $user): array
{
    return [
        'id' => (int) $user['id'],
        'nombre_de_usuario' => $user['nombre_de_usuario'],
        'foto' => $user['foto'] ?? '',
    ];
}
