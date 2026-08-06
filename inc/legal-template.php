<?php
/**
 * Shared renderer for the Privacy Policy and Terms of Use pages.
 *
 * Uses the legacy token design system (tokens.css / base.css / legal.css) so
 * these documents match the About and Contact surfaces.
 *
 * @package Sahtu_Institutional
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Build an anchor-safe id from a heading.
 *
 * @param string $heading Section heading.
 * @return string
 */
function sui_legal_anchor( $heading ) {
    return 'sec-' . sanitize_title( $heading );
}

/**
 * Render one content block.
 *
 * @param array $block Single block from the content arrays.
 */
function sui_legal_block( $block ) {
    if ( isset( $block['p'] ) ) {
        echo '<p>' . wp_kses_post( $block['p'] ) . '</p>';
        return;
    }

    if ( isset( $block['ul'] ) ) {
        echo '<ul class="sui-legal__list">';
        foreach ( $block['ul'] as $item ) {
            echo '<li>' . wp_kses_post( $item ) . '</li>';
        }
        echo '</ul>';
        return;
    }

    if ( isset( $block['dl'] ) ) {
        echo '<dl class="sui-legal__dl">';
        foreach ( $block['dl'] as $pair ) {
            echo '<dt>' . esc_html( $pair[0] ) . '</dt>';
            echo '<dd>' . wp_kses_post( $pair[1] ) . '</dd>';
        }
        echo '</dl>';
        return;
    }

    if ( isset( $block['contact'] ) ) {
        $o = sui_privacy_officer();
        echo '<div class="sui-legal__callout">';
        echo '<p class="sui-legal__callout-name">' . esc_html( $o['name'] ) . '</p>';
        echo '<p class="sui-legal__callout-role">' . esc_html( $o['role'] ) . '</p>';
        echo '<p><a href="mailto:' . esc_attr( $o['email'] ) . '">' . esc_html( $o['email'] ) . '</a>';
        echo ' &middot; <a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $o['phone'] ) ) . '">' . esc_html( $o['phone'] ) . '</a></p>';
        echo '</div>';
        return;
    }

    if ( isset( $block['address'] ) ) {
        echo '<address class="sui-legal__address">';
        echo implode( '<br>', array_map( 'esc_html', sui_office_address_lines() ) );
        echo '</address>';
        return;
    }

    if ( isset( $block['privacy_link'] ) ) {
        $url = get_privacy_policy_url();
        $url = $url ? $url : sui_page_url( 'privacy-policy' );
        printf(
            '<p>%s <a href="%s">%s</a>%s</p>',
            esc_html__( 'Our', 'sahtu-institutional' ),
            esc_url( $url ),
            esc_html__( 'Privacy Policy', 'sahtu-institutional' ),
            esc_html__( ' explains what information this site collects and how we handle it. It forms part of these terms.', 'sahtu-institutional' )
        );
        return;
    }
}

/**
 * Render a complete legal document.
 *
 * @param array $doc Output of sui_privacy_policy_content() or sui_terms_content().
 */
function sui_render_legal_document( $doc ) {
    ?>
    <div class="sui-legal">
        <div class="sui-container">

            <header class="sui-legal__head" data-animate>
                <p class="t-mono sui-legal__eyebrow"><?php esc_html_e( 'Sahtu United Incorporated', 'sahtu-institutional' ); ?></p>
                <h1 class="sui-legal__title"><?php echo esc_html( $doc['title'] ); ?></h1>
                <p class="sui-legal__date">
                    <?php
                    printf(
                        /* translators: %s: revision date. */
                        esc_html__( 'Last updated %s', 'sahtu-institutional' ),
                        esc_html( sui_legal_effective_date() )
                    );
                    ?>
                </p>
                <hr class="sui-divider">
                <p class="sui-legal__intro sui-muted"><?php echo wp_kses_post( $doc['intro'] ); ?></p>
            </header>

            <div class="sui-legal__layout">

                <nav class="sui-legal__toc" aria-label="<?php esc_attr_e( 'Contents', 'sahtu-institutional' ); ?>">
                    <p class="sui-legal__toc-title"><?php esc_html_e( 'Contents', 'sahtu-institutional' ); ?></p>
                    <ol class="sui-legal__toc-list">
                        <?php foreach ( $doc['sections'] as $i => $section ) : ?>
                            <li>
                                <a href="#<?php echo esc_attr( sui_legal_anchor( $section['heading'] ) ); ?>">
                                    <span class="sui-legal__toc-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
                                    <?php echo esc_html( $section['heading'] ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </nav>

                <article class="sui-legal__body sui-content">
                    <?php foreach ( $doc['sections'] as $i => $section ) : ?>
                        <section class="sui-legal__section" id="<?php echo esc_attr( sui_legal_anchor( $section['heading'] ) ); ?>" data-animate>
                            <p class="sui-legal__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></p>
                            <h2 class="sui-legal__heading"><?php echo esc_html( $section['heading'] ); ?></h2>
                            <?php
                            foreach ( $section['blocks'] as $block ) {
                                sui_legal_block( $block );
                            }
                            ?>
                        </section>
                    <?php endforeach; ?>
                </article>

            </div>
        </div>
    </div>
    <?php
}
