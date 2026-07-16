<?php
/**
 * Header template — output on every page via get_header().
 *
 * @package Sahtu_Institutional
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="light">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-background text-on-background font-body-md text-body-md antialiased selection:bg-secondary selection:text-on-secondary' ); ?>>
<?php wp_body_open(); ?>

<!-- NAV — exact match to approved design -->
<nav class="w-full border-b border-outline-variant bg-surface dark:bg-surface-container-low relative z-50 sticky top-0">
  <div class="flex justify-between items-center max-w-max-width mx-auto px-margin-mobile md:px-margin-desktop py-6">

    <!-- Brand: logo image + company name -->
    <a class="font-headline-md text-headline-md text-primary dark:text-on-surface uppercase tracking-tight flex items-center gap-3" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <?php
      if ( has_custom_logo() ) {
        // WordPress custom logo (Appearance → Customize → Site Identity).
        the_custom_logo();
      } else {
        // Fallback: bundled theme logo.
        $logo = get_template_directory_uri() . '/assets/images/logo.webp';
        echo '<img src="' . esc_url( $logo ) . '" alt="Sahtu United Incorporated" class="sui-nav-logo-img" width="44" height="44">';
      }
      ?>
      <span class="hidden md:inline">Sahtu United Incorporated</span>
      <span class="md:hidden">SUI</span>
    </a>

    <!-- Desktop nav links -->
    <div class="hidden md:flex items-center gap-8">
      <?php
      if ( has_nav_menu( 'primary' ) ) {
        wp_nav_menu( array(
          'theme_location' => 'primary',
          'container'      => false,
          'fallback_cb'    => false,
          'items_wrap'     => '%3$s',
          'walker'         => new SUI_Nav_Walker(),
        ) );
      } else {
        $links = array(
          home_url( '/' )              => 'Home',
          home_url( '/about' )         => 'About Us',
          home_url( '/meet-our-team' ) => 'Meet Our Team',
          home_url( '/newsletter' )    => 'Newsletter',
        );
        foreach ( $links as $url => $label ) {
          echo '<a class="text-on-surface-variant dark:text-on-surface-variant font-label-md text-label-md hover:text-secondary dark:hover:text-secondary-fixed-dim transition-all duration-300 cursor-pointer active:opacity-70" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
        }
      }
      ?>
    </div>

    <!-- CTA + mobile hamburger -->
    <div class="flex items-center gap-4">
      <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact' ) ) ); ?>"
         class="hidden lg:flex px-6 py-3 bg-secondary text-on-secondary rounded font-label-md text-label-md hover:bg-on-secondary-container transition-colors items-center gap-2">
        Contact Us
        <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
      </a>
      <button id="sui-hamburger" class="md:hidden text-primary p-2" aria-label="Open navigation menu" aria-expanded="false" aria-controls="sui-mobile-menu">
        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
      </button>
    </div>
  </div>

  <!-- Mobile menu -->
  <div id="sui-mobile-menu" class="hidden md:hidden border-t border-outline-variant bg-surface">
    <div class="flex flex-col px-margin-mobile py-4 gap-1">
      <?php
      if ( has_nav_menu( 'primary' ) ) {
        wp_nav_menu( array(
          'theme_location' => 'primary',
          'container'      => false,
          'fallback_cb'    => false,
          'items_wrap'     => '%3$s',
          'walker'         => new SUI_Mobile_Nav_Walker(),
        ) );
      } else {
        $links = array(
          home_url( '/' )              => 'Home',
          home_url( '/about' )         => 'About Us',
          home_url( '/meet-our-team' ) => 'Meet Our Team',
          home_url( '/newsletter' )    => 'Newsletter',
        );
        foreach ( $links as $url => $label ) {
          echo '<a class="text-on-surface-variant font-label-md text-label-md py-3 border-b border-outline-variant block" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
        }
      }
      ?>
      <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact' ) ) ); ?>"
         class="mt-3 px-6 py-3 bg-secondary text-on-secondary rounded font-label-md text-label-md text-center">
        Contact Us
      </a>
    </div>
  </div>
</nav>

<main class="site-main">
