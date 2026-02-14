<div class="container mx-auto px-4 py-8">
    <?php while (have_posts()) : the_post(); ?>
        <article class="max-w-4xl mx-auto">
            <h1 class="text-4xl font-bold mb-8"><?php the_title(); ?></h1>
            
            <div class="prose max-w-none">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
</div>
