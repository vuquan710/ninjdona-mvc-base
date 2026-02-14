<div class="container mx-auto px-4 py-8">
    <?php while (have_posts()) : the_post(); ?>
        <article class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg overflow-hidden">
            <?php if (has_post_thumbnail()) : ?>
                <div class="w-full h-96 overflow-hidden">
                    <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover']); ?>
                </div>
            <?php endif; ?>
            
            <div class="p-8">
                <h1 class="text-4xl font-bold mb-4"><?php the_title(); ?></h1>
                
                <div class="flex items-center text-gray-600 mb-6 space-x-4">
                    <span><?php echo get_the_date(); ?></span>
                    <span>•</span>
                    <span>By <?php the_author(); ?></span>
                </div>
                
                <div class="prose max-w-none">
                    <?php the_content(); ?>
                </div>
                
                <div class="mt-8 pt-8 border-t">
                    <?php
                    if (comments_open() || get_comments_number()) {
                        comments_template();
                    }
                    ?>
                </div>
            </div>
        </article>
    <?php endwhile; ?>
</div>
