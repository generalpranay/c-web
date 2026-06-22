<?php

get_header();
?>

<div class="max-w-container-max mx-auto px-gutter py-xl">
    <?php if ( have_posts() ) : ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-md">
            <?php while ( have_posts() ) : the_post(); ?>
                <div class="group flex flex-col bg-surface rounded-xl overflow-hidden tonal-elevation border border-outline-variant/30 hover:-translate-y-2 transition-transform duration-300">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="h-48 overflow-hidden">
                            <?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-700' ) ); ?>
                        </div>
                    <?php endif; ?>
                    <div class="p-md flex-grow flex flex-col">
                        <h2 class="font-headline-md text-headline-md mb-sm group-hover:text-primary transition-colors">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <div class="font-body-md text-body-md text-on-surface-variant mb-md line-clamp-3">
                            <?php the_excerpt(); ?>
                        </div>
                        <a class="mt-auto font-label-md text-label-md text-primary font-bold hover:underline flex items-center gap-xs"
                           href="<?php the_permalink(); ?>">
                            Read More <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="mt-lg flex justify-center gap-sm">
            <?php the_posts_pagination( array(
                'prev_text' => '<span class="material-symbols-outlined">arrow_back</span>',
                'next_text' => '<span class="material-symbols-outlined">arrow_forward</span>',
            ) ); ?>
        </div>
    <?php else : ?>
        <p class="font-body-lg text-body-lg text-on-surface-variant text-center py-xl">No stories found yet. Check back soon.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
