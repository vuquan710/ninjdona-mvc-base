<?php

namespace MVC\Core;

/**
 * Security Class - Handle security, nonce, sanitization
 */
class Security
{
    private static ?self $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Verify nonce
     */
    public static function verifyNonce(string $nonce, string $action = '-1'): int|false
    {
        return wp_verify_nonce($nonce, $action);
    }

    /**
     * Create nonce
     */
    public static function createNonce(string $action = '-1'): string
    {
        return wp_create_nonce($action);
    }

    /**
     * Check AJAX referer
     */
    public static function checkAjaxReferer(string $action = '-1', string $query_arg = '_wpnonce', bool $die = true): int|false
    {
        return check_ajax_referer($action, $query_arg, $die);
    }

    /**
     * Sanitize text field
     */
    public static function sanitizeText(string $text): string
    {
        return sanitize_text_field($text);
    }

    /**
     * Sanitize email
     */
    public static function sanitizeEmail(string $email): string
    {
        return sanitize_email($email);
    }

    /**
     * Sanitize URL
     */
    public static function sanitizeUrl(string $url): string
    {
        return esc_url_raw($url);
    }

    /**
     * Escape HTML
     */
    public static function escapeHtml(string $text): string
    {
        return esc_html($text);
    }

    /**
     * Escape attribute
     */
    public static function escapeAttr(string $text): string
    {
        return esc_attr($text);
    }

    /**
     * Escape URL
     */
    public static function escapeUrl(string $url): string
    {
        return esc_url($url);
    }

    /**
     * Sanitize array
     */
    public static function sanitizeArray(array $array): array
    {
        return array_map('sanitize_text_field', $array);
    }

    /**
     * Check user capability
     */
    public static function currentUserCan(string $capability): bool
    {
        return current_user_can($capability);
    }

    /**
     * Rate limit check (simple implementation)
     */
    public static function checkRateLimit(string $action, int $limit = 10, int $period = 60): bool
    {
        $transient_key = 'rate_limit_' . $action . '_' . self::getUserIdentifier();
        $attempts = get_transient($transient_key);

        if ($attempts === false) {
            set_transient($transient_key, 1, $period);
            return true;
        }

        if ($attempts >= $limit) {
            Logger::getInstance()->warning('Rate limit exceeded', [
                'action' => $action,
                'ip' => self::getClientIp()
            ]);
            return false;
        }

        set_transient($transient_key, $attempts + 1, $period);
        return true;
    }

    /**
     * Get user identifier (IP + User Agent)
     */
    private static function getUserIdentifier(): string
    {
        $ip = self::getClientIp();
        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
        return md5($ip . $user_agent);
    }

    /**
     * Get client IP address
     */
    public static function getClientIp(): string
    {
        $ip = '';

        if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            // Cloudflare
            $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_X_REAL_IP'])) {
            $ip = $_SERVER['HTTP_X_REAL_IP'];
        } elseif (isset($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }

        // Validate IP
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '';
    }

    /**
     * Prevent SQL injection in column names
     */
    public static function sanitizeColumnName(string $column): string
    {
        // Only allow alphanumeric and underscore
        return preg_replace('/[^a-zA-Z0-9_]/', '', $column);
    }

    /**
     * Prevent XSS in output
     */
    public static function sanitizeOutput(mixed $data): mixed
    {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeOutput'], $data);
        }

        return wp_kses_post($data);
    }
}
