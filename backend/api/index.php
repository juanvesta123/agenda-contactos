<?php
require __DIR__ . '/config/cors.php';
require __DIR__ . '/config/database.php';
requireMethod('GET');

db()->query('SELECT 1')->fetchColumn();
respond(200, ['success' => true, 'message' => 'API de Agenda de Contactos disponible.']);
