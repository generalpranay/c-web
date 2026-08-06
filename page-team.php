<?php
/**
 * Template Name: Our Team
 *
 * Leadership & Governance — Executive Leadership + Board of Directors, sourced
 * from the sui_team_member CPT filtered by the ACF "department" meta.
 * Tailwind design system; theme-aware (light + dark); colored portraits.
 *
 * @package Sahtu_Institutional
 */

get_header();

if ( ! function_exists( 'sui_team_query' ) ) {
    /**
     * Query team members for a department, ordered by menu order.
     */
    function sui_team_query( $department ) {
        return new WP_Query( array(
            'post_type'      => 'sui_team_member',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC',
            'no_found_rows'  => true,
            'meta_query'     => array(
                array(
                    'key'     => 'department',
                    'value'   => $department,
                    'compare' => '=',
                ),
            ),
        ) );
    }
}

$exec        = sui_team_query( 'executive' );
$board       = sui_team_query( 'board' );
$exec_count  = (int) $exec->post_count  ? (int) $exec->post_count  : count( sui_default_team( 'executive' ) );
$board_count = (int) $board->post_count ? (int) $board->post_count : count( sui_default_team( 'board' ) );
?>

<!-- ─── HERO ─── -->
<section class="relative w-full bg-surface-container-low border-b border-outline-variant overflow-hidden">
  <div class="max-w-max-width mx-auto px-margin-mobile md:px-margin-desktop py-20 relative z-10">
    <div class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container border border-outline-variant rounded-full w-max mb-6">
      <span class="w-2 h-2 rounded-full bg-secondary"></span>
      <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-xs">Leadership &amp; Governance</span>
    </div>
    <h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-primary max-w-3xl leading-tight">
      Management and Board of Directors.
    </h1>
    <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mt-6">
      Sahtu United is run by a small management team in Norman Wells and governed by a Board of Directors on which each of our four shareholder corporations holds one seat.
    </p>

    <!-- Quick stats -->
    <div class="flex flex-wrap gap-10 mt-12">
      <div>
        <span class="font-display-lg text-display-lg text-secondary block leading-none"><?php echo esc_html( $exec_count ? $exec_count : '—' ); ?></span>
        <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-xs">Management</span>
      </div>
      <div>
        <span class="font-display-lg text-display-lg text-secondary block leading-none"><?php echo esc_html( $board_count ? $board_count : '—' ); ?></span>
        <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-xs">Board Directors</span>
      </div>
      <div>
        <span class="font-display-lg text-display-lg text-secondary block leading-none">4</span>
        <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-xs">Shareholder Corporations</span>
      </div>
    </div>
  </div>
  <div class="absolute inset-0 z-0 pointer-events-none opacity-5 text-on-surface"
       style="background-image: linear-gradient(to right, currentColor 1px, transparent 1px), linear-gradient(to bottom, currentColor 1px, transparent 1px); background-size: 64px 64px;"></div>
</section>

<!-- ─── EXECUTIVE LEADERSHIP ─── -->
<section class="w-full bg-surface py-24 border-b border-outline-variant">
  <div class="max-w-max-width mx-auto px-margin-mobile md:px-margin-desktop">
    <div class="flex items-end justify-between mb-12 border-b-2 border-primary pb-4">
      <h2 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">Management</h2>
      <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-xs hidden sm:block">Norman Wells Office</span>
    </div>

    <?php if ( $exec->have_posts() ) : ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter">
        <?php while ( $exec->have_posts() ) : $exec->the_post();
          $pid  = get_the_ID();
          $role = sui_get_field( 'role', $pid, '' );
          $bio  = sui_get_field( 'short_bio', $pid, '' );
          $link = sui_get_field( 'full_bio_page', $pid, '' );
          $url  = $link ? $link : get_permalink( $pid );
        ?>
        <article class="group flex flex-col bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
          <a href="<?php echo esc_url( $url ); ?>"
             class="block aspect-[4/5] overflow-hidden bg-surface-container [&>img]:w-full [&>img]:h-full [&>img]:object-cover [&>img]:object-top [&>img]:transition-transform [&>img]:duration-500 group-hover:[&>img]:scale-105">
            <?php sui_team_photo( $pid, 'sui-team-photo', 'sui-exec', 600, 750 ); ?>
          </a>
          <div class="p-6 flex flex-col gap-2 flex-1">
            <h3 class="font-headline-md text-headline-md text-primary">
              <a href="<?php echo esc_url( $url ); ?>" class="hover:text-secondary transition-colors"><?php echo esc_html( get_the_title( $pid ) ); ?></a>
            </h3>
            <?php if ( $role ) : ?>
              <p class="font-label-md text-label-md text-secondary uppercase tracking-wider text-xs"><?php echo esc_html( $role ); ?></p>
            <?php endif; ?>
            <?php if ( function_exists( 'have_rows' ) && have_rows( 'tags', $pid ) ) : ?>
              <div class="flex flex-wrap gap-2 mt-1">
                <?php while ( have_rows( 'tags', $pid ) ) : the_row(); ?>
                  <span class="px-2 py-0.5 bg-secondary-container/40 border border-outline-variant rounded-full font-label-md text-on-secondary-container uppercase tracking-wide text-[10px]"><?php echo esc_html( get_sub_field( 'tag_label' ) ); ?></span>
                <?php endwhile; ?>
              </div>
            <?php endif; ?>
            <?php if ( $bio ) : ?>
              <p class="font-body-md text-body-md text-on-surface-variant mt-2 text-sm leading-relaxed"><?php echo esc_html( $bio ); ?></p>
            <?php endif; ?>
          </div>
        </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    <?php else : ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter">
        <?php foreach ( sui_default_team( 'executive' ) as $person ) : ?>
        <article class="flex flex-col bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
          <div class="block aspect-[4/5] overflow-hidden bg-surface-container">
            <?php echo sui_monogram( $person['name'], 600, 750 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          </div>
          <div class="p-6 flex flex-col gap-2 flex-1">
            <h3 class="font-headline-md text-headline-md text-primary"><?php echo esc_html( $person['name'] ); ?></h3>
            <p class="font-label-md text-label-md text-secondary uppercase tracking-wider text-xs"><?php echo esc_html( $person['role'] ); ?></p>
            <?php if ( $person['meta'] ) : ?>
              <a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors mt-2 text-sm break-all"
                 href="mailto:<?php echo esc_attr( $person['meta'] ); ?>"><?php echo esc_html( $person['meta'] ); ?></a>
            <?php endif; ?>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ─── BOARD OF DIRECTORS ─── -->
<section class="w-full bg-surface-container-lowest py-24">
  <div class="max-w-max-width mx-auto px-margin-mobile md:px-margin-desktop">
    <div class="flex items-end justify-between mb-12 border-b-2 border-primary pb-4">
      <h2 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">Board of Directors</h2>
      <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-xs hidden sm:block">One Seat Per Shareholder</span>
    </div>

    <?php if ( $board->have_posts() ) : ?>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter">
        <?php while ( $board->have_posts() ) : $board->the_post();
          $pid  = get_the_ID();
          $role = sui_get_field( 'role', $pid, '' );
          $bio  = sui_get_field( 'short_bio', $pid, '' );
          $link = sui_get_field( 'full_bio_page', $pid, '' );
          $url  = $link ? $link : get_permalink( $pid );
        ?>
        <article class="group flex flex-col bg-surface border border-outline-variant rounded-xl overflow-hidden hover:border-secondary transition-colors duration-300">
          <a href="<?php echo esc_url( $url ); ?>"
             class="block aspect-square overflow-hidden bg-surface-container [&>img]:w-full [&>img]:h-full [&>img]:object-cover [&>img]:object-top [&>img]:transition-transform [&>img]:duration-500 group-hover:[&>img]:scale-105">
            <?php sui_team_photo( $pid, 'sui-board-photo', 'sui-board', 500, 500 ); ?>
          </a>
          <div class="p-4 flex flex-col gap-1">
            <h3 class="font-headline-md text-headline-md text-primary text-base leading-tight">
              <a href="<?php echo esc_url( $url ); ?>" class="hover:text-secondary transition-colors"><?php echo esc_html( get_the_title( $pid ) ); ?></a>
            </h3>
            <?php if ( $role ) : ?>
              <p class="font-label-md text-label-md text-secondary uppercase tracking-wider text-[10px]"><?php echo esc_html( $role ); ?></p>
            <?php endif; ?>
            <?php if ( $bio ) : ?>
              <p class="font-body-md text-body-md text-on-surface-variant mt-1 text-xs leading-relaxed"><?php echo esc_html( wp_trim_words( $bio, 18 ) ); ?></p>
            <?php endif; ?>
          </div>
        </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    <?php else : ?>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter">
        <?php foreach ( sui_default_team( 'board' ) as $person ) : ?>
        <article class="flex flex-col bg-surface border border-outline-variant rounded-xl overflow-hidden">
          <div class="block aspect-square overflow-hidden bg-surface-container">
            <?php echo sui_monogram( $person['name'], 500, 500 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
          </div>
          <div class="p-4 flex flex-col gap-1">
            <h3 class="font-headline-md text-headline-md text-primary text-base leading-tight"><?php echo esc_html( $person['name'] ); ?></h3>
            <p class="font-label-md text-label-md text-secondary uppercase tracking-wider text-[10px]"><?php echo esc_html( $person['role'] ); ?></p>
            <?php if ( $person['org'] ) : ?>
              <p class="font-body-md text-body-md text-on-surface-variant mt-1 text-xs leading-relaxed">Representing <?php echo esc_html( $person['org'] ); ?></p>
            <?php endif; ?>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ─── CTA STRIP ─── -->
<section class="w-full bg-primary dark:bg-surface-container-lowest border-t border-primary dark:border-outline-variant">
  <div class="max-w-max-width mx-auto px-margin-mobile md:px-margin-desktop py-16 flex flex-col md:flex-row md:items-center justify-between gap-8">
    <div>
      <h2 class="font-headline-lg text-headline-lg text-on-primary dark:text-on-surface mb-2">Talk to our office.</h2>
      <p class="font-body-md text-body-md text-primary-fixed-dim dark:text-on-surface-variant max-w-xl">For joint venture, contracting or general enquiries, contact the Norman Wells office directly.</p>
    </div>
    <a href="<?php echo esc_url( sui_page_url( 'contact' ) ); ?>"
       class="shrink-0 px-8 py-4 bg-secondary text-on-secondary rounded font-label-md text-label-md hover:bg-on-secondary-container transition-colors inline-flex items-center gap-2 w-max">
      Contact Our Office
      <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
    </a>
  </div>
</section>

<?php
get_footer();
