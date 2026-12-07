<?php
require __DIR__ . '/../config/cors.php';
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/forms.php';
require __DIR__ . '/../config/photos.php';
requireMethod('POST');

$user = authenticatedUser();
$id = contactId($_POST);
$fields = contactFields($_POST);
$photo = null;
db()->beginTransaction();
try {
    $contact = query('SELECT foto FROM contactos WHERE id = ? AND usuario_id = ? FOR UPDATE', [$id, $user['id']])->fetch();
    if (!$contact) {
        db()->rollBack();
        fail(404, 'Contacto no encontrado.');
    }
    $photo = savePhoto('contactos');
    query('UPDATE contactos SET nombre = ?, apellido = ?, telefono = ?, email = ?, direccion = ?,
        notas = ?, foto = COALESCE(?, foto) WHERE id = ? AND usuario_id = ?',
        array_merge($fields, [$photo, $id, $user['id']]));
    db()->commit();
} catch (Throwable $error) {
    if (db()->inTransaction()) db()->rollBack();
    removePhoto($photo, 'contactos');
    throw $error;
}
if ($photo !== null) removePhoto($contact['foto'], 'contactos');
respond(200, ['success' => true, 'message' => 'Contacto actualizado.']);
