<?php

require_once __DIR__ . '/vendor/autoload.php';

use app\core\Database;

try {

    $db = Database::connect();

    echo '<h1>CONEXIÓN CORRECTA</h1>';

} catch (Throwable $e) {

    echo '<h1>ERROR</h1>';

    echo '<pre>';
    echo htmlspecialchars(
        $e->getMessage(),
        ENT_QUOTES,
        'UTF-8'
    );
    echo '</pre>';
}