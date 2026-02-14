<?php

namespace MVC\Core;

/**
 * Middleware Class - Handle authentication, logging, and other middleware operations
 */
class Middleware
{
    private static array $hooks = [];
    private static ?self $instance = null;

    private function __construct()
    {
        $this->registerHooks();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Register common hooks
     */
    private function registerHooks(): void
    {
        // Log theme initialization
        add_action('after_setup_theme', [$this, 'logThemeInit']);

        // Log AJAX requests
        add_action('wp_ajax_nopriv_mvc', [$this, 'logAjaxRequest']);
        add_action('wp_ajax_mvc', [$this, 'logAjaxRequest']);

        // Check user authentication for admin actions
        add_action('admin_init', [$this, 'checkAdminCapability']);
    }

    /**
     * Register custom middleware
     */
    public static function register(string $name, callable $callback): void
    {
        if (!isset(self::$hooks[$name])) {
            self::$hooks[$name] = [];
        }
        self::$hooks[$name][] = $callback;
    }

    /**
     * Execute middleware
     */
    public static function execute(string $name, ...$args): mixed
    {
        if (!isset(self::$hooks[$name])) {
            return null;
        }

        foreach (self::$hooks[$name] as $callback) {
            $result = call_user_func_array($callback, $args);
            if ($result === false) {
                return false;
            }
        }

        return true;
    }

    /**
     * Add authentication middleware
     */
    public static function requireAuth(callable $callback): mixed
    {
        if (!is_user_logged_in()) {
            Logger::getInstance()->warning('Unauthorized access attempt', [
                'ip' => Security::getClientIp(),
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
            ]);
            return false;
        }

        return call_user_func($callback);
    }

    /**
     * Add admin capability middleware
     */
    public static function requireCapability(string $capability, callable $callback): mixed
    {
        if (!current_user_can($capability)) {
            Logger::getInstance()->warning('Unauthorized capability access', [
                'capability' => $capability,
                'ip' => Security::getClientIp()
            ]);
            return false;
        }

        return call_user_func($callback);
    }

    /**
     * Log theme initialization
     */
    public function logThemeInit(): void
    {
        Logger::getInstance()->info('Theme initialized', [
            'version' => MVC_THEME_VERSION,
            'wp_version' => get_bloginfo('version')
        ]);
    }

    /**
     * Log AJAX requests
     */
    public function logAjaxRequest(): void
    {
        Logger::getInstance()->debug('AJAX request received', [
            'action' => $_REQUEST['action'] ?? 'unknown',
            'method' => $_SERVER['REQUEST_METHOD'] ?? 'unknown'
        ]);
    }

    /**
     * Check admin capability
     */
    public function checkAdminCapability(): void
    {
        if (is_admin() && !current_user_can('manage_options')) {
            Logger::getInstance()->warning('Admin access denied', [
                'user' => wp_get_current_user()->ID ?? 'guest',
                'ip' => Security::getClientIp()
            ]);
        }
    }
}
