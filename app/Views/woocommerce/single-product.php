<?php
/**
 * Single Product Template
 * Overrides WooCommerce default single-product.php
 */
if (!defined('ABSPATH')) exit;

require_once get_template_directory() . '/app/Views/layouts/header.php';
?>

<main class="woocommerce-single-product">
    <?php
    if (post_password_required()) {
        echo get_the_password_form();
    } else {
        require_once get_template_directory() . '/app/Views/woocommerce/product-detail.php';
    }
    ?>
</main>

<?php require_once get_template_directory() . '/app/Views/layouts/footer.php'; ?>
