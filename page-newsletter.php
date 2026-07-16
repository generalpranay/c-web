<?php
/**
 * Template Name: Newsletter
 *
 * The Sahtu Report — quarterly publication. Content renders inside the
 * <main class="site-main"> opened by header.php.
 *
 * @package Sahtu_Institutional
 */
get_header();
?>

<div class="pb-stack-lg mx-auto px-margin-mobile md:px-margin-desktop w-full pt-stack-lg" style="max-width:1200px;">

  <!-- Newsletter header -->
  <div class="text-center mb-stack-lg border-b border-outline-variant/50 pb-stack-md">
    <h1 class="font-headline-display text-headline-display text-primary mb-stack-sm">
      <?php echo esc_html( sui_get_field( 'newsletter_title', get_the_ID(), 'The Sahtu Report' ) ); ?>
    </h1>
    <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
      <?php echo esc_html( sui_get_field( 'newsletter_subtitle', get_the_ID(), 'Quarterly insights and updates from Sahtu United Incorporated, focusing on regional governance, corporate responsibility, and community impact.' ) ); ?>
    </p>
  </div>

  <!-- Layout grid -->
  <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">

    <!-- Left col: Featured + Governance News (8 cols) -->
    <div class="md:col-span-8 flex flex-col gap-stack-lg">

      <!-- Featured Story -->
      <?php
      $featured = new WP_Query( array(
        'category_name'  => 'newsletter',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
      ) );
      if ( $featured->have_posts() ) : $featured->the_post();
      ?>
      <article class="bg-surface-container-lowest border border-outline-variant p-stack-md rounded flex flex-col gap-stack-sm">
        <span class="font-label-sm text-label-sm text-secondary tracking-widest uppercase inline-block">Featured Story</span>
        <h2 class="font-headline-lg text-headline-lg text-primary">
          <?php the_title(); ?>
        </h2>
        <div class="w-full h-[400px] bg-surface-container overflow-hidden rounded">
          <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'sui-news-thumb', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 hover:scale-105', 'loading' => 'lazy' ) ); ?>
          <?php else : ?>
            <img class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                 src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=900&q=80"
                 alt="Corporate meeting — quarterly review" loading="lazy">
          <?php endif; ?>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant mt-stack-sm">
          <?php echo esc_html( wp_trim_words( get_the_excerpt(), 45 ) ); ?>
        </p>
        <a class="font-label-md text-label-md text-primary underline decoration-outline hover:decoration-secondary transition-colors inline-flex items-center gap-2 mt-2 w-max"
           href="<?php the_permalink(); ?>">
          Read Full Report
          <span class="material-symbols-outlined text-sm" aria-hidden="true">arrow_forward</span>
        </a>
      </article>
      <?php wp_reset_postdata(); else : ?>
      <article class="bg-surface-container-lowest border border-outline-variant p-stack-md rounded flex flex-col gap-stack-sm">
        <span class="font-label-sm text-label-sm text-secondary tracking-widest uppercase inline-block">Featured Story</span>
        <h2 class="font-headline-lg text-headline-lg text-primary">A Quarter of Disciplined Growth</h2>
        <div class="w-full h-[400px] bg-surface-container overflow-hidden rounded">
          <img class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
               src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=900&q=80"
               alt="Corporate meeting — quarterly review" loading="lazy">
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant mt-stack-sm">
          Publish a post in the &ldquo;newsletter&rdquo; category to feature it here as the quarterly headline story.
        </p>
      </article>
      <?php endif; ?>

      <!-- Regional Governance News Grid -->
      <div>
        <h3 class="font-headline-md text-headline-md text-primary mb-stack-md border-b border-outline-variant pb-2">
          Regional Governance News
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter">
          <?php
          $gov_news = new WP_Query( array(
            'category_name'  => 'governance-news',
            'posts_per_page' => 2,
            'post_status'    => 'publish',
          ) );
          if ( $gov_news->have_posts() ) :
            while ( $gov_news->have_posts() ) : $gov_news->the_post(); ?>
            <article class="bg-surface-container-lowest border border-outline-variant p-stack-sm rounded">
              <span class="font-label-sm text-label-sm text-on-surface-variant block mb-2">
                <?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
              </span>
              <h4 class="font-headline-md text-headline-md text-primary mb-2">
                <?php the_title(); ?>
              </h4>
              <p class="font-body-md text-body-md text-on-surface-variant text-sm mb-4">
                <?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
              </p>
              <a class="font-label-md text-label-md text-secondary hover:text-primary transition-colors"
                 href="<?php the_permalink(); ?>">Details &rarr;</a>
            </article>
            <?php endwhile; wp_reset_postdata();
          else :
            for ( $g = 0; $g < 2; $g++ ) : ?>
            <article class="bg-surface-container-lowest border border-outline-variant p-stack-sm rounded">
              <span class="font-label-sm text-label-sm text-on-surface-variant block mb-2"><?php echo esc_html( wp_date( 'F j, Y' ) ); ?></span>
              <h4 class="font-headline-md text-headline-md text-primary mb-2">Governance update headline</h4>
              <p class="font-body-md text-body-md text-on-surface-variant text-sm mb-4">Assign posts to the &ldquo;governance-news&rdquo; category to populate this column.</p>
              <a class="font-label-md text-label-md text-secondary hover:text-primary transition-colors" href="#">Details &rarr;</a>
            </article>
            <?php endfor;
          endif; ?>
        </div>
      </div>
    </div>

    <!-- Right col: Sidebar (4 cols) -->
    <aside class="md:col-span-4 flex flex-col gap-stack-lg">

      <!-- From the Boardroom -->
      <div class="bg-surface-container-low border border-outline-variant p-stack-md rounded">
        <h3 class="font-headline-md text-headline-md text-primary mb-stack-sm">From the Boardroom</h3>
        <div class="mb-4">
          <?php
          $boardroom_photo = sui_get_field( 'boardroom_photo', 'option' );
          if ( $boardroom_photo ) {
            $bsrc = is_array( $boardroom_photo ) ? $boardroom_photo['url'] : $boardroom_photo;
            echo '<img class="w-full h-48 object-cover rounded" src="' . esc_url( $bsrc ) . '" alt="Executive portrait" loading="lazy">';
          } else {
            echo '<img class="w-full h-48 object-cover rounded"
                       src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=600&q=80"
                       alt="Executive portrait — office corridor" loading="lazy">';
          }
          ?>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant mb-4 italic">
          &ldquo;<?php echo esc_html( sui_get_field( 'boardroom_quote', 'option', 'As we navigate the complexities of this quarter, our focus remains steadfast on regulatory excellence and community trust. The decisions we make today lay the foundation for a resilient tomorrow.' ) ); ?>&rdquo;
        </p>
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest">
          &mdash; <?php echo esc_html( sui_get_field( 'boardroom_attribution', 'option', 'The Executive Committee' ) ); ?>
        </p>
      </div>

      <!-- Corporate Branding Card -->
      <div class="bg-primary-container text-on-primary dark:text-on-surface p-stack-md rounded flex flex-col items-center text-center justify-center min-h-[300px]">
        <img alt="Sahtu United Incorporated logo"
             class="w-40 mb-stack-md rounded-full"
             src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.webp' ); ?>"
             loading="lazy">
        <h4 class="font-headline-md text-headline-md font-semibold mb-2">Institutional Integrity</h4>
        <p class="font-body-md text-body-md text-on-primary-container text-sm">
          <?php echo esc_html( sui_get_field( 'brand_tagline', 'option', 'Committed to transparent governance and sustainable enterprise since 1984.' ) ); ?>
        </p>
      </div>

      <!-- Archived Reports -->
      <div class="bg-surface-container-lowest border border-outline-variant p-stack-md rounded">
        <h3 class="font-headline-md text-headline-md text-primary mb-stack-sm text-lg">Archived Reports</h3>
        <ul class="flex flex-col">
          <?php
          $reports = sui_get_field( 'archived_reports', 'option' );
          if ( $reports && is_array( $reports ) ) {
            foreach ( $reports as $r ) {
              $label = esc_html( $r['report_label'] ?? '' );
              $file  = esc_url( $r['report_file'] ?? '#' );
              echo '<li class="border-b border-outline-variant/30 py-2">
                      <a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary flex items-center justify-between" href="' . $file . '" target="_blank" rel="noopener">
                        ' . $label . '
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">download</span>
                      </a>
                    </li>';
            }
          } else {
            foreach ( array( 'Q2 2024 Report', 'Q1 2024 Report', '2023 Annual Summary' ) as $label ) {
              echo '<li class="border-b border-outline-variant/30 py-2">
                      <a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary flex items-center justify-between" href="#">
                        ' . esc_html( $label ) . '
                        <span class="material-symbols-outlined text-sm" aria-hidden="true">download</span>
                      </a>
                    </li>';
            }
          }
          ?>
        </ul>
      </div>

    </aside>
  </div>
</div>

<?php get_footer(); ?>
