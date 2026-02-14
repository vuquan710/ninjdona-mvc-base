<?php
/**
 * Main template file
 */

require_once get_template_directory() . '/app/Views/layouts/header.php';

View('pages/home', [
    'posts' => MVC\Controllers\HomeController::index()
]);

require_once get_template_directory() . '/app/Views/layouts/footer.php';
