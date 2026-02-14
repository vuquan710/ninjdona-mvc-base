<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <?php if ($products->have_posts()) : ?>
        <?php while ($products->have_posts()) : $products->the_post(); ?>
            <?php
            global $product;

            // Kiểm tra nếu $product không tồn tại, lấy lại
            if (!$product || !is_a($product, 'WC_Product')) {
                $product = wc_get_product(get_the_ID());
            }

            if (!$product) continue;

            $productModel = new \MVC\Models\Product(get_the_ID());
            ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                <a href="<?php echo $productModel->getPermalink(); ?>" class="block relative overflow-hidden">
                    <?php echo $productModel->getImage('woocommerce_thumbnail'); ?>

                    <?php if (!$productModel->isInStock()) : ?>
                        <span class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm">
                            Out of Stock
                        </span>
                    <?php endif; ?>
                </a>

                <div class="p-4">
                    <h3 class="text-lg font-semibold mb-2 group-hover:text-blue-600 transition">
                        <a href="<?php echo $productModel->getPermalink(); ?>">
                            <?php echo $productModel->getName(); ?>
                        </a>
                    </h3>

                    <div class="text-sm text-gray-600 mb-2">
                        <?php echo $productModel->getCategories(); ?>
                    </div>

                    <div class="text-xl font-bold text-blue-600 mb-4">
                        <?php echo $productModel->getPriceHtml(); ?>
                    </div>

                    <?php if ($productModel->isInStock()) : ?>
                        <a href="<?php echo esc_url($product->add_to_cart_url()); ?>"
                            class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-lg transition font-semibold ajax_add_to_cart add_to_cart_button"
                            data-product_id="<?php echo $productModel->getId(); ?>"
                            data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
                            data-quantity="1"
                            aria-label="<?php echo esc_attr($product->add_to_cart_description()); ?>"
                            rel="nofollow">
                            Add to Cart
                        </a>
                    <?php else : ?>
                        <button disabled class="block w-full bg-gray-300 text-gray-600 text-center py-2 rounded-lg cursor-not-allowed font-semibold">
                            Out of Stock
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else : ?>
        <div class="col-span-full text-center py-12">
            <p class="text-gray-600 text-lg mb-4">No products found.</p>
            <?php if (current_user_can('manage_woocommerce')) : ?>
                <a href="<?php echo admin_url('post-new.php?post_type=product'); ?>" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Add Your First Product
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>