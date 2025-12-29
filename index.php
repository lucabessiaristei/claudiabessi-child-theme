<?php get_header(); ?>

<div class="container mx-auto py-8">
    <?php if (have_posts()) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while (have_posts()) : the_post(); ?>
                <article class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-bold mb-3">
                        <a href="<?php the_permalink(); ?>" class="hover:text-blue-600">
                            <?php the_title(); ?>
                        </a>
                    </h2>
                    <div class="text-gray-600 mb-4">
                        <?php the_excerpt(); ?>
                    </div>
                    <a href="<?php the_permalink(); ?>" class="text-blue-500 hover:underline">
                        Read more
                    </a>
                </article>
            <?php endwhile; ?>
        </div>
        
        <div class="mt-8">
            <?php the_posts_pagination(); ?>
        </div>
    <?php else : ?>
        <p class="text-center py-8">No posts found.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>