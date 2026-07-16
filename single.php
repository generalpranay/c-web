<?php
/**
 * Single blog post.
 *
 * @package Sahtu_Institutional
 */

get_header();
?>
<div class="sui-container" style="padding-block: 40px; max-width: 780px;">
    <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class(); ?>>
            <p class="t-mono" style="color: var(--sui-orange); margin-bottom: 8px;"><?php echo esc_html( get_the_date() ); ?></p>
            <h1 class="t-display-sm" style="margin-bottom: 16px;"><?php the_title(); ?></h1>

            <?php if ( has_post_thumbnail() ) : ?>
                <div style="margin-bottom: 24px;">
                    <?php the_post_thumbnail( 'sui-hero', array( 'style' => 'width:100%;border-radius:var(--sui-radius);' ) ); ?>
                </div>
            <?php endif; ?>

            <div class="sui-content t-body">
                <?php
                the_content();
                wp_link_pages();
                ?>
            </div>

            <?php
            $cats = get_the_category_list( ', ' );
            if ( $cats ) :
                ?>
                <p class="sui-muted t-caption" style="margin-top: 24px;">
                    <?php esc_html_e( 'Filed under:', 'sahtu-institutional' ); ?> <?php echo wp_kses_post( $cats ); ?>
                </p>
            <?php endif; ?>
        </article>

        <nav class="sui-post-nav" style="display:flex;justify-content:space-between;gap:16px;margin-top:32px;border-top:1px solid var(--sui-border);padding-top:16px;">
            <span><?php previous_post_link( '%link', '&larr; %title' ); ?></span>
            <span><?php next_post_link( '%link', '%title &rarr;' ); ?></span>
        </nav>

        <?php
        if ( comments_open() || get_comments_number() ) {
            comments_template();
        }
        ?>
    <?php endwhile; ?>
</div>
<?php
get_footer();
