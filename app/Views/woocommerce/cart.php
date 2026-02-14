<?php
/**
 * Shopping Cart Template
 * Overrides WooCommerce default cart.php
 */
if (!defined('ABSPATH')) exit;

require_once get_template_directory() . '/app/Views/layouts/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Shopping Cart</h1>

    <?php
    if (!WC()->cart->is_empty()) {
    ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow">
                    <table class="w-full">
                        <thead class="border-b">
                            <tr>
                                <th class="text-left py-4 px-6">Product</th>
                                <th class="text-center py-4 px-6">Price</th>
                                <th class="text-center py-4 px-6">Quantity</th>
                                <th class="text-right py-4 px-6">Subtotal</th>
                                <th class="text-center py-4 px-6">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                                $product = $cart_item['data'];
                                $product_id = $cart_item['product_id'];
                                $quantity = $cart_item['quantity'];
                                $subtotal = WC()->cart->get_product_subtotal($product, $quantity);
                                ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-6 px-6">
                                        <div class="flex gap-4">
                                            <a href="<?php echo get_permalink($product_id); ?>" class="flex-shrink-0">
                                                <?php echo $product->get_image('thumbnail'); ?>
                                            </a>
                                            <div>
                                                <a href="<?php echo get_permalink($product_id); ?>" class="font-semibold hover:text-blue-600">
                                                    <?php echo $product->get_name(); ?>
                                                </a>
                                                <p class="text-sm text-gray-600 mt-1">SKU: <?php echo $product->get_sku() ?: 'N/A'; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center py-6 px-6">
                                        <?php echo wc_price($product->get_price()); ?>
                                    </td>
                                    <td class="text-center py-6 px-6">
                                        <input type="number" class="cart-quantity w-16 text-center border rounded py-1" 
                                               value="<?php echo $quantity; ?>" 
                                               min="0" 
                                               data-cart-item-key="<?php echo $cart_item_key; ?>" />
                                    </td>
                                    <td class="text-right py-6 px-6 font-semibold">
                                        <?php echo $subtotal; ?>
                                    </td>
                                    <td class="text-center py-6 px-6">
                                        <a href="<?php echo esc_url(wc_get_cart_remove_url($cart_item_key)); ?>" 
                                           class="text-red-600 hover:text-red-800 font-semibold">Remove</a>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- Continue Shopping Button -->
                <div class="mt-6 flex justify-between">
                    <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="text-blue-600 hover:text-blue-800 font-semibold">
                        ← Continue Shopping
                    </a>
                    <form action="" method="post">
                        <button type="submit" name="post_data" value="<?php echo wp_create_nonce('woocommerce-cart'); ?>" 
                                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-semibold">
                            Update Cart
                        </button>
                    </form>
                </div>
            </div>

            <!-- Cart Summary / Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-lg p-6 sticky top-8">
                    <h2 class="text-2xl font-bold mb-6">Order Summary</h2>

                    <div class="space-y-4 mb-6 border-b pb-6">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal:</span>
                            <span><?php echo wc_price(WC()->cart->get_subtotal()); ?></span>
                        </div>

                        <?php
                        $fees = WC()->cart->get_fees();
                        if (!empty($fees)) {
                            foreach ($fees as $fee) {
                                ?>
                                <div class="flex justify-between text-gray-700">
                                    <span><?php echo $fee->name; ?>:</span>
                                    <span><?php echo wc_price($fee->amount); ?></span>
                                </div>
                                <?php
                            }
                        }
                        ?>

                        <div class="flex justify-between text-gray-700">
                            <span>Shipping:</span>
                            <span><?php echo wc_price(WC()->cart->get_shipping_total()); ?></span>
                        </div>

                        <div class="flex justify-between text-gray-700">
                            <span>Tax:</span>
                            <span><?php echo wc_price(WC()->cart->get_total_tax()); ?></span>
                        </div>
                    </div>

                    <div class="flex justify-between text-xl font-bold mb-6">
                        <span>Total:</span>
                        <span class="text-blue-600"><?php echo wc_price(WC()->cart->get_total('')); ?></span>
                    </div>

                    <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" 
                       class="block w-full bg-green-600 text-white text-center py-3 rounded-lg font-bold hover:bg-green-700 transition mb-4">
                        Proceed to Checkout
                    </a>

                    <div class="text-center text-sm text-gray-600">
                        <?php echo apply_filters('woocommerce_cart_totals_after_order_total', ''); ?>
                    </div>
                </div>
            </div>
        </div>

    <?php
    } else {
        ?>
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 max-w-2xl mx-auto">
            <p class="text-lg text-gray-800">Your cart is empty!</p>
            <p class="text-gray-600 mt-2">Start shopping now:</p>
            <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" 
               class="inline-block mt-4 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                Browse Products
            </a>
        </div>
        <?php
    }
    ?>

    <!-- Applied Coupon -->
    <?php
    if ($applied_coupons = WC()->cart->get_applied_coupons()) {
        ?>
        <div class="mt-12 bg-green-50 border border-green-200 rounded-lg p-6 max-w-2xl">
            <h3 class="flex items-center gap-2 font-semibold text-green-800 mb-4">
                <span>✓</span> Coupons Applied
            </h3>
            <div class="flex flex-wrap gap-3">
                <?php
                foreach ($applied_coupons as $coupon) {
                    $coupon_obj = new WC_Coupon($coupon);
                    ?>
                    <span class="bg-green-600 text-white px-4 py-2 rounded-full text-sm font-semibold">
                        <?php echo $coupon; ?>
                        <a href="<?php echo esc_url(wc_get_cart_remove_coupon_url($coupon)); ?>" class="ml-2">✕</a>
                    </span>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    } else {
        ?>
        <div class="mt-12 bg-blue-50 border border-blue-200 rounded-lg p-6 max-w-2xl">
            <h3 class="font-semibold text-blue-800 mb-4">Have a coupon?</h3>
            <p class="text-sm text-gray-600 mb-4">Enter your coupon code to get a discount on your order.</p>
            <form action="" method="post">
                <div class="flex gap-2">
                    <input type="text" name="coupon_code" placeholder="Coupon Code" class="flex-1 border rounded px-4 py-2" />
                    <button type="submit" name="apply_coupon" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-semibold">
                        Apply Coupon
                    </button>
                </div>
            </form>
        </div>
        <?php
    }
    ?>
</div>

<?php require_once get_template_directory() . '/app/Views/layouts/footer.php'; ?>
