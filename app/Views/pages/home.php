<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8">Welcome to <?php bloginfo('name'); ?></h1>
    
    <?php if (class_exists('WooCommerce')) : ?>
        <section class="mb-12 bg-gray-50 rounded-xl p-6">
            <h2 class="text-2xl font-bold mb-4">Customer Account</h2>
            <div class="flex flex-wrap gap-3">
                <?php if (is_user_logged_in()) : ?>
                    <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="inline-flex items-center px-4 py-2 rounded-md bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                        My Account
                    </a>
                    <a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>" class="inline-flex items-center px-4 py-2 rounded-md bg-white border border-blue-600 text-blue-600 font-semibold hover:bg-blue-50 transition">
                        My Orders
                    </a>
                    <?php if (current_user_can('manage_options')) : ?>
                        <a href="<?php echo esc_url(admin_url()); ?>" class="inline-flex items-center px-4 py-2 rounded-md bg-gray-900 text-white font-semibold hover:bg-black transition">
                            Admin Dashboard
                        </a>
                    <?php endif; ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="inline-flex items-center px-4 py-2 rounded-md bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
                        Login
                    </a>
                    <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="inline-flex items-center px-4 py-2 rounded-md bg-gray-900 text-white font-semibold hover:bg-black transition">
                        Register
                    </a>
                    <a href="<?php echo esc_url(wc_get_account_endpoint_url('lost-password')); ?>" class="inline-flex items-center px-4 py-2 rounded-md bg-white border border-blue-600 text-blue-600 font-semibold hover:bg-blue-50 transition">
                        Forgot Password
                    </a>
                <?php endif; ?>
            </div>
        </section>

        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6">Featured Products</h2>
            <?php
            $featured = getFeaturedProducts(8);
            
            // Nếu không có featured products, lấy products mới nhất
            if (!$featured->have_posts()) {
                $featured = getProducts(['posts_per_page' => 8]);
            }
            
            Component('product-grid', ['products' => $featured]);
            wp_reset_postdata();
            ?>
        </section>
    <?php endif; ?>
    
    <section>
        <h2 class="text-3xl font-bold mb-6">Latest Posts</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if ($posts->have_posts()) : ?>
                <?php while ($posts->have_posts()) : $posts->the_post(); ?>
                    <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium', ['class' => 'w-full h-48 object-cover']); ?>
                            </a>
                        <?php endif; ?>
                        
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2">
                                <a href="<?php the_permalink(); ?>" class="hover:text-blue-600">
                                    <?php the_title(); ?>
                                </a>
                            </h3>
                            
                            <div class="text-gray-600 text-sm mb-4">
                                <?php echo get_the_date(); ?>
                            </div>
                            
                            <div class="text-gray-700">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <a href="<?php the_permalink(); ?>" class="inline-block mt-4 text-blue-600 hover:text-blue-800 font-semibold">
                                Read More →
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p class="text-gray-600">No posts found.</p>
            <?php endif; ?>
        </div>
    </section>
</div>
