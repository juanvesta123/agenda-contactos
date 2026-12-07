<?php
require __DIR__ . '/../config/cors.php';
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/forms.php';
require __DIR__ . '/../config/photos.php';
requireMethod('POST');

$user = authenticatedUser();
$id = contactId(jsonInput());
db()->beginTransaction();
try {
    $contact = query('SELECT foto FROM contactos WHERE id = ? AND usuario_id = ? FOR UPDATE', [$id, $user['id']])->fetch();
    if (!$contact) {
        db()->rollBack();
        fail(404, 'Contacto no encontrado.');
    }
    query('DELETE FROM contactos WHERE id = ? AND usuario_id = ?', [$id, $user['id']]);
    db()->commit();
} catch (Throwable $error) {
    if (db()->inTransaction()) db()->rollBack();
    throw $error;
}
removePhoto($contact['foto'], 'contactos');
respond(200, ['success' => true, 'message' => 'Contacto eliminado.']);
