<?php

/**
 * Theme Functions - Bootstrap file
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('MVC_THEME_VERSION', '1.0.0');
define('MVC_THEME_DIR', get_template_directory());
define('MVC_THEME_URI', get_template_directory_uri());

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'MVC\\';
    $base_dir = MVC_THEME_DIR . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Load global helpers and bootstrap registry.
require_once MVC_THEME_DIR . '/app/Helpers/helpers.php';
$bootstrapClasses = require MVC_THEME_DIR . '/app/Bootstrap/Singletons.php';
require_once MVC_THEME_DIR . '/app/Core/View.php';

// Initialize singleton-based bootstrap classes.
foreach ($bootstrapClasses as $class) {
    if (!class_exists($class)) {
        continue;
    }

    if (method_exists($class, 'getInstance')) {
        $class::getInstance();
    }
}

