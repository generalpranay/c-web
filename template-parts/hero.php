<?php
/**
 * Home hero section.
 *
 * @package Sahtu_Institutional
 */

$badge   = sui_get_field( 'hero_badge_text', false, 'Annual Report 2024 Available' );
$title   = sui_get_field( 'hero_title', false, 'Stewards of Our Shared Legacy.' );
$subtext = sui_get_field( 'hero_subtext', false, 'A constitutionally mandated body committed to the disciplined stewardship of regional heritage, resources, and prosperity.' );
$b1_l    = sui_get_field( 'hero_btn_1_label', false, 'Partner with Us' );
$b1_u    = sui_get_field( 'hero_btn_1_link', false, home_url( '/contact' ) );
$b2_l    = sui_get_field( 'hero_btn_2_label', false, 'Read Annual Report' );
$b2_u    = sui_get_field( 'hero_btn_2_link', false, '#' );
$image   = sui_get_field( 'hero_image', false, '' );
?>
<section class="sui-hero">
    <div class="sui-hero__inner sui-container">
        <div class="sui-hero__content" data-animate>
            <span class="sui-hero__badge">
                <span class="sui-hero__dot" aria-hidden="true"></span>
                <?php echo esc_html( $badge ); ?>
            </span>
            <h1 class="sui-hero__title"><?php echo esc_html( $title ); ?></h1>
            <p class="sui-hero__subtext"><?php echo esc_html( $subtext ); ?></p>
            <div class="sui-hero__actions">
                <a class="btn-p" href="<?php echo esc_url( $b1_u ); ?>"><?php echo esc_html( $b1_l ); ?></a>
                <a class="btn-s" href="<?php echo esc_url( $b2_u ); ?>"><?php echo esc_html( $b2_l ); ?></a>
            </div>
        </div>

        <div class="sui-hero__visual" data-animate>
            <div class="sui-hero__frame">
                <?php
                if ( ! empty( $image ) && is_array( $image ) && ! empty( $image['ID'] ) ) {
                    echo wp_get_attachment_image( (int) $image['ID'], 'sui-hero', false, array( 'class' => 'sui-hero__img', 'loading' => 'eager' ) );
                } else {
                    echo '<img class="sui-hero__img" src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&q=80" alt="' . esc_attr__( 'The Sahtu region — Northwest Territories, Canada', 'sahtu-institutional' ) . '" width="800" height="600" loading="eager" fetchpriority="high">';
                }
                ?>
            </div>
        </div>
    </div>
</section>
