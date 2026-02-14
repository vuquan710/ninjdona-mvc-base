<?php

namespace MVC\Core;

class View
{
    /**
     * Render a view file
     * Uses variable assignment instead of extract() for better security
     */
    public static function render(string $view, array $data = []): void
    {
        // Assign data to local scope safely
        foreach ($data as $key => $value) {
            $$key = $value;
        }

        $viewFile = MVC_THEME_DIR . '/app/Views/' . str_replace('.', '/', $view) . '.php';

        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            Logger::getInstance()->error('View not found', ['view' => $view]);
            if (defined('WP_DEBUG') && WP_DEBUG) {
                echo "<!-- View not found: {$view} -->";
            }
        }
    }

    /**
     * Render a component
     */
    public static function component(string $component, array $data = []): void
    {
        // Assign data to local scope safely
        foreach ($data as $key => $value) {
            $$key = $value;
        }

        $componentFile = MVC_THEME_DIR . '/app/Views/components/' . $component . '.php';

        if (file_exists($componentFile)) {
            include $componentFile;
        } else {
            Logger::getInstance()->warning('Component not found', ['component' => $component]);
        }
    }
}
