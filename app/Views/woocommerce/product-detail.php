<?php
/**
 * Product Detail View
 * Used by single-product.php template
 */
if (!defined('ABSPATH')) exit;

$product = $product ?? wc_get_product();
if (!$product) return;

$product_id = $product->get_id();
$attachment_ids = $product->get_gallery_image_ids();
?>

<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <!-- Product Images -->
        <div class="product-images">
            <div class="main-image mb-4">
                <?php
                if ($product->get_image_id()) {
                    echo wp_get_attachment_image($product->get_image_id(), 'shop_single', ['class' => 'w-full h-96 object-cover rounded-lg']);
                } else {
                    echo wc_placeholder_img('shop_single');
                }
                ?>
            </div>

            <!-- Thumbnail Gallery -->
            <?php if (!empty($attachment_ids)) : ?>
                <div class="gallery-thumbs flex gap-2 overflow-x-auto">
                    <?php foreach ($attachment_ids as $attachment_id) : ?>
                        <div class="flex-shrink-0">
                            <a href="#" class="gallery-thumb border-2 border-transparent hover:border-blue-600 rounded thumbnail" 
                               data-image-id="<?php echo $attachment_id; ?>">
                                <?php echo wp_get_attachment_image($attachment_id, 'thumbnail', ['class' => 'w-20 h-20 object-cover rounded']); ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Product Info -->
        <div class="product-info">
            <!-- Title & Rating -->
            <div class="mb-6">
                <h1 class="text-4xl font-bold mb-3"><?php echo $product->get_name(); ?></h1>
                
                <?php
                $rating = $product->get_average_rating();
                $review_count = $product->get_review_count();
                ?>
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex items-center gap-2">
                        <?php
                        for ($i = 0; $i < 5; $i++) {
                            echo $i < floor($rating) ? '⭐' : (($i - floor($rating)) < ($rating - floor($rating)) ? '⭐' : '☆');
                        }
                        ?>
                    </div>
                    <span class="text-gray-600">(<?php echo $review_count; ?> reviews)</span>
                </div>
            </div>

            <!-- Price -->
            <div class="mb-6">
                <div class="text-3xl font-bold text-blue-600">
                    <?php echo $product->get_price_html(); ?>
                </div>
                <?php if ($product->is_on_sale()) : ?>
                    <p class="text-red-600 mt-2 flex items-center gap-2">
                        <span class="bg-red-600 text-white px-3 py-1 rounded text-sm font-bold">
                            -<?php echo round((($product->get_regular_price() - $product->get_sale_price()) / $product->get_regular_price()) * 100); ?>%
                        </span>
                        On Sale!
                    </p>
                <?php endif; ?>
            </div>

            <!-- Description -->
            <div class="mb-6 text-gray-700">
                <?php echo wp_kses_post($product->get_short_description()); ?>
            </div>

            <!-- Stock Status -->
            <div class="mb-6">
                <?php
                if ($product->is_in_stock()) {
                    echo '<p class="text-green-600 font-semibold flex items-center gap-2">
                        <span class="w-3 h-3 bg-green-600 rounded-full"></span>
                        In Stock (' . $product->get_stock_quantity() . ' available)
                    </p>';
                } else {
                    echo '<p class="text-red-600 font-semibold">Out of Stock</p>';
                }
                ?>
            </div>

            <!-- Add to Cart Form -->
            <div class="mb-6">
                <?php
                if ($product->is_in_stock()) {
                    woocommerce_template_single_add_to_cart();
                } else {
                    echo '<button disabled class="w-full bg-gray-400 text-white py-3 rounded-lg font-semibold">Out of Stock</button>';
                }
                ?>
            </div>

            <!-- Product Meta -->
            <div class="border-t pt-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-600 text-sm">SKU</p>
                        <p class="font-semibold"><?php echo $product->get_sku() ?: 'N/A'; ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Category</p>
                        <p class="font-semibold"><?php echo wc_get_product_category_list($product_id, ', '); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">Tag</p>
                        <p class="font-semibold"><?php echo wc_get_product_tag_list($product_id, ', '); ?></p>
                    </div>
                </div>
            </div>

            <!-- Share -->
            <div class="mt-6 border-t pt-6">
                <p class="text-sm text-gray-600 mb-3">Share this product:</p>
                <div class="flex gap-4">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_the_permalink()); ?>" 
                       target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold">Facebook</a>
                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($product->get_name()); ?>&url=<?php echo urlencode(get_the_permalink()); ?>" 
                       target="_blank" class="text-blue-400 hover:text-blue-600 font-semibold">Twitter</a>
                    <a href="https://www.pinterest.com/pin/create/button/?url=<?php echo urlencode(get_the_permalink()); ?>&media=<?php echo urlencode($product->get_image_id() ? wp_get_attachment_url($product->get_image_id()) : ''); ?>&description=<?php echo urlencode($product->get_name()); ?>" 
                       target="_blank" class="text-red-600 hover:text-red-800 font-semibold">Pinterest</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs: Description, Reviews, Additional Info -->
    <div class="mb-12">
        <div class="flex gap-4 border-b mb-6">
            <button class="tab-button active pb-4 font-semibold border-b-2 border-blue-600" data-tab="description">
                Description
            </button>
            <button class="tab-button pb-4 font-semibold border-b-2 border-transparent hover:border-gray-300" data-tab="reviews">
                Reviews (<?php echo $review_count; ?>)
            </button>
            <button class="tab-button pb-4 font-semibold border-b-2 border-transparent hover:border-gray-300" data-tab="additional">
                Additional Info
            </button>
        </div>

        <!-- Description Tab -->
        <div id="description-tab" class="tab-content">
            <div class="prose prose-sm max-w-none">
                <?php echo wp_kses_post($product->get_description()); ?>
            </div>
        </div>

        <!-- Reviews Tab -->
        <div id="reviews-tab" class="tab-content hidden">
            <?php
            comments_template();
            ?>
        </div>

        <!-- Additional Info Tab -->
        <div id="additional-tab" class="tab-content hidden">
            <?php
            if ($product->get_attributes()) {
                echo '<table class="w-full">';
                foreach ($product->get_attributes() as $attribute) {
                    echo '<tr class="border-b">';
                    echo '<td class="py-2 font-semibold text-gray-700">' . $attribute['name'] . '</td>';
                    echo '<td class="py-2">' . implode(', ', $attribute['options']) . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
            }
            ?>
        </div>
    </div>

    <!-- Related Products -->
    <?php
    $related = \MVC\Controllers\ProductController::getRelatedProducts($product_id, 4);
    if ($related->have_posts()) :
    ?>
        <div>
            <h2 class="text-3xl font-bold mb-8">Related Products</h2>
            <?php Component('product-grid', ['products' => $related]); ?>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    document.querySelectorAll('.tab-button').forEach(button => {
        button.addEventListener('click', function() {
            const tabName = this.dataset.tab;
            
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Remove active state from all buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('border-blue-600');
                btn.classList.add('border-transparent');
            });
            
            // Show selected tab
            document.getElementById(tabName + '-tab').classList.remove('hidden');
            this.classList.add('border-blue-600');
            this.classList.remove('border-transparent');
        });
    });

    // Gallery thumbnail switcher
    document.querySelectorAll('.gallery-thumb').forEach(thumb => {
        thumb.addEventListener('click', function(e) {
            e.preventDefault();
            const imageId = this.dataset.imageId;
            const imageUrl = this.querySelector('img').src;
            const mainImage = document.querySelector('.main-image img');
            if (mainImage) {
                mainImage.src = imageUrl;
            }
        });
    });
});
</script>
