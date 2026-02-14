<?php

namespace MVC\Controllers;

class AccountController
{
    private static ?self $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct()
    {
        add_action('init', [$this, 'registerHooks']);
    }

    public function registerHooks(): void
    {
        if (!class_exists('WooCommerce')) {
            return;
        }

        add_filter('pre_option_woocommerce_enable_myaccount_registration', [$this, 'forceMyAccountRegistrationOption']);
        add_filter('woocommerce_enable_myaccount_registration', [$this, 'enableMyAccountRegistration']);
        add_filter('woocommerce_registration_redirect', [$this, 'registrationRedirect']);
        add_filter('woocommerce_login_redirect', [$this, 'woocommerceLoginRedirect'], 10, 2);
        add_filter('login_redirect', [$this, 'wordpressLoginRedirect'], 10, 3);
        add_filter('woocommerce_locate_template', [$this, 'locateAccountTemplate'], 10, 3);
    }

    public function locateAccountTemplate(string $template, string $templateName, string $templatePath): string
    {
        if ($templateName !== 'myaccount/form-login.php') {
            return $template;
        }

        $customTemplate = MVC_THEME_DIR . '/app/Views/auth/form-login.php';

        return file_exists($customTemplate) ? $customTemplate : $template;
    }

    public function forceMyAccountRegistrationOption(mixed $preOption): string
    {
        return 'yes';
    }

    public function enableMyAccountRegistration(): string
    {
        return 'yes';
    }

    public function registrationRedirect(string $redirect): string
    {
        $user = wp_get_current_user();

        return $this->getPostAuthRedirect($user, $redirect);
    }

    public function woocommerceLoginRedirect(string $redirect, $user): string
    {
        if ($user instanceof \WP_User) {
            return $this->getPostAuthRedirect($user, $redirect);
        }

        return $redirect;
    }

    public function wordpressLoginRedirect(string $redirectTo, string $requestedRedirectTo, $user): string
    {
        if (!$user instanceof \WP_User) {
            return $redirectTo;
        }

        $fallback = !empty($requestedRedirectTo) ? $requestedRedirectTo : $redirectTo;

        return $this->getPostAuthRedirect($user, $fallback);
    }

    private function getPostAuthRedirect(\WP_User $user, string $fallback): string
    {
        if (user_can($user, 'manage_options')) {
            return admin_url();
        }

        if (function_exists('wc_get_account_endpoint_url')) {
            return wc_get_account_endpoint_url('orders');
        }

        return !empty($fallback) ? $fallback : home_url('/');
    }
}
