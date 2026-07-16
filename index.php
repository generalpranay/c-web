<?php
/**
 * Fallback template. WordPress uses this when no more specific template exists.
 *
 * @package Sahtu_Institutional
 */

get_header();
?>
<section class="sui-container" style="padding-block: 40px;">
    <?php if ( have_posts() ) : ?>
        <?php if ( ! is_front_page() && is_home() ) : ?>
            <header class="sui-sec-head">
                <h1 class="sui-sec-title"><?php single_post_title(); ?></h1>
            </header>
        <?php endif; ?>

        <div class="sui-post-list">
            <?php while ( have_posts() ) : the_post(); ?>
                <article <?php post_class( 'sui-post-item' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a class="sui-post-item__thumb" href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'sui-news-thumb', array( 'loading' => 'lazy' ) ); ?>
                        </a>
                    <?php endif; ?>
                    <p class="t-mono" style="color: var(--sui-orange); margin-bottom: 6px;"><?php echo esc_html( get_the_date() ); ?></p>
                    <h2 class="t-headline-md" style="margin-bottom: 8px;">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div class="sui-muted t-body"><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>
        </div>

        <div class="sui-pagination">
            <?php the_posts_pagination( array(
                'prev_text' => esc_html__( 'Previous', 'sahtu-institutional' ),
                'next_text' => esc_html__( 'Next', 'sahtu-institutional' ),
            ) ); ?>
        </div>
    <?php else : ?>
        <p class="t-body-lg sui-muted" style="padding-block: 40px;"><?php esc_html_e( 'Nothing found.', 'sahtu-institutional' ); ?></p>
    <?php endif; ?>
</section>
<?php
get_footer();
