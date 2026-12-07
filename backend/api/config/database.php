<?php
function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    $local = [];
    $config = getenv('AGENDA_CONFIG_FILE');
    if (!$config && !empty($_SERVER['DOCUMENT_ROOT'])) {
        $config = dirname(rtrim($_SERVER['DOCUMENT_ROOT'], '/\\')) . '/agenda-db.php';
    }
    if ($config && is_file($config)) $local = require $config;
    $host = getenv('DB_HOST') ?: ($local['host'] ?? '127.0.0.1');
    $name = getenv('DB_NAME') ?: ($local['name'] ?? 'agenda');
    $port = getenv('DB_PORT') ?: ($local['port'] ?? '3306');
    $user = getenv('DB_USER') ?: ($local['user'] ?? 'agenda');
    $pass = getenv('DB_PASSWORD');
    if ($pass === false) $pass = $local['password'] ?? '';
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function query(string $sql, array $params): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement;
}
