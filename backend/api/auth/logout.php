<?php
require __DIR__ . '/../config/cors.php';
require __DIR__ . '/../config/auth.php';
requireMethod('POST');
$user = authenticatedUser();
query('UPDATE usuarios SET token = NULL, token_expiracion = NULL WHERE id = ? AND token = ?', [$user['id'], $user['token']]);
respond(200, ['success' => true, 'message' => 'Sesión cerrada.']);
