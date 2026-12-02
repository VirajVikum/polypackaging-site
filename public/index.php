<?php

declare(strict_types=1);

// Allow PHP's built-in server to serve existing static files directly.
if (PHP_SAPI === 'cli-server') {
    $requestedFile = __DIR__ . parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($requestedFile !== __DIR__ . '/' && is_file($requestedFile)) {
        return false;
    }
}

require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/routes.php';
