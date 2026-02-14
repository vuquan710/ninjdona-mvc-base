<?php
/**
 * Order Received (Thank You) Template
 * Overrides WooCommerce default order-received.php
 */
if (!defined('ABSPATH')) exit;

require_once get_template_directory() . '/app/Views/layouts/header.php';

$order = wc_get_order($wp->query_vars['order-received']);
?>

<div class="container mx-auto px-4 py-8">
    <!-- Success Message -->
    <div class="bg-green-50 border-l-4 border-green-500 p-8 mb-12 rounded-lg shadow">
        <div class="flex items-start gap-4">
            <div class="text-4xl text-green-600">✓</div>
            <div>
                <h1 class="text-4xl font-bold text-green-800 mb-2">Order Confirmed!</h1>
                <p class="text-lg text-green-700">Thank you for your purchase. Your order has been received and is being processed.</p>
            </div>
        </div>
    </div>

    <?php
    if ($order) {
        $order_id = $order->get_id();
        ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            <!-- Order Details -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Order Info Card -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-2xl font-bold mb-6 border-b pb-4">Order Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600">Order Number</p>
                            <p class="text-xl font-bold text-blue-600">#<?php echo esc_html($order_id); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Order Date</p>
                            <p class="text-xl font-bold"><?php echo esc_html($order->get_date_created()->format('M d, Y')); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Payment Method</p>
                            <p class="text-xl font-bold"><?php echo esc_html($order->get_payment_method_title()); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Order Status</p>
                            <p class="inline-block px-4 py-2 rounded-full text-white font-bold
                                <?php 
                                    $status = $order->get_status();
                                    if ($status === 'completed') {
                                        echo 'bg-green-600';
                                    } elseif ($status === 'pending' || $status === 'on-hold') {
                                        echo 'bg-yellow-600';
                                    } elseif ($status === 'failed' || $status === 'cancelled') {
                                        echo 'bg-red-600';
                                    } else {
                                        echo 'bg-blue-600';
                                    }
                                ?>">
                                <?php echo esc_html(wc_get_order_status_name($status)); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-2xl font-bold mb-6 border-b pb-4">Order Items</h2>

                    <div class="space-y-4">
                        <?php
                        foreach ($order->get_items() as $item) {
                            $product = $item->get_product();
                            $quantity = $item->get_quantity();
                            $total = $item->get_total();
                            ?>
                            <div class="flex gap-4 pb-4 border-b last:border-b-0">
                                <div class="flex-shrink-0">
                                    <?php echo $product->get_image('thumbnail'); ?>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800">
                                        <a href="<?php echo get_permalink($product->get_id()); ?>" class="hover:text-blue-600">
                                            <?php echo esc_html($product->get_name()); ?>
                                        </a>
                                    </h3>
                                    <p class="text-sm text-gray-600 mt-1">
                                        Quantity: <strong><?php echo $quantity; ?></strong> × 
                                        <?php echo wc_price($item->get_subtotal() / $quantity); ?>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-gray-800">
                                        <?php echo wc_price($total); ?>
                                    </p>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>

                <!-- Billing & Shipping Address -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Billing Address -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-bold mb-4 border-b pb-3">Billing Address</h3>
                        <address class="text-gray-700 not-italic space-y-1">
                            <p><?php echo esc_html($order->get_billing_first_name() . ' ' . $order->get_billing_last_name()); ?></p>
                            <p><?php echo esc_html($order->get_billing_address_1()); ?></p>
                            <?php if ($order->get_billing_address_2()) : ?>
                                <p><?php echo esc_html($order->get_billing_address_2()); ?></p>
                            <?php endif; ?>
                            <p><?php echo esc_html($order->get_billing_city() . ', ' . $order->get_billing_postcode()); ?></p>
                            <p><?php echo esc_html($order->get_billing_country()); ?></p>
                            <p class="mt-2 text-sm">📧 <?php echo esc_html($order->get_billing_email()); ?></p>
                            <p class="text-sm">📞 <?php echo esc_html($order->get_billing_phone()); ?></p>
                        </address>
                    </div>

                    <!-- Shipping Address -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-bold mb-4 border-b pb-3">Shipping Address</h3>
                        <address class="text-gray-700 not-italic space-y-1">
                            <p><?php echo esc_html($order->get_shipping_first_name() . ' ' . $order->get_shipping_last_name()); ?></p>
                            <p><?php echo esc_html($order->get_shipping_address_1()); ?></p>
                            <?php if ($order->get_shipping_address_2()) : ?>
                                <p><?php echo esc_html($order->get_shipping_address_2()); ?></p>
                            <?php endif; ?>
                            <p><?php echo esc_html($order->get_shipping_city() . ', ' . $order->get_shipping_postcode()); ?></p>
                            <p><?php echo esc_html($order->get_shipping_country()); ?></p>
                        </address>
                    </div>
                </div>

            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-lg p-6 sticky top-8">
                    <h2 class="text-2xl font-bold mb-6">Order Summary</h2>

                    <div class="space-y-3 mb-6 border-b pb-6">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal:</span>
                            <span><?php echo wc_price($order->get_subtotal()); ?></span>
                        </div>

                        <?php
                        $shipping_methods = $order->get_shipping_methods();
                        if (!empty($shipping_methods)) {
                            foreach ($shipping_methods as $shipping) {
                                ?>
                                <div class="flex justify-between text-gray-700">
                                    <span><?php echo esc_html($shipping->get_name()); ?>:</span>
                                    <span><?php echo wc_price($shipping->get_total()); ?></span>
                                </div>
                                <?php
                            }
                        } else {
                            ?>
                            <div class="flex justify-between text-gray-700">
                                <span>Shipping:</span>
                                <span><?php echo wc_price($order->get_shipping_total()); ?></span>
                            </div>
                            <?php
                        }
                        ?>

                        <div class="flex justify-between text-gray-700">
                            <span>Tax:</span>
                            <span><?php echo wc_price($order->get_total_tax()); ?></span>
                        </div>
                    </div>

                    <div class="flex justify-between text-xl font-bold mb-6">
                        <span>Total:</span>
                        <span class="text-green-600"><?php echo wc_price($order->get_total()); ?></span>
                    </div>

                    <!-- Next Steps -->
                    <div class="bg-white p-4 rounded border border-gray-200 mb-6">
                        <h3 class="font-bold text-gray-800 mb-3">Next Steps:</h3>
                        <ul class="text-sm text-gray-700 space-y-2">
                            <li class="flex items-start gap-2">
                                <span class="text-blue-600 font-bold text-lg">1</span>
                                <span>Check your email for order confirmation</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-blue-600 font-bold text-lg">2</span>
                                <span>We'll send you shipping updates as soon as your order ships</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-blue-600 font-bold text-lg">3</span>
                                <span>Track your package using the tracking number provided</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Action Buttons -->
                    <a href="<?php echo esc_url(wc_get_account_url()); ?>" class="block w-full bg-blue-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-blue-700 transition mb-3">
                        View My Orders
                    </a>
                    <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" class="block w-full bg-gray-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-gray-700 transition">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>

        <!-- Need Help Section -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-8">
            <h2 class="text-2xl font-bold text-blue-900 mb-4">Need Help?</h2>
            <p class="text-gray-700 mb-4">If you have any questions about your order, please don't hesitate to contact us.</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex gap-4">
                    <span class="text-2xl">📧</span>
                    <div>
                        <p class="font-semibold">Email</p>
                        <a href="mailto:<?php bloginfo('admin_email'); ?>" class="text-blue-600 hover:text-blue-800">
                            <?php bloginfo('admin_email'); ?>
                        </a>
                    </div>
                </div>
                <div class="flex gap-4">
                    <span class="text-2xl">📞</span>
                    <div>
                        <p class="font-semibold">Phone</p>
                        <p class="text-gray-700">+1 (555) 123-4567</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <span class="text-2xl">💬</span>
                    <div>
                        <p class="font-semibold">Live Chat</p>
                        <p class="text-gray-700">Available 9AM - 5PM EST</p>
                    </div>
                </div>
            </div>
        </div>

        <?php
    } else {
        ?>
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 max-w-2xl mx-auto">
            <p class="text-lg text-red-800 font-semibold">Order not found!</p>
            <p class="text-gray-600 mt-2">We couldn't find your order. Please check your order number or email.</p>
            <a href="<?php echo esc_url(wc_get_account_url()); ?>" class="inline-block mt-4 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                View Your Orders
            </a>
        </div>
        <?php
    }
    ?>
</div>

<?php require_once get_template_directory() . '/app/Views/layouts/footer.php'; ?>
