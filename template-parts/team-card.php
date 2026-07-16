<?php
/**
 * Executive team member card.
 * Expects $args['id'] = team member post ID (passed via get_template_part args).
 *
 * @package Sahtu_Institutional
 */

$pid = isset( $args['id'] ) ? (int) $args['id'] : get_the_ID();
if ( ! $pid ) {
    return;
}
$role = sui_get_field( 'role', $pid, '' );
$bio  = sui_get_field( 'short_bio', $pid, '' );
$link = sui_get_field( 'full_bio_page', $pid, '' );
$url  = $link ? $link : get_permalink( $pid );
?>
<article class="sui-exec-card" data-animate>
    <div class="sui-exec-card__top">
        <a class="sui-exec-card__photo" href="<?php echo esc_url( $url ); ?>">
            <?php sui_team_photo( $pid, 'sui-team-photo' ); ?>
        </a>
        <div class="sui-exec-card__info">
            <h3 class="sui-exec-card__name"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( get_the_title( $pid ) ); ?></a></h3>
            <?php if ( $role ) : ?><p class="sui-exec-card__role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
            <?php if ( function_exists( 'have_rows' ) && have_rows( 'tags', $pid ) ) : ?>
                <div class="sui-exec-card__tags">
                    <?php while ( have_rows( 'tags', $pid ) ) : the_row(); ?>
                        <span class="sui-chip"><?php echo esc_html( get_sub_field( 'tag_label' ) ); ?></span>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php if ( $bio ) : ?>
        <div class="sui-exec-card__bio sui-muted"><?php echo esc_html( $bio ); ?></div>
    <?php endif; ?>
</article>
