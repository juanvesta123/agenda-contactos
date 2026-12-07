<?php
require __DIR__ . '/../config/cors.php';
require __DIR__ . '/../config/auth.php';
requireMethod('GET');
respond(200, ['success' => true, 'data' => publicUser(authenticatedUser())]);
