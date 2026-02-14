<?php

/**
 * Bootstrap registry: classes that should be instantiated via getInstance().
 */

if (!defined('ABSPATH')) {
    exit;
}

return [
    \MVC\Core\Middleware::class,
    \MVC\Core\Theme::class,
    \MVC\Controllers\AccountController::class,
];
