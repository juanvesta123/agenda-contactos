<?php
function savePhoto(string $folder, bool $required = false): ?string
{
    $file = $_FILES['foto'] ?? ['error' => UPLOAD_ERR_NO_FILE];
    if ($file['error'] === UPLOAD_ERR_NO_FILE && !$required) return null;
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        fail(422, 'Selecciona una imagen de hasta 2 MB.');
    }
    $image = @getimagesize($file['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$image || !isset($types[$image[2]])) fail(422, 'Usa una imagen JPG, PNG o WEBP.');
    $base = getenv('API_PUBLIC_URL');
    if (!$base) {
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $base = ($https ? 'https://' : 'http://') . $_SERVER['SERVER_NAME']
            . dirname(dirname($_SERVER['SCRIPT_NAME']));
        if (PHP_SAPI === 'cli-server') {
            $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['SCRIPT_NAME']));
        }
    }
    $name = bin2hex(random_bytes(16)) . '.' . $types[$image[2]];
    $url = rtrim($base, '/') . "/uploads/$folder/$name";
    if (strlen($url) > 255) throw new RuntimeException('URL de imagen demasiado larga.');
    if (!move_uploaded_file($file['tmp_name'], dirname(__DIR__) . "/uploads/$folder/$name")) {
        throw new RuntimeException('No se pudo guardar la imagen.');
    }
    return $url;
}

function removePhoto(?string $url, string $folder): void
{
    if (!$url) return;
    $path = parse_url($url, PHP_URL_PATH);
    if (is_string($path) && preg_match('~/uploads/' . $folder . '/([a-f0-9]{32}\\.(?:jpg|png|webp))$~D', $path, $match)) {
        $file = dirname(__DIR__) . "/uploads/$folder/" . $match[1];
        if (is_file($file)) unlink($file);
    }
}
