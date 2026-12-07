<?php
require __DIR__ . '/../config/cors.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/forms.php';
require __DIR__ . '/../config/photos.php';
requireMethod('POST');

$name = personName($_POST);
$hash = password_hash(passwordInput($_POST), PASSWORD_DEFAULT);
$photo = savePhoto('usuarios');
try {
    query('INSERT INTO usuarios (nombre_de_usuario, password, foto) VALUES (?, ?, ?)', [$name, $hash, $photo]);
} catch (Throwable $error) {
    removePhoto($photo, 'usuarios');
    if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062) {
        fail(409, 'Ese nombre de usuario ya está registrado.');
    }
    throw $error;
}
respond(201, ['success' => true, 'message' => 'Cuenta creada. Ya puedes iniciar sesión.']);
