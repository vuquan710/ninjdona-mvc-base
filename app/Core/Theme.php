<?php

namespace MVC\Core;

class Theme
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
        $this->init();
    }

    private function init(): void
    {
        add_action('after_setup_theme', [$this, 'setup']);
        add_action('wp_enqueue_scripts', [$this, 'enqueueAssets']);
        add_action('widgets_init', [$this, 'registerSidebars']);
        add_action('login_init', [$this, 'blockDefaultWpLogin']);
        add_filter('login_url', [$this, 'filterLoginUrl'], 10, 3);
        add_filter('lostpassword_url', [$this, 'filterLostPasswordUrl'], 10, 2);
    }

    public function setup(): void
    {
        // Theme support
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
        add_theme_support('customize-selective-refresh-widgets');

        // WooCommerce support
        add_theme_support('woocommerce');
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');

        // Register menus
        register_nav_menus([
            'primary' => __('Primary Menu', 'mvc-woo-theme'),
            'footer' => __('Footer Menu', 'mvc-woo-theme')
        ]);

        // Add cart fragments for AJAX update
        add_filter('woocommerce_add_to_cart_fragments', [$this, 'cartCountFragment']);
    }

    public function cartCountFragment(array $fragments): array
    {
        ob_start();
?>
        <span class="cart-count absolute -top-2 -right-2 bg-blue-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
            <?php echo WC()->cart->get_cart_contents_count(); ?>
        </span>
<?php
        $fragments['.cart-count'] = ob_get_clean();
        return $fragments;
    }

    public function enqueueAssets(): void
    {
        // Google Fonts
        wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap', [], null);

        // Theme styles (Tailwind CSS compiled)
        wp_enqueue_style('mvc-theme-style', MVC_THEME_URI . '/assets/css/dist/style.css', [], MVC_THEME_VERSION);

        // Theme scripts (ES6 modules) - Register without enqueue
        wp_register_script('mvc-theme-script', MVC_THEME_URI . '/assets/js/app.js', ['jquery', 'wc-add-to-cart'], MVC_THEME_VERSION, true);

        // Localize script before enqueue
        wp_localize_script('mvc-theme-script', 'mvcTheme', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('mvc-theme-nonce'),
            'wc_ajax_url' => class_exists('WC_AJAX') ? \WC_AJAX::get_endpoint('%%endpoint%%') : ''
        ]);

        // Enqueue script
        wp_enqueue_script('mvc-theme-script');

        // Add module type via filter
        add_filter('script_loader_tag', [$this, 'addModuleType'], 10, 3);
    }

    public function addModuleType(string $tag, string $handle, string $src): string
    {
        if ('mvc-theme-script' === $handle) {
            $tag = '<script type="module" src="' . esc_url($src) . '" id="' . esc_attr($handle) . '-js"></script>';
        }
        return $tag;
    }

    public function registerSidebars(): void
    {
        register_sidebar([
            'name' => __('Shop Sidebar', 'mvc-woo-theme'),
            'id' => 'shop-sidebar',
            'description' => __('Sidebar for shop pages', 'mvc-woo-theme'),
            'before_widget' => '<div id="%1$s" class="widget mb-6 %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h3 class="text-xl font-bold mb-4">',
            'after_title' => '</h3>'
        ]);
    }

    public function blockDefaultWpLogin(): void
    {
        $currentAction = isset($_REQUEST['action']) ? sanitize_key((string) wp_unslash($_REQUEST['action'])) : 'login';

        // Keep core logout flow intact, block all other direct wp-login access.
        if ($currentAction === 'logout') {
            return;
        }

        wp_safe_redirect($this->getAccountLoginUrl());
        exit;
    }

    public function filterLoginUrl(string $loginUrl, string $redirect, bool $forceReauth): string
    {
        return $this->getAccountLoginUrl();
    }

    public function filterLostPasswordUrl(string $lostPasswordUrl, string $redirect): string
    {
        if (function_exists('wc_lostpassword_url')) {
            return wc_lostpassword_url();
        }

        return $this->getAccountLoginUrl();
    }

    private function getAccountLoginUrl(): string
    {
        if (function_exists('wc_get_page_permalink')) {
            $myAccountUrl = wc_get_page_permalink('myaccount');
            if (!empty($myAccountUrl)) {
                return $myAccountUrl;
            }
        }

        return home_url('/');
    }
}
