<?php
/**
 * Checkout Template
 * Overrides WooCommerce default checkout.php
 */
if (!defined('ABSPATH')) exit;

require_once get_template_directory() . '/app/Views/layouts/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Checkout</h1>

    <?php
    if (WC()->cart->is_empty()) {
        ?>
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 max-w-2xl">
            <p class="text-lg text-red-800 font-semibold">Your cart is empty!</p>
            <p class="text-gray-600 mt-2">You need to add some products before checking out.</p>
            <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="inline-block mt-4 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                Continue Shopping
            </a>
        </div>
        <?php
    } else {
        ?>
        <form name="checkout" method="post" class="checkout grid grid-cols-1 lg:grid-cols-3 gap-8" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">

            <!-- Checkout Form Column -->
            <div class="lg:col-span-2">

                <!-- Login -->
                <?php
                if (is_user_logged_in()) {
                    $user = wp_get_current_user();
                    ?>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                        <p class="text-sm text-blue-700">
                            Logged in as <strong><?php echo esc_html($user->display_name); ?></strong>
                            <a href="<?php echo wp_logout_url(wc_get_checkout_url()); ?>" class="ml-4 text-blue-600 hover:text-blue-800">[Logout]</a>
                        </p>
                    </div>
                    <?php
                } else {
                    ?>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-8">
                        <p class="text-sm text-gray-700 mb-3">Returning customer? <a href="<?php echo wp_login_url(wc_get_checkout_url()); ?>" class="text-blue-600 hover:text-blue-800 font-semibold">Login here</a></p>
                    </div>
                    <?php
                }
                ?>

                <!-- Billing Details -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <h2 class="text-2xl font-bold mb-6" id="billing_title">Billing Details</h2>

                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="billing_first_name" class="block text-sm font-semibold text-gray-700 mb-2">First Name *</label>
                                <input type="text" class="w-full border rounded px-4 py-2" name="billing_first_name" id="billing_first_name" 
                                       value="<?php echo esc_attr(WC()->checkout->get_value('billing_first_name')); ?>" required />
                            </div>
                            <div>
                                <label for="billing_last_name" class="block text-sm font-semibold text-gray-700 mb-2">Last Name *</label>
                                <input type="text" class="w-full border rounded px-4 py-2" name="billing_last_name" id="billing_last_name" 
                                       value="<?php echo esc_attr(WC()->checkout->get_value('billing_last_name')); ?>" required />
                            </div>
                        </div>

                        <div>
                            <label for="billing_email" class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                            <input type="email" class="w-full border rounded px-4 py-2" name="billing_email" id="billing_email" 
                                   value="<?php echo esc_attr(WC()->checkout->get_value('billing_email')); ?>" required />
                        </div>

                        <div>
                            <label for="billing_phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone *</label>
                            <input type="tel" class="w-full border rounded px-4 py-2" name="billing_phone" id="billing_phone" 
                                   value="<?php echo esc_attr(WC()->checkout->get_value('billing_phone')); ?>" required />
                        </div>

                        <div>
                            <label for="billing_country" class="block text-sm font-semibold text-gray-700 mb-2">Country *</label>
                            <select name="billing_country" id="billing_country" class="w-full border rounded px-4 py-2" required>
                                <option value="">Select Country</option>
                                <?php
                                $countries = WC()->countries->get_countries();
                                foreach ($countries as $code => $name) {
                                    $selected = WC()->checkout->get_value('billing_country') === $code ? 'selected' : '';
                                    echo "<option value='" . esc_attr($code) . "' $selected>" . esc_html($name) . "</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div>
                            <label for="billing_address_1" class="block text-sm font-semibold text-gray-700 mb-2">Address *</label>
                            <input type="text" class="w-full border rounded px-4 py-2" name="billing_address_1" id="billing_address_1" 
                                   value="<?php echo esc_attr(WC()->checkout->get_value('billing_address_1')); ?>" required />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="billing_city" class="block text-sm font-semibold text-gray-700 mb-2">City *</label>
                                <input type="text" class="w-full border rounded px-4 py-2" name="billing_city" id="billing_city" 
                                       value="<?php echo esc_attr(WC()->checkout->get_value('billing_city')); ?>" required />
                            </div>
                            <div>
                                <label for="billing_postcode" class="block text-sm font-semibold text-gray-700 mb-2">Postal Code *</label>
                                <input type="text" class="w-full border rounded px-4 py-2" name="billing_postcode" id="billing_postcode" 
                                       value="<?php echo esc_attr(WC()->checkout->get_value('billing_postcode')); ?>" required />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <label class="flex items-center gap-2 mb-6 cursor-pointer">
                        <input type="checkbox" name="ship_to_different_address" id="ship_to_different_address" class="w-4 h-4" />
                        <span class="font-semibold text-gray-700">Ship to a different address?</span>
                    </label>

                    <div id="shipping_address_fields" class="space-y-4 hidden">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="shipping_first_name" class="block text-sm font-semibold text-gray-700 mb-2">First Name *</label>
                                <input type="text" class="w-full border rounded px-4 py-2" name="shipping_first_name" id="shipping_first_name" />
                            </div>
                            <div>
                                <label for="shipping_last_name" class="block text-sm font-semibold text-gray-700 mb-2">Last Name *</label>
                                <input type="text" class="w-full border rounded px-4 py-2" name="shipping_last_name" id="shipping_last_name" />
                            </div>
                        </div>

                        <div>
                            <label for="shipping_address_1" class="block text-sm font-semibold text-gray-700 mb-2">Address *</label>
                            <input type="text" class="w-full border rounded px-4 py-2" name="shipping_address_1" id="shipping_address_1" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="shipping_city" class="block text-sm font-semibold text-gray-700 mb-2">City *</label>
                                <input type="text" class="w-full border rounded px-4 py-2" name="shipping_city" id="shipping_city" />
                            </div>
                            <div>
                                <label for="shipping_postcode" class="block text-sm font-semibold text-gray-700 mb-2">Postal Code *</label>
                                <input type="text" class="w-full border rounded px-4 py-2" name="shipping_postcode" id="shipping_postcode" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-2xl font-bold mb-6">Additional Information</h2>
                    <div>
                        <label for="order_comments" class="block text-sm font-semibold text-gray-700 mb-2">Order Notes (Optional)</label>
                        <textarea name="order_comments" id="order_comments" class="w-full border rounded px-4 py-2" rows="4" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                    </div>
                </div>

            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-lg p-6 sticky top-8">
                    <h2 class="text-2xl font-bold mb-6">Order Review</h2>

                    <!-- Cart Items -->
                    <div class="space-y-4 mb-6 border-b pb-6">
                        <?php
                        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                            $product = $cart_item['data'];
                            $quantity = $cart_item['quantity'];
                            ?>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-700">
                                    <?php echo esc_html($product->get_name()); ?> <strong>x <?php echo $quantity; ?></strong>
                                </span>
                                <span class="font-semibold">
                                    <?php echo WC()->cart->get_product_subtotal($product, $quantity); ?>
                                </span>
                            </div>
                            <?php
                        }
                        ?>
                    </div>

                    <!-- Totals -->
                    <div class="space-y-3 mb-6 border-b pb-6">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal:</span>
                            <span><?php echo wc_price(WC()->cart->get_subtotal()); ?></span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Shipping:</span>
                            <span id="shipping_total"><?php echo wc_price(WC()->cart->get_shipping_total()); ?></span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Tax:</span>
                            <span id="tax_total"><?php echo wc_price(WC()->cart->get_total_tax()); ?></span>
                        </div>
                    </div>

                    <div class="flex justify-between text-xl font-bold mb-6">
                        <span>Total:</span>
                        <span class="text-blue-600" id="order_total"><?php echo wc_price(WC()->cart->get_total('')); ?></span>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-6 p-4 bg-white rounded border">
                        <h3 class="font-semibold text-gray-800 mb-3">Payment Method</h3>
                        <div class="space-y-2">
                            <?php
                            $available_gateways = WC()->payment_gateways->get_available_payment_gateways();
                            foreach ($available_gateways as $gateway) {
                                ?>
                                <label class="flex items-center gap-3 cursor-pointer p-2 hover:bg-gray-50 rounded">
                                    <input type="radio" name="payment_method" value="<?php echo esc_attr($gateway->id); ?>" class="w-4 h-4">
                                    <span class="text-gray-700"><?php echo esc_html($gateway->get_title()); ?></span>
                                </label>
                                <?php
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Place Order Button -->
                    <?php
                    $order_button_text = apply_filters('woocommerce_order_button_text', __('Place Order', 'woocommerce'));
                    ?>
                    <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition" 
                            name="woocommerce_checkout_place_order" id="place_order">
                        <?php echo esc_html($order_button_text); ?>
                    </button>

                    <p class="text-xs text-gray-600 text-center mt-4">
                        Your personal data will be used to process your order and support your experience throughout this website.
                    </p>
                </div>
            </div>

            <?php wp_nonce_field('woocommerce-process_checkout'); ?>

        </form>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkbox = document.getElementById('ship_to_different_address');
            const shippingFields = document.getElementById('shipping_address_fields');

            if (checkbox) {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        shippingFields.classList.remove('hidden');
                    } else {
                        shippingFields.classList.add('hidden');
                    }
                });
            }
        });
        </script>

        <?php
    }
    ?>
</div>

<?php require_once get_template_directory() . '/app/Views/layouts/footer.php'; ?>
