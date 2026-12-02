<?php

declare(strict_types=1);

date_default_timezone_set('UTC');

$config = require __DIR__ . '/config.php';

session_name('polypack_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require __DIR__ . '/db.php';
$GLOBALS['content_defaults'] = require __DIR__ . '/content-defaults.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/mailer.php';
require __DIR__ . '/two-factor.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/upload.php';
require __DIR__ . '/controllers/site.php';
require __DIR__ . '/controllers/api.php';
require __DIR__ . '/controllers/auth_controller.php';
require __DIR__ . '/controllers/settings_controller.php';
require __DIR__ . '/controllers/admin_controller.php';

csrf_token();
