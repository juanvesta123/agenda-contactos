<?php
function field(array $body, string $key, int $max, bool $required = false): string
{
    $value = $body[$key] ?? '';
    if (!is_string($value) || !preg_match('//u', $value)) fail(422, 'Campo inválido: ' . $key);
    $value = trim($value);
    if (($required && $value === '') || preg_match('/[\\x00-\\x08\\x0B\\x0C\\x0E-\\x1F]/', $value)
        || preg_match_all('/./us', $value) > $max) {
        fail(422, 'Revisa el campo ' . $key . '.');
    }
    return $value;
}

function personName(array $body): string
{
    return field($body, 'nombre_de_usuario', 50, true);
}

function passwordInput(array $body): string
{
    $password = $body['password'] ?? '';
    if (!is_string($password) || strlen($password) < 6 || strlen($password) > 72
        || strpos($password, "\0") !== false) fail(422, 'Escribe una contraseña de 6 a 72 bytes.');
    return $password;
}

function contactId(array $body): int
{
    $id = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) fail(422, 'El ID del contacto no es válido.');
    return $id;
}

function contactFields(array $body): array
{
    $name = field($body, 'nombre', 100, true);
    $last = field($body, 'apellido', 100);
    $phone = field($body, 'telefono', 20, true);
    $email = field($body, 'email', 120);
    if (!preg_match('/^\\+?[0-9(). -]*[0-9][0-9(). -]*$/D', $phone)) fail(422, 'Teléfono inválido.');
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) fail(422, 'Correo inválido.');
    return [$name, $last, $phone, $email, field($body, 'direccion', 255), field($body, 'notas', 5000)];
}
