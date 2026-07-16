<?php
/**
 * Home stats bar — 4 stats from the ACF Options Page.
 *
 * @package Sahtu_Institutional
 */

$defaults = array(
    array( '40+', 'Years of Heritage', 'Continuous stewardship since incorporation' ),
    array( '$120M', 'Assets Managed', 'Diversified across real estate & resources' ),
    array( '5', 'Districts Served', 'Comprehensive regional representation' ),
    array( '100%', 'Compliance', 'Flawless regulatory reporting record' ),
);
?>
<section class="sui-stats" aria-label="<?php esc_attr_e( 'Key figures', 'sahtu-institutional' ); ?>">
    <div class="sui-stats__inner sui-container">
        <?php foreach ( $defaults as $i => $d ) :
            $n      = $i + 1;
            $number = sui_get_option( "stat_{$n}_number", $d[0] );
            $label  = sui_get_option( "stat_{$n}_label", $d[1] );
            $desc   = sui_get_option( "stat_{$n}_desc", $d[2] );
            ?>
            <div class="sui-stat" data-animate>
                <div class="sui-stat__num"><?php echo esc_html( $number ); ?></div>
                <div class="sui-stat__label"><?php echo esc_html( $label ); ?></div>
                <div class="sui-stat__desc"><?php echo esc_html( $desc ); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
