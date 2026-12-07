<?php
require __DIR__ . '/../config/cors.php';
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/forms.php';
require __DIR__ . '/../config/photos.php';
requireMethod('POST');

$user = authenticatedUser();
$name = personName($_POST);
$password = $_POST['password'] ?? '';
$hash = $password === '' ? null : password_hash(passwordInput($_POST), PASSWORD_DEFAULT);
$photo = null;
db()->beginTransaction();
try {
    $current = query('SELECT foto FROM usuarios WHERE id = ? FOR UPDATE', [$user['id']])->fetch();
    if (!$current) {
        db()->rollBack();
        fail(401, 'La cuenta ya no está disponible.');
    }
    $photo = savePhoto('usuarios');
    query('UPDATE usuarios SET nombre_de_usuario = ?, password = COALESCE(?, password),
        foto = COALESCE(?, foto) WHERE id = ?', [$name, $hash, $photo, $user['id']]);
    db()->commit();
} catch (Throwable $error) {
    if (db()->inTransaction()) db()->rollBack();
    removePhoto($photo, 'usuarios');
    if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062) {
        fail(409, 'Ese nombre de usuario ya está registrado.');
    }
    throw $error;
}
if ($photo !== null) removePhoto($current['foto'], 'usuarios');
respond(200, ['success' => true, 'message' => 'Perfil actualizado.']);
