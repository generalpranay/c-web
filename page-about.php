<?php
/**
 * Template Name: About Us
 *
 * @package Sahtu_Institutional
 */

get_header();

$hero_title = sui_get_field( 'about_hero_title', false, 'A Legacy of Excellence' );
$hero_text  = sui_get_field( 'about_hero_text', false, 'Sahtu United Incorporated was founded on the principle that enduring institutions are built through disciplined governance, transparent stewardship, and unwavering commitment to the communities they serve.' );
$logo_img   = sui_get_field( 'about_logo_image', false, '' );

$m_title = sui_get_field( 'about_mission_title', false, 'Our Mission' );
$m_body  = sui_get_field( 'about_mission_body', false, 'To steward regional assets and heritage with uncompromising integrity, generating sustainable prosperity for present and future generations.' );
$v_title = sui_get_field( 'about_vision_title', false, 'Our Vision' );
$v_body  = sui_get_field( 'about_vision_body', false, 'A thriving region where responsible resource development, ecological integrity, and community prosperity reinforce one another in perpetuity.' );

$icon_building = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="10" width="18" height="11" rx="1"/><polyline points="3 10 12 3 21 10"/><line x1="12" y1="10" x2="12" y2="21"/></svg>';
$icon_eye      = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
?>
<section class="sui-about-hero">
    <div class="sui-container sui-about-hero__inner">
        <div class="sui-about-hero__text" data-animate>
            <h1 class="sui-about-hero__title"><?php echo esc_html( $hero_title ); ?></h1>
            <hr class="sui-divider">
            <p class="sui-about-hero__body sui-muted"><?php echo esc_html( $hero_text ); ?></p>
        </div>
        <div class="sui-about-hero__logo" data-animate>
            <div class="about-landscape-img-wrap">
                <?php
                echo sui_img(
                    'about_hero_image',
                    'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?w=900&q=80',
                    __( 'The Sahtu region — Northwest Territories, Canada', 'sahtu-institutional' ),
                    'about-landscape-img'
                );
                ?>
            </div>
        </div>
    </div>
</section>

<section class="sui-mv">
    <div class="sui-container sui-mv__grid">
        <article class="sui-mv__card" data-animate>
            <span class="sui-mv__icon"><?php echo $icon_building; // phpcs:ignore ?></span>
            <h2 class="sui-mv__title"><?php echo esc_html( $m_title ); ?></h2>
            <p class="sui-mv__body sui-muted"><?php echo esc_html( $m_body ); ?></p>
        </article>
        <article class="sui-mv__card" data-animate>
            <span class="sui-mv__icon"><?php echo $icon_eye; // phpcs:ignore ?></span>
            <h2 class="sui-mv__title"><?php echo esc_html( $v_title ); ?></h2>
            <p class="sui-mv__body sui-muted"><?php echo esc_html( $v_body ); ?></p>
        </article>
    </div>
</section>

<?php
$default_values = array(
    array( 'gavel', 'Governance', 'Multi-tiered oversight and independent auditing keep every decision accountable to our constitutional mandate.', 'Framework' ),
    array( 'leaf', 'Sustainability', 'We measure success in generations, balancing development with the enduring health of the land.', 'Endurance' ),
    array( 'trend', 'Prosperity', 'Capital yields are reinvested into infrastructure, education, and regional enterprise.', 'Growth' ),
);
$icons = array(
    'gavel' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14 13-8.5 8.5a2.12 2.12 0 0 1-3-3L11 10"/><path d="m16 16 6-6"/><path d="m8 8 6-6"/><path d="m9 7 8 8"/></svg>',
    'leaf'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
    'trend' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>',
);

$values = array();
if ( function_exists( 'have_rows' ) && have_rows( 'core_values' ) ) {
    while ( have_rows( 'core_values' ) ) {
        the_row();
        $values[] = array( get_sub_field( 'icon_svg' ), get_sub_field( 'title' ), get_sub_field( 'body' ), get_sub_field( 'chip_label' ), true );
    }
}
?>
<section class="sui-values">
    <div class="sui-container">
        <h2 class="sui-values__heading"><?php esc_html_e( 'Core Values', 'sahtu-institutional' ); ?></h2>
        <div class="sui-values__grid">
            <?php if ( ! empty( $values ) ) : ?>
                <?php foreach ( $values as $v ) : ?>
                    <article class="sui-value-card" data-animate>
                        <span class="sui-value-card__icon"><?php echo wp_kses_post( $v[0] ); ?></span>
                        <h3 class="sui-value-card__title"><?php echo esc_html( $v[1] ); ?></h3>
                        <p class="sui-value-card__body sui-muted"><?php echo esc_html( $v[2] ); ?></p>
                        <?php if ( $v[3] ) : ?><span class="sui-chip"><?php echo esc_html( $v[3] ); ?></span><?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php else : ?>
                <?php foreach ( $default_values as $d ) : ?>
                    <article class="sui-value-card" data-animate>
                        <span class="sui-value-card__icon"><?php echo $icons[ $d[0] ]; // phpcs:ignore ?></span>
                        <h3 class="sui-value-card__title"><?php echo esc_html( $d[1] ); ?></h3>
                        <p class="sui-value-card__body sui-muted"><?php echo esc_html( $d[2] ); ?></p>
                        <span class="sui-chip"><?php echo esc_html( $d[3] ); ?></span>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
$hist_title = sui_get_field( 'hist_title', false, 'Historical Precedent' );
$hist_body  = sui_get_field( 'hist_body', false, '' );
?>
<section class="sui-hist">
    <div class="sui-hist__card sui-content" data-animate>
        <h2 class="sui-hist__title"><?php echo esc_html( $hist_title ); ?></h2>
        <?php if ( $hist_body ) : ?>
            <?php echo wp_kses_post( $hist_body ); ?>
        <?php else : ?>
            <p class="sui-muted"><?php esc_html_e( 'Incorporated under regional charter, Sahtu United was established to consolidate the stewardship of shared lands and resources under a single accountable body. What began as a modest cooperative has matured into a fully governed institution with formal oversight committees and audited financial reporting.', 'sahtu-institutional' ); ?></p>
            <p class="sui-muted"><?php esc_html_e( 'Across four decades, the institution has weathered economic cycles and regulatory change while never once departing from its founding mandate: to hold what is shared in trust, and to return its yield to the community.', 'sahtu-institutional' ); ?></p>
        <?php endif; ?>
    </div>
</section>

<?php
get_footer();
