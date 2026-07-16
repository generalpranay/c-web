<?php
/**
 * Home bento grid — Institutional Excellence.
 * Renders ACF repeater "bento_cards" when present, otherwise sensible defaults.
 *
 * @package Sahtu_Institutional
 */

$gov_link = sui_get_field( 'bento_section_link', false, '#' );

$defaults = array(
    array( '01 / OVERSIGHT', 'Uncompromising Governance', 'Multi-tiered oversight committees, independent auditing, and strict adherence to constitutional mandates ensure structural integrity.' ),
    array( '02 / ECONOMY', 'Economic Stewardship', 'Strategic capital allocation designed to maximize long-term regional yield.' ),
    array( '03 / LEGACY', 'Land Stewardship', 'Preserving ecological integrity while enabling responsible resource development.' ),
    array( '04 / FUTURE', 'Community Prosperity', 'Reinvesting capital yields into infrastructure, education, and enterprise.' ),
);

$cards = array();
if ( function_exists( 'have_rows' ) && have_rows( 'bento_cards' ) ) {
    while ( have_rows( 'bento_cards' ) ) {
        the_row();
        $cards[] = array( get_sub_field( 'label' ), get_sub_field( 'title' ), get_sub_field( 'body' ) );
    }
}
if ( empty( $cards ) ) {
    $cards = $defaults;
}

$pos_class = array( 'sui-bento__card--wide', 'sui-bento__card--top', 'sui-bento__card--bot', 'sui-bento__card--inv' );
?>
<section class="sui-bento">
    <div class="sui-container">
        <div class="sui-sec-head">
            <h2 class="sui-sec-title"><?php esc_html_e( 'Institutional Excellence', 'sahtu-institutional' ); ?></h2>
            <a class="sui-sec-link" href="<?php echo esc_url( $gov_link ); ?>"><?php esc_html_e( 'View Governance', 'sahtu-institutional' ); ?> &rarr;</a>
        </div>

        <div class="sui-bento__grid">
            <?php foreach ( $cards as $i => $c ) :
                $extra = isset( $pos_class[ $i ] ) ? $pos_class[ $i ] : '';
                ?>
                <article class="sui-bento__card <?php echo esc_attr( $extra ); ?>" data-animate>
                    <span class="sui-bento__n"><?php echo esc_html( $c[0] ); ?></span>
                    <div>
                        <h3 class="sui-bento__title"><?php echo esc_html( $c[1] ); ?></h3>
                        <p class="sui-bento__body"><?php echo esc_html( $c[2] ); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
