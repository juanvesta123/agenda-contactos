<?php
require __DIR__ . '/../config/cors.php';
require __DIR__ . '/../config/auth.php';
requireMethod('GET');

$user = authenticatedUser();
$contacts = query('SELECT id, nombre, apellido, telefono, email, direccion, notas, foto
    FROM contactos WHERE usuario_id = ? ORDER BY nombre, apellido, id', [$user['id']])->fetchAll();
respond(200, ['success' => true, 'data' => $contacts]);
