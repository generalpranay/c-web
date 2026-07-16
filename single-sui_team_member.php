<?php
/**
 * Single team member bio page.
 *
 * @package Sahtu_Institutional
 */

get_header();

while ( have_posts() ) :
    the_post();
    $pid  = get_the_ID();
    $role = sui_get_field( 'role', $pid, '' );
    $team_url = home_url( '/meet-our-team' );
    ?>
    <article class="sui-member">
        <p class="sui-member__crumb">
            <a href="<?php echo esc_url( $team_url ); ?>"><?php esc_html_e( 'Our Team', 'sahtu-institutional' ); ?></a>
            &rarr; <?php echo esc_html( get_the_title() ); ?>
        </p>

        <div class="sui-member__card">
            <div class="sui-member__photo">
                <?php sui_team_photo( $pid, 'sui-board-photo' ); ?>
            </div>
            <div class="sui-member__info">
                <h1 class="sui-member__name"><?php the_title(); ?></h1>
                <?php if ( $role ) : ?><p class="sui-member__role"><?php echo esc_html( $role ); ?></p><?php endif; ?>

                <?php if ( function_exists( 'have_rows' ) && have_rows( 'tags', $pid ) ) : ?>
                    <div class="sui-member__tags">
                        <?php while ( have_rows( 'tags', $pid ) ) : the_row(); ?>
                            <span class="sui-chip"><?php echo esc_html( get_sub_field( 'tag_label' ) ); ?></span>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>

                <div class="sui-member__bio sui-content">
                    <?php
                    the_content();
                    $short = sui_get_field( 'short_bio', $pid, '' );
                    if ( ! get_the_content() && $short ) {
                        echo '<p>' . esc_html( $short ) . '</p>';
                    }
                    ?>
                </div>
            </div>
        </div>

        <a class="sui-member__back" href="<?php echo esc_url( $team_url ); ?>">&larr; <?php esc_html_e( 'Back to Our Team', 'sahtu-institutional' ); ?></a>
    </article>
    <?php
endwhile;

get_footer();
