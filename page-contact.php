<?php
/**
 * Template Name: Contact Us
 *
 * @package Sahtu_Institutional
 */

get_header();

$title = sui_get_field( 'contact_title', false, 'Contact Our Office' );
$intro = sui_get_field( 'contact_intro', false, 'For joint venture, contracting, or general enquiries, contact the Sahtu United office in Norman Wells.' );

$icons = array(
    'address' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>',
    'phone'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3 19.5 19.5 0 01-6-6 19.8 19.8 0 01-3-8.6A2 2 0 014.1 2h3a2 2 0 012 1.7c.1.9.3 1.8.6 2.6a2 2 0 01-.5 2.1L8 9.6a16 16 0 006 6l1.2-1.2a2 2 0 012.1-.5c.8.3 1.7.5 2.6.6a2 2 0 011.7 2z"/></svg>',
    'email'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6l-10 7L2 6"/></svg>',
);

$default_details = array(
    array( 'address', 'Mailing Address', 'P.O. Box 99, Norman Wells, NT  X0E 0V0' ),
    array( 'address', 'Street Address', '5 Junkers Road, Norman Wells, NT' ),
);
?>
<div class="sui-contact">
    <div class="sui-container sui-contact__grid">
        <div class="sui-contact__left" data-animate>
            <p class="t-mono sui-contact__label"><?php esc_html_e( 'Contact Us', 'sahtu-institutional' ); ?></p>
            <h1 class="sui-contact__title"><?php echo esc_html( $title ); ?></h1>
            <p class="sui-contact__intro sui-muted"><?php echo esc_html( $intro ); ?></p>

            <div class="sui-contact__details">
                <?php if ( function_exists( 'have_rows' ) && have_rows( 'contact_details' ) ) : ?>
                    <?php while ( have_rows( 'contact_details' ) ) : the_row();
                        $type  = get_sub_field( 'icon_type' );
                        $label = get_sub_field( 'label' );
                        $value = get_sub_field( 'value' );
                        $icon  = isset( $icons[ $type ] ) ? $icons[ $type ] : $icons['address'];
                        ?>
                        <div class="sui-contact__row">
                            <span class="sui-contact__icon"><?php echo $icon; // phpcs:ignore ?></span>
                            <span class="sui-contact__meta">
                                <span class="sui-contact__row-label"><?php echo esc_html( $label ); ?></span>
                                <span class="sui-contact__row-value"><?php echo esc_html( $value ); ?></span>
                            </span>
                        </div>
                    <?php endwhile; ?>
                <?php else : ?>
                    <?php foreach ( $default_details as $d ) : ?>
                        <div class="sui-contact__row">
                            <span class="sui-contact__icon"><?php echo $icons[ $d[0] ]; // phpcs:ignore ?></span>
                            <span class="sui-contact__meta">
                                <span class="sui-contact__row-label"><?php echo esc_html( $d[1] ); ?></span>
                                <span class="sui-contact__row-value"><?php echo esc_html( $d[2] ); ?></span>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="sui-contact__details">
                <?php foreach ( sui_contacts() as $c ) : ?>
                    <div class="sui-contact__row">
                        <span class="sui-contact__icon"><?php echo $icons['phone']; // phpcs:ignore ?></span>
                        <span class="sui-contact__meta">
                            <span class="sui-contact__row-label"><?php echo esc_html( $c['name'] . ' — ' . $c['role'] ); ?></span>
                            <span class="sui-contact__row-value">
                                <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $c['phone'] ) ); ?>"><?php echo esc_html( $c['phone'] ); ?></a>
                                &nbsp;&middot;&nbsp;
                                <a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a>
                            </span>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ( function_exists( 'have_rows' ) && have_rows( 'social_links' ) ) : ?>
                <div class="sui-contact__social">
                    <?php while ( have_rows( 'social_links' ) ) : the_row(); ?>
                        <a class="sui-chip" href="<?php echo esc_url( get_sub_field( 'url' ) ); ?>"><?php echo esc_html( get_sub_field( 'label' ) ); ?></a>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="sui-contact__right" data-animate>
            <?php
            if ( shortcode_exists( 'contact-form-7' ) ) {
                // Resolve the CF7 form titled "Contact Form" by its real ID.
                $cf7 = get_posts( array(
                    'post_type'      => 'wpcf7_contact_form',
                    'title'          => 'Contact Form',
                    'post_status'    => 'publish',
                    'posts_per_page' => 1,
                    'fields'         => 'ids',
                ) );
                if ( $cf7 ) {
                    echo do_shortcode( '[contact-form-7 id="' . (int) $cf7[0] . '" title="Contact Form"]' );
                } else {
                    echo '<p class="sui-muted t-caption">' . esc_html__( 'Create a Contact Form 7 form titled "Contact Form" to display it here.', 'sahtu-institutional' ) . '</p>';
                }
            } else {
                the_content();
                echo '<p class="sui-muted t-caption">' . esc_html__( 'Install Contact Form 7 and create a form titled "Contact Form" to display the contact form here.', 'sahtu-institutional' ) . '</p>';
            }
            ?>
        </div>
    </div>
</div>

<?php
get_footer();
