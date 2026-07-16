<?php
/**
 * Home news feed — Official Communiques.
 * Pulls posts from the "communiques" category with a graceful placeholder.
 *
 * @package Sahtu_Institutional
 */

$featured  = sui_query_category( 'communiques', 1, 0 );
$secondary = sui_query_category( 'communiques', 3, 1 );
$has_posts = $featured->have_posts();
?>
<section class="sui-news">
    <div class="sui-container">
        <div class="sui-sec-head">
            <h2 class="sui-sec-title"><?php esc_html_e( 'Official Communiques', 'sahtu-institutional' ); ?></h2>
            <a class="sui-sec-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'View Archives', 'sahtu-institutional' ); ?> &rarr;</a>
        </div>

        <div class="sui-news__grid">
            <div class="sui-news__featured" data-animate>
                <?php if ( $has_posts ) : $featured->the_post(); ?>
                    <a class="sui-news__thumb sui-news__thumb--fallback" href="<?php the_permalink(); ?>">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'sui-news-thumb', array( 'loading' => 'lazy' ) ); ?>
                        <?php else : ?>
                            <img src="https://images.unsplash.com/photo-1560523159-4a9692d222ef?w=800&q=80" alt="<?php esc_attr_e( 'Board meeting — quarterly financial review', 'sahtu-institutional' ); ?>" width="800" height="500" loading="lazy">
                        <?php endif; ?>
                    </a>
                    <div class="sui-news__meta">
                        <span class="sui-chip"><?php esc_html_e( 'Press Release', 'sahtu-institutional' ); ?></span>
                        <span class="sui-news__date"><?php echo esc_html( get_the_date() ); ?></span>
                    </div>
                    <h3 class="sui-news__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <div class="sui-news__excerpt sui-muted"><?php the_excerpt(); ?></div>
                    <a class="sui-news__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read Full Statement', 'sahtu-institutional' ); ?></a>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <span class="sui-news__thumb sui-news__thumb--fallback">
                        <img src="https://images.unsplash.com/photo-1560523159-4a9692d222ef?w=800&q=80" alt="<?php esc_attr_e( 'Board meeting — quarterly financial review', 'sahtu-institutional' ); ?>" width="800" height="500" loading="lazy">
                    </span>
                    <div class="sui-news__meta">
                        <span class="sui-chip"><?php esc_html_e( 'Press Release', 'sahtu-institutional' ); ?></span>
                        <span class="sui-news__date"><?php echo esc_html( wp_date( 'F j, Y' ) ); ?></span>
                    </div>
                    <h3 class="sui-news__title"><?php esc_html_e( 'Annual Stewardship Report Now Available', 'sahtu-institutional' ); ?></h3>
                    <p class="sui-news__excerpt sui-muted"><?php esc_html_e( 'Publish posts in the "communiques" category to populate this feed with official statements and press releases.', 'sahtu-institutional' ); ?></p>
                <?php endif; ?>
            </div>

            <div class="sui-news__side" data-animate>
                <?php if ( $secondary->have_posts() ) : ?>
                    <?php while ( $secondary->have_posts() ) : $secondary->the_post(); ?>
                        <article class="sui-news__item">
                            <span class="t-mono sui-news__cat"><?php esc_html_e( 'Communique', 'sahtu-institutional' ); ?></span>
                            <span class="sui-news__date"><?php echo esc_html( get_the_date() ); ?></span>
                            <h4 class="sui-news__item-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                        </article>
                    <?php endwhile; wp_reset_postdata(); ?>
                <?php else : ?>
                    <?php for ( $j = 0; $j < 3; $j++ ) : ?>
                        <article class="sui-news__item">
                            <span class="t-mono sui-news__cat"><?php esc_html_e( 'Communique', 'sahtu-institutional' ); ?></span>
                            <span class="sui-news__date"><?php echo esc_html( wp_date( 'M j, Y' ) ); ?></span>
                            <h4 class="sui-news__item-title"><?php esc_html_e( 'Secondary communique headline', 'sahtu-institutional' ); ?></h4>
                        </article>
                    <?php endfor; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
