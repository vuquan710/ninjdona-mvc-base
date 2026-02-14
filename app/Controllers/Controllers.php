<?php

/**
 * Controller registry and bootstrap list.
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once MVC_THEME_DIR . '/app/Helpers/helpers.php';

return [
    \MVC\Core\Middleware::class,
    \MVC\Core\Theme::class,
    \MVC\Controllers\AccountController::class,
    \MVC\Controllers\HomeController::class,
    \MVC\Controllers\ProductController::class,
];
