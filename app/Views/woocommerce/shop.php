<div class="container mx-auto px-4 py-8">
    <!-- Shop Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-2"><?php woocommerce_page_title(); ?></h1>
        <p class="text-gray-600">Discover our amazing collection of products</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <?php if (is_active_sidebar('shop-sidebar')) : ?>
            <aside class="lg:w-1/4">
                <div class="bg-white rounded-lg shadow p-6 sticky top-8">
                    <h2 class="text-xl font-bold mb-6 border-b pb-4">Filters</h2>
                    
                    <!-- Search -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-3">Search</h3>
                        <form action="<?php echo home_url('/'); ?>" method="get" role="search">
                            <div class="flex gap-2">
                                <input type="text" name="s" placeholder="Search..." value="<?php echo get_search_query(); ?>" 
                                       class="flex-1 border rounded px-3 py-2 text-sm" />
                                <input type="hidden" name="post_type" value="product" />
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                                    Go
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Categories Widget -->
                    <?php
                    $product_categories = get_terms([
                        'taxonomy' => 'product_cat',
                        'hide_empty' => true
                    ]);

                    if (!empty($product_categories) && !is_wp_error($product_categories)) {
                        ?>
                        <div class="mb-6">
                            <h3 class="font-semibold text-gray-800 mb-3">Categories</h3>
                            <ul class="space-y-2">
                                <li>
                                    <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>" 
                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                        All Products
                                    </a>
                                </li>
                                <?php
                                foreach ($product_categories as $category) {
                                    ?>
                                    <li>
                                        <a href="<?php echo get_term_link($category); ?>" 
                                           class="text-blue-600 hover:text-blue-800 text-sm flex justify-between">
                                            <span><?php echo $category->name; ?></span>
                                            <span class="text-gray-600">(<?php echo $category->count; ?>)</span>
                                        </a>
                                    </li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                        <?php
                    }
                    ?>

                    <!-- Price Filter -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-800 mb-3">Price Range</h3>
                        <form method="get" class="space-y-3">
                            <div>
                                <label class="text-sm text-gray-700">Min: $<span id="minPrice">0</span></label>
                                <input type="range" min="0" max="1000" value="<?php echo get_query_var('min_price') ?: 0; ?>" 
                                       class="w-full" id="minPriceRange" />
                            </div>
                            <div>
                                <label class="text-sm text-gray-700">Max: $<span id="maxPrice">1000</span></label>
                                <input type="range" min="0" max="1000" value="<?php echo get_query_var('max_price') ?: 1000; ?>" 
                                       class="w-full" id="maxPriceRange" />
                            </div>
                            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 text-sm font-semibold">
                                Filter by Price
                            </button>
                        </form>
                    </div>

                    <!-- On Sale Widget -->
                    <div class="mb-6 p-4 bg-red-50 rounded border border-red-200">
                        <h3 class="font-semibold text-red-800 mb-3">🔥 On Sale</h3>
                        <a href="<?php echo add_query_arg('on_sale', 'yes', get_permalink(wc_get_page_id('shop'))); ?>" 
                           class="text-red-600 hover:text-red-800 font-semibold text-sm">
                            View Sale Products
                        </a>
                    </div>

                    <!-- Other Default Widgets -->
                    <?php dynamic_sidebar('shop-sidebar'); ?>
                </div>
            </aside>
        <?php endif; ?>

        <!-- Main Shop Content -->
        <div class="flex-1">
            <!-- Toolbar: Sort, View Options -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8 bg-gray-50 p-4 rounded-lg">
                <div>
                    <?php
                    global $wp_query;
                    $paged = max(get_query_var('paged'), 1);
                    $per_page = get_query_var('posts_per_page') ?: wc_get_default_products_per_row();
                    $total = $wp_query->found_posts;
                    $from = ($paged - 1) * $per_page + 1;
                    $to = min($paged * $per_page, $total);
                    ?>
                    <p class="text-sm text-gray-600">
                        Showing <strong><?php echo $from; ?></strong> to <strong><?php echo $to; ?></strong> 
                        of <strong><?php echo $total; ?></strong> results
                    </p>
                </div>

                <form method="get" class="flex gap-2">
                    <select name="orderby" class="border rounded px-3 py-2 text-sm" onchange="this.form.submit()">
                        <option value="">Sort By</option>
                        <option value="price" <?php selected(get_query_var('orderby'), 'price'); ?>>Price: Low to High</option>
                        <option value="price-desc" <?php selected(get_query_var('orderby'), 'price-desc'); ?>>Price: High to Low</option>
                        <option value="popularity" <?php selected(get_query_var('orderby'), 'popularity'); ?>>Most Popular</option>
                        <option value="rating" <?php selected(get_query_var('orderby'), 'rating'); ?>>Highest Rated</option>
                        <option value="date" <?php selected(get_query_var('orderby'), 'date'); ?>>Newest First</option>
                    </select>

                    <select name="posts_per_page" class="border rounded px-3 py-2 text-sm" onchange="this.form.submit()">
                        <option value="12" <?php selected($per_page, 12); ?>>12 Per Page</option>
                        <option value="24" <?php selected($per_page, 24); ?>>24 Per Page</option>
                        <option value="36" <?php selected($per_page, 36); ?>>36 Per Page</option>
                    </select>
                </form>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <?php
                if (have_posts()) {
                    while (have_posts()) {
                        the_post();
                        $product = wc_get_product();
                        ?>
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition group">
                            <!-- Product Image -->
                            <div class="relative overflow-hidden bg-gray-100 h-64">
                                <a href="<?php the_permalink(); ?>" class="block h-full">
                                    <?php
                                    if (has_post_thumbnail()) {
                                        the_post_thumbnail('woocommerce_thumbnail', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition']);
                                    } else {
                                        echo '<div class="w-full h-full bg-gray-200 flex items-center justify-center">No Image</div>';
                                    }
                                    ?>
                                </a>

                                <!-- Sale Badge -->
                                <?php if ($product->is_on_sale()) : ?>
                                    <div class="absolute top-3 right-3 bg-red-600 text-white px-3 py-1 rounded font-bold text-sm">
                                        -<?php echo round((($product->get_regular_price() - $product->get_sale_price()) / $product->get_regular_price()) * 100); ?>%
                                    </div>
                                <?php endif; ?>

                                <!-- Quick View Button -->
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition flex items-end justify-center pb-4">
                                    <a href="<?php the_permalink(); ?>" class="opacity-0 group-hover:opacity-100 bg-blue-600 text-white px-6 py-2 rounded font-semibold hover:bg-blue-700 transition">
                                        View Details
                                    </a>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-4">
                                <!-- Category -->
                                <p class="text-xs text-blue-600 mb-2">
                                    <?php echo wc_get_product_category_list($product->get_id(), ', '); ?>
                                </p>

                                <!-- Title -->
                                <h3 class="text-lg font-bold mb-2 line-clamp-2">
                                    <a href="<?php the_permalink(); ?>" class="hover:text-blue-600">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <!-- Rating -->
                                <?php
                                $rating = $product->get_average_rating();
                                if ($rating > 0) {
                                    ?>
                                    <div class="flex items-center gap-2 mb-3">
                                        <div class="flex text-yellow-400">
                                            <?php
                                            for ($i = 0; $i < 5; $i++) {
                                                echo $i < floor($rating) ? '★' : '☆';
                                            }
                                            ?>
                                        </div>
                                        <span class="text-xs text-gray-600">(<?php echo $product->get_review_count(); ?>)</span>
                                    </div>
                                    <?php
                                }
                                ?>

                                <!-- Price -->
                                <div class="mb-4">
                                    <?php echo $product->get_price_html(); ?>
                                </div>

                                <!-- Stock Status -->
                                <div class="mb-4">
                                    <?php if ($product->is_in_stock()) : ?>
                                        <p class="text-xs text-green-600 font-semibold">✓ In Stock</p>
                                    <?php else : ?>
                                        <p class="text-xs text-red-600 font-semibold">Out of Stock</p>
                                    <?php endif; ?>
                                </div>

                                <!-- Add to Cart Button -->
                                <?php
                                if ($product->is_in_stock()) {
                                    ?>
                                    <button class="w-full bg-green-600 text-white py-2 rounded font-semibold hover:bg-green-700 transition add-to-cart-btn" 
                                            data-product-id="<?php echo $product->get_id(); ?>">
                                        Add to Cart
                                    </button>
                                    <?php
                                } else {
                                    ?>
                                    <button disabled class="w-full bg-gray-400 text-white py-2 rounded font-semibold cursor-not-allowed">
                                        Out of Stock
                                    </button>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="col-span-full bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <p class="text-lg text-yellow-800 font-semibold">No products found</p>
                        <p class="text-gray-600 mt-2">Please try a different search or category.</p>
                    </div>
                    <?php
                }
                ?>
            </div>

            <!-- Pagination -->
            <?php
            the_posts_pagination([
                'mid_size' => 2,
                'prev_text' => '← Previous',
                'next_text' => 'Next →',
                'type' => 'list',
                'before_page_number' => '<span aria-current="page" class="page-numbers">',
                'after_page_number' => '</span>',
            ]);
            ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Price filter display
    const minInput = document.getElementById('minPriceRange');
    const maxInput = document.getElementById('maxPriceRange');
    const minDisplay = document.getElementById('minPrice');
    const maxDisplay = document.getElementById('maxPrice');

    if (minInput && maxInput) {
        minInput.addEventListener('input', () => {
            minDisplay.textContent = minInput.value;
        });
        maxInput.addEventListener('input', () => {
            maxDisplay.textContent = maxInput.value;
        });
    }

    // Add to Cart with AJAX
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            const btn = this;
            
            btn.textContent = 'Adding...';
            btn.disabled = true;

            fetch(mvcTheme.ajaxUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=woocommerce_ajax_add_to_cart&product_id=${productId}&nonce=${mvcTheme.nonce}`
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    btn.textContent = '✓ Added to Cart';
                    setTimeout(() => {
                        btn.textContent = 'Add to Cart';
                        btn.disabled = false;
                    }, 2000);
                }
            })
            .catch(e => {
                btn.textContent = 'Add to Cart';
                btn.disabled = false;
            });
        });
    });
});
</script>

