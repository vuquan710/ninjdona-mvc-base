<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="bg-white shadow-md">
    <nav class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <div class="text-2xl font-bold">
                <a href="<?php echo home_url(); ?>" class="text-gray-800 hover:text-blue-600">
                    <?php bloginfo('name'); ?>
                </a>
            </div>
            
            <div class="hidden md:flex space-x-6">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'flex space-x-6',
                    'fallback_cb' => false
                ]);
                ?>
            </div>
            
            <?php if (class_exists('WooCommerce')) : ?>
            <div class="flex items-center space-x-4">
                <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="text-gray-700 hover:text-blue-600 font-medium">
                    <?php echo is_user_logged_in() ? 'My Account' : 'Login / Register'; ?>
                </a>
                <a href="<?php echo wc_get_cart_url(); ?>" class="relative cart-icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="cart-count absolute -top-2 -right-2 bg-blue-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                        <?php echo WC()->cart->get_cart_contents_count(); ?>
                    </span>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </nav>
</header>

<main class="min-h-screen">
