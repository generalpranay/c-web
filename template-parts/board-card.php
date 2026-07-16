<?php
/**
 * Board of directors member card.
 * Expects $args['id'] = team member post ID.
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
<article class="sui-board-card" data-animate>
    <a class="sui-board-card__photo" href="<?php echo esc_url( $url ); ?>">
        <?php sui_team_photo( $pid, 'sui-board-photo' ); ?>
    </a>
    <div class="sui-board-card__body">
        <h3 class="sui-board-card__name"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( get_the_title( $pid ) ); ?></a></h3>
        <?php if ( $role ) : ?><p class="sui-board-card__role"><?php echo esc_html( $role ); ?></p><?php endif; ?>
        <?php if ( $bio ) : ?><p class="sui-board-card__bio sui-muted"><?php echo esc_html( wp_trim_words( $bio, 22 ) ); ?></p><?php endif; ?>
    </div>
</article>
