<?php
require __DIR__ . '/../config/cors.php';
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/forms.php';
requireMethod('GET');

$user = authenticatedUser();
$contact = query('SELECT id, nombre, apellido, telefono, email, direccion, notas, foto
    FROM contactos WHERE id = ? AND usuario_id = ?', [contactId($_GET), $user['id']])->fetch();
if (!$contact) fail(404, 'Contacto no encontrado.');
respond(200, ['success' => true, 'data' => $contact]);
