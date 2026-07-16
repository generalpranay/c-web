<?php
/**
 * 404 — not found.
 *
 * @package Sahtu_Institutional
 */

get_header();
?>
<div class="sui-container" style="padding-block: 80px; text-align: center;">
    <p class="t-mono" style="color: var(--sui-orange); margin-bottom: 12px;"><?php esc_html_e( 'Error 404', 'sahtu-institutional' ); ?></p>
    <h1 class="t-display" style="margin-bottom: 16px;"><?php esc_html_e( 'Page Not Found', 'sahtu-institutional' ); ?></h1>
    <p class="sui-muted t-body-lg" style="max-width: 460px; margin: 0 auto 28px;">
        <?php esc_html_e( 'The page you requested could not be located. It may have been moved or retired.', 'sahtu-institutional' ); ?>
    </p>
    <div style="max-width: 360px; margin: 0 auto 24px;"><?php get_search_form(); ?></div>
    <a class="btn-p" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return Home', 'sahtu-institutional' ); ?></a>
</div>
<?php
get_footer();
