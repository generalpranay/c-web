<?php
/**
 * Search results.
 *
 * @package Sahtu_Institutional
 */

get_header();
?>
<div class="sui-container" style="padding-block: 40px;">
    <header class="sui-sec-head">
        <h1 class="sui-sec-title">
            <?php printf( esc_html__( 'Results for “%s”', 'sahtu-institutional' ), esc_html( get_search_query() ) ); ?>
        </h1>
    </header>

    <?php if ( have_posts() ) : ?>
        <div class="sui-post-list" style="display:flex;flex-direction:column;gap:24px;">
            <?php while ( have_posts() ) : the_post(); ?>
                <article <?php post_class(); ?>>
                    <p class="t-mono" style="color: var(--sui-orange); margin-bottom: 6px;"><?php echo esc_html( get_the_date() ); ?></p>
                    <h2 class="t-headline-md" style="margin-bottom: 8px;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="sui-muted t-body"><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>
        </div>
        <div class="sui-pagination" style="margin-top:32px;"><?php the_posts_pagination(); ?></div>
    <?php else : ?>
        <p class="t-body-lg sui-muted" style="padding-block: 40px;"><?php esc_html_e( 'No results found. Try another search.', 'sahtu-institutional' ); ?></p>
        <?php get_search_form(); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
