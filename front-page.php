<?php
/**
 * Template Name: Home Page
 * The front page template. Content renders inside the <main class="site-main">
 * opened by header.php and closed by footer.php.
 *
 * @package Sahtu_Institutional
 */
get_header();
?>

<!-- ─── HERO SECTION ─── -->
<section class="relative w-full min-h-[85vh] flex items-center bg-surface-container-low border-b border-outline-variant overflow-hidden">
  <div class="max-w-max-width mx-auto px-margin-mobile md:px-margin-desktop py-20 w-full grid grid-cols-1 lg:grid-cols-12 gap-gutter relative z-10">

    <!-- Left: Text + CTAs -->
    <div class="lg:col-span-6 flex flex-col justify-center space-y-8 z-20">
      <div class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container border border-outline-variant rounded-full w-max">
        <span class="w-2 h-2 rounded-full bg-secondary"></span>
        <span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-xs">
          <?php echo esc_html( sui_get_field( 'hero_badge_text', false, 'Norman Wells, Northwest Territories' ) ); ?>
        </span>
      </div>
      <h1 class="font-display-lg-mobile text-display-lg-mobile md:font-display-lg md:text-display-lg text-primary max-w-2xl leading-tight">
        <?php echo esc_html( sui_get_field( 'hero_title', false, 'Sahtu-owned. Built for work in the Sahtu.' ) ); ?>
      </h1>
      <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl">
        <?php echo esc_html( sui_get_field( 'hero_subtext', false, 'Sahtu United Incorporated is owned by four beneficiary corporations of the Sahtu Dene and Metis Comprehensive Land Claim Agreement. We form joint ventures to bid on and carry out operations, reclamation, closure and remediation work in the Proven Area.' ) ); ?>
      </p>
      <div class="flex flex-col sm:flex-row gap-4 pt-4">
        <a href="<?php echo esc_url( sui_get_field( 'hero_btn1_link', false, sui_page_url( 'contact' ) ) ); ?>"
           class="px-8 py-4 bg-secondary text-on-secondary rounded font-label-md text-label-md hover:bg-on-secondary-container transition-colors text-center">
          <?php echo esc_html( sui_get_field( 'hero_btn1_label', false, 'Partner with Us' ) ); ?>
        </a>
        <a href="<?php echo esc_url( sui_get_field( 'hero_btn2_link', false, sui_page_url( 'about' ) ) ); ?>"
           class="px-8 py-4 bg-transparent text-primary border border-primary rounded font-label-md text-label-md hover:bg-surface-container-highest transition-colors text-center">
          <?php echo esc_html( sui_get_field( 'hero_btn2_label', false, 'About Our Ownership' ) ); ?>
        </a>
      </div>
    </div>

    <!-- Right: Logo -->
    <div class="lg:col-span-6 relative mt-12 lg:mt-0 flex items-center justify-center lg:justify-end">
      <?php
      $hero_img = sui_get_field( 'hero_image', false );
      if ( $hero_img ) {
        $src = is_array( $hero_img ) ? $hero_img['url'] : $hero_img;
        $alt = is_array( $hero_img ) ? $hero_img['alt'] : 'Sahtu United Incorporated';
        echo '<img class="w-full max-w-md lg:max-w-xl h-auto object-contain" src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy">';
      } else {
        echo '<img class="w-full max-w-md lg:max-w-xl h-auto object-contain"
                   src="' . esc_url( get_template_directory_uri() . '/assets/images/logo.webp' ) . '"
                   alt="Sahtu United Incorporated" loading="eager" fetchpriority="high">';
      }
      ?>
    </div>
  </div>
  <!-- Grid background overlay -->
  <div class="absolute inset-0 z-0 pointer-events-none opacity-5"
       style="background-image: linear-gradient(to right, #000 1px, transparent 1px), linear-gradient(to bottom, #000 1px, transparent 1px); background-size: 64px 64px;"></div>
</section>

<!-- ─── BENTO GRID: Institutional Excellence ─── -->
<section class="w-full bg-surface py-24 border-b border-outline-variant">
  <div class="max-w-max-width mx-auto px-margin-mobile md:px-margin-desktop">
    <div class="mb-16 flex flex-col md:flex-row md:items-end justify-between gap-8 border-b border-outline-variant pb-8">
      <div class="max-w-2xl">
        <h2 class="font-headline-lg text-headline-lg text-primary mb-4">How We Work</h2>
        <p class="font-body-lg text-body-lg text-on-surface-variant">Sahtu-owned, partnership-delivered. Our structure puts regional ownership behind every contract we take on.</p>
      </div>
      <a href="<?php echo esc_url( sui_page_url( 'about' ) ); ?>" class="group flex items-center gap-2 font-label-md text-label-md text-secondary hover:text-primary transition-colors w-max">
        About Sahtu United
        <span class="material-symbols-outlined transition-transform group-hover:translate-x-1" aria-hidden="true">arrow_right_alt</span>
      </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">

      <!-- Card 1: Governance (col-span-2) -->
      <div class="md:col-span-2 bg-surface-container-low border border-outline-variant p-8 md:p-12 hover:bg-surface-container transition-colors group cursor-pointer relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:opacity-20 transition-opacity">
          <span class="material-symbols-outlined text-[120px]" aria-hidden="true">gavel</span>
        </div>
        <div class="relative z-10 flex flex-col h-full justify-between min-h-[240px]">
          <span class="font-label-md text-label-md text-secondary uppercase tracking-widest mb-8 block">01 / Ownership</span>
          <div>
            <h3 class="font-headline-md text-headline-md text-primary mb-4">Owned by four beneficiary corporations</h3>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-md">Techiq Ltd., Fort Good Hope Metis Development Corporation, Mackay Range Development Corporation and Fort Norman Metis Development Corporation together represent roughly 60% of the beneficiaries in the region. Each appoints one director to our Board.</p>
          </div>
        </div>
      </div>

      <!-- Card 2: Economy -->
      <div class="md:col-span-1 bg-surface-container-low border border-outline-variant p-8 hover:bg-surface-container transition-colors group cursor-pointer">
        <div class="flex flex-col h-full justify-between min-h-[240px]">
          <span class="font-label-md text-label-md text-secondary uppercase tracking-widest mb-8 block">02 / Partnerships</span>
          <div>
            <span class="material-symbols-outlined text-primary text-4xl mb-6" aria-hidden="true">trending_up</span>
            <h3 class="font-headline-md text-headline-md text-primary mb-2">Joint Ventures</h3>
            <p class="font-body-md text-body-md text-on-surface-variant">Three active agreements &mdash; with Parsons, Waterline and Northridge Contracting &mdash; pairing regional ownership with proven contracting capacity.</p>
          </div>
        </div>
      </div>

      <!-- Card 3: Legacy -->
      <div class="md:col-span-1 bg-surface-container-low border border-outline-variant p-8 hover:bg-surface-container transition-colors group cursor-pointer">
        <div class="flex flex-col h-full justify-between min-h-[240px]">
          <span class="font-label-md text-label-md text-secondary uppercase tracking-widest mb-8 block">03 / Scope</span>
          <div>
            <span class="material-symbols-outlined text-primary text-4xl mb-6" aria-hidden="true">spa</span>
            <h3 class="font-headline-md text-headline-md text-primary mb-2">Reclamation &amp; Remediation</h3>
            <p class="font-body-md text-body-md text-on-surface-variant">Ongoing operations, progressive reclamation, closure and remediation arising from Imperial Oil Resources N.W.T. activity in the Proven Area.</p>
          </div>
        </div>
      </div>

      <!-- Card 4: Community (col-span-2, inverted with background image) -->
      <div class="md:col-span-2 relative bg-primary dark:bg-surface-container-lowest text-on-primary dark:text-on-surface p-8 md:p-12 overflow-hidden border border-primary dark:border-outline-variant group cursor-pointer">
        <div class="absolute inset-0 z-0">
          <?php
          // Resolution order: ACF field -> a real photograph dropped into the
          // theme at assets/images/sahtu-region.{jpg,webp} -> remote stand-in.
          $community_img = sui_get_field( 'bento_community_image', false );
          $community_src = '';
          if ( $community_img ) {
            $community_src = is_array( $community_img ) ? $community_img['url'] : $community_img;
          } else {
            foreach ( array( 'sahtu-region.webp', 'sahtu-region.jpg' ) as $candidate ) {
              if ( file_exists( get_template_directory() . '/assets/images/' . $candidate ) ) {
                $community_src = get_template_directory_uri() . '/assets/images/' . $candidate;
                break;
              }
            }
          }
          if ( ! $community_src ) {
            $community_src = 'https://images.unsplash.com/photo-1486325212027-8081e485255e?w=1200&q=80';
          }
          ?>
          <img class="w-full h-full object-cover opacity-30 mix-blend-luminosity"
               src="<?php echo esc_url( $community_src ); ?>"
               alt="The Sahtu region, Northwest Territories"
               loading="lazy">
          <div class="absolute inset-0 bg-gradient-to-t from-primary via-primary/85 to-primary/40 dark:from-surface-container-lowest dark:via-surface-container-lowest/85 dark:to-surface-container-lowest/40"></div>
        </div>
        <div class="relative z-10 flex flex-col h-full justify-between min-h-[240px]">
          <span class="font-label-md text-label-md text-secondary-fixed dark:text-secondary uppercase tracking-widest mb-8 block">04 / Region</span>
          <div>
            <h3 class="font-headline-md text-headline-md text-on-primary dark:text-on-surface mb-4">The Sahtu Settlement Lands</h3>
            <p class="font-body-md text-body-md text-primary-fixed-dim dark:text-on-surface-variant max-w-md mb-6">The 1993 Sahtu Dene and Metis Comprehensive Land Claim Agreement provides title to 41,437 square kilometres in the Northwest Territories, including 1,813 square kilometres of subsurface rights.</p>
            <a href="<?php echo esc_url( sui_page_url( 'about' ) ); ?>" class="font-label-md text-label-md text-on-primary dark:text-on-surface border-b border-on-primary dark:border-on-surface pb-1 hover:text-secondary-fixed hover:border-secondary-fixed transition-colors inline-block w-max">
              Read Our Background
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ─── STATS BAR ─── -->
<section class="w-full bg-surface-container-lowest py-24 border-b border-outline-variant">
  <div class="max-w-max-width mx-auto px-margin-mobile md:px-margin-desktop">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-12 lg:gap-gutter divide-y lg:divide-y-0 lg:divide-x divide-outline-variant">
      <?php
      $stats = array(
        array( 'number' => '2018',  'label' => 'Incorporated',      'desc' => 'Registered in January 2018 as 507244 N.W.T. Inc.; renamed Sahtu United Incorporated in September 2023.' ),
        array( 'number' => '4',      'label' => 'Owner Corporations','desc' => 'Four of the seven beneficiary corporations of the Sahtu land claim hold Sahtu United as partners.' ),
        array( 'number' => '~60%',   'label' => 'Beneficiaries',     'desc' => 'Share of beneficiaries in the region represented through our four shareholder corporations.' ),
        array( 'number' => '3',      'label' => 'Joint Ventures',    'desc' => 'Active agreements with Parsons Inc., Waterline and Northridge Contracting Ltd.' ),
      );
      // Override with ACF options when available.
      for ( $i = 0; $i < 4; $i++ ) {
        $n = $i + 1;
        $stats[ $i ]['number'] = sui_get_field( 'stat_' . $n . '_number', 'option', $stats[ $i ]['number'] );
        $stats[ $i ]['label']  = sui_get_field( 'stat_' . $n . '_label',  'option', $stats[ $i ]['label'] );
        $stats[ $i ]['desc']   = sui_get_field( 'stat_' . $n . '_desc',   'option', $stats[ $i ]['desc'] );
      }
      $padding_classes = array( 'lg:pr-8', 'lg:px-8', 'lg:px-8', 'lg:pl-8' );
      foreach ( $stats as $idx => $s ) :
      ?>
      <div class="py-6 lg:py-0 <?php echo esc_attr( $padding_classes[ $idx ] ); ?> flex flex-col">
        <span class="font-display-lg text-display-lg text-secondary mb-2 block"><?php echo esc_html( $s['number'] ); ?></span>
        <h4 class="font-headline-md text-headline-md text-primary mb-2"><?php echo esc_html( $s['label'] ); ?></h4>
        <p class="font-body-md text-body-md text-on-surface-variant"><?php echo esc_html( $s['desc'] ); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ─── NEWS FEED: Official Communiqués ─── -->
<section class="w-full bg-surface py-24">
  <div class="max-w-max-width mx-auto px-margin-mobile md:px-margin-desktop">
    <div class="flex items-center justify-between mb-16 border-b-2 border-primary pb-4">
      <h2 class="font-headline-lg text-headline-lg text-primary uppercase tracking-tight">Official Communiqués</h2>
      <a class="font-label-md text-label-md text-secondary hover:underline underline-offset-4"
         href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ); ?>">View Archives</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-12 gap-12">

      <?php
      // Featured article — most recent from the 'communiques' category.
      $featured_query = new WP_Query( array(
        'category_name'  => 'communiques',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
      ) );
      if ( $featured_query->have_posts() ) : $featured_query->the_post();
      ?>
      <article class="md:col-span-8 group cursor-pointer">
        <a href="<?php the_permalink(); ?>">
          <div class="w-full h-80 mb-6 border border-outline-variant overflow-hidden">
            <?php if ( has_post_thumbnail() ) : ?>
              <?php the_post_thumbnail( 'sui-news-thumb', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out', 'loading' => 'lazy' ) ); ?>
            <?php else : ?>
              <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out"
                   src="https://images.unsplash.com/photo-1560523159-4a9692d222ef?w=900&q=80"
                   alt="Board meeting — quarterly financial review" loading="lazy">
            <?php endif; ?>
          </div>
          <div class="flex items-center gap-4 mb-4">
            <span class="px-2 py-1 bg-surface-container-low border border-outline-variant font-label-md text-caption text-primary uppercase">
              <?php the_category( ', ' ); ?>
            </span>
            <time class="font-caption text-caption text-on-surface-variant" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
              <?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
            </time>
          </div>
          <h3 class="font-headline-lg text-headline-lg text-primary mb-4 group-hover:text-secondary transition-colors leading-tight">
            <?php the_title(); ?>
          </h3>
          <p class="font-body-lg text-body-lg text-on-surface-variant mb-6">
            <?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?>
          </p>
          <span class="font-label-md text-label-md text-primary border-b border-primary pb-1 group-hover:border-secondary transition-colors inline-block">
            Read Full Statement
          </span>
        </a>
      </article>
      <?php wp_reset_postdata(); endif; ?>

      <!-- Secondary feed — next 3 posts -->
      <div class="md:col-span-4 flex flex-col gap-8">
        <?php
        $secondary_query = new WP_Query( array(
          'category_name'  => 'communiques',
          'posts_per_page' => 3,
          'offset'         => 1,
          'post_status'    => 'publish',
        ) );
        $divider_classes = array( 'border-b border-outline-variant pb-8', 'border-b border-outline-variant pb-8', '' );
        $i = 0;
        while ( $secondary_query->have_posts() ) : $secondary_query->the_post();
          $cats     = get_the_category();
          $cat_name = $cats ? $cats[0]->name : 'News';
        ?>
        <article class="<?php echo esc_attr( $divider_classes[ $i ] ); ?> group cursor-pointer">
          <a href="<?php the_permalink(); ?>">
            <div class="flex items-center gap-4 mb-3">
              <span class="font-label-md text-caption text-secondary uppercase tracking-wider"><?php echo esc_html( $cat_name ); ?></span>
              <time class="font-caption text-caption text-on-surface-variant" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                <?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
              </time>
            </div>
            <h4 class="font-headline-md text-headline-md text-primary mb-2 group-hover:text-secondary transition-colors">
              <?php the_title(); ?>
            </h4>
            <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2">
              <?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
            </p>
          </a>
        </article>
        <?php $i++; endwhile; wp_reset_postdata(); ?>
      </div>

    </div>
  </div>
</section>

<?php get_footer(); ?>
