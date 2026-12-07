<?php
require __DIR__ . '/../config/cors.php';
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/forms.php';
require __DIR__ . '/../config/photos.php';
requireMethod('POST');

$user = authenticatedUser();
$fields = contactFields($_POST);
$photo = savePhoto('contactos', true);
try {
    query('INSERT INTO contactos (nombre, apellido, telefono, email, direccion, notas, foto, usuario_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)', array_merge($fields, [$photo, $user['id']]));
} catch (Throwable $error) {
    removePhoto($photo, 'contactos');
    throw $error;
}
respond(201, ['success' => true, 'message' => 'Contacto creado.']);
