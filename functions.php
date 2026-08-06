<?php
/**
 * Sahtu Institutional — theme functions.
 *
 * @package Sahtu_Institutional
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SUI_VERSION', '1.2.0' );

/* A) Theme support --------------------------------------------------------- */
function sui_setup() {
    load_theme_textdomain( 'sahtu-institutional', get_template_directory() . '/languages' );

    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 60,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'automatic-feed-links' );

    register_nav_menus( array(
        'primary' => __( 'Primary Navigation', 'sahtu-institutional' ),
        'footer'  => __( 'Footer Navigation', 'sahtu-institutional' ),
    ) );

    add_image_size( 'sui-team-photo', 300, 300, true );
    add_image_size( 'sui-board-photo', 400, 300, true );
    add_image_size( 'sui-hero', 1200, 800, true );
    add_image_size( 'sui-news-thumb', 800, 500, true );
}
add_action( 'after_setup_theme', 'sui_setup' );

/* B) Enqueue styles and scripts -------------------------------------------- */
function sui_enqueue_assets() {
    $dir = get_template_directory_uri();
    $ver = SUI_VERSION;

    // ── Google Fonts ──
    wp_enqueue_style(
        'sui-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap',
        array(),
        null
    );

    // ── Material Symbols ──
    wp_enqueue_style(
        'sui-material-symbols',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap',
        array(),
        null
    );

    // ── Tailwind CSS CDN (must load in <head>) ──
    wp_enqueue_script(
        'tailwindcss',
        'https://cdn.tailwindcss.com?plugins=forms,container-queries',
        array(),
        null,
        false
    );

    // ── Tailwind config (inline, loads right after the CDN script) ──
    wp_register_script( 'sui-tailwind-config', false, array( 'tailwindcss' ), null, false );
    wp_enqueue_script( 'sui-tailwind-config' );
    wp_add_inline_script( 'sui-tailwind-config', sui_tailwind_config() );

    // ── Theme JS ──
    wp_enqueue_script( 'sui-nav',  $dir . '/assets/js/nav.js',  array(), $ver, true );
    wp_enqueue_script( 'sui-main', $dir . '/assets/js/main.js', array(), $ver, true );

    // ── Custom overrides (sticky footer, logo sizing, lazy-load) ──
    wp_enqueue_style( 'sui-custom', $dir . '/assets/css/custom.css', array( 'sui-google-fonts' ), $ver );

    // ── Legacy design system ──
    // Kept so templates not yet converted to Tailwind (About, Team, Contact,
    // single, archive, 404, search) retain their styling. Home and Newsletter
    // are fully Tailwind and do not depend on these files.
    wp_enqueue_style( 'sui-tokens', $dir . '/assets/css/tokens.css', array(), $ver );
    wp_enqueue_style( 'sui-base',   $dir . '/assets/css/base.css',   array( 'sui-tokens' ), $ver );
    // Match both the assigned template and the slug: WordPress auto-selects
    // page-{slug}.php for a matching slug without setting the template meta,
    // and is_page_template() is false in that case.
    if ( is_page_template( 'page-about.php' ) || is_page( 'about' ) ) {
        wp_enqueue_style( 'sui-about', $dir . '/assets/css/about.css', array( 'sui-base' ), $ver );
    }
    if ( is_page_template( 'page-team.php' ) || is_page( 'meet-our-team' ) || is_singular( 'sui_team_member' ) ) {
        wp_enqueue_style( 'sui-team', $dir . '/assets/css/team.css', array( 'sui-base' ), $ver );
    }
    if ( is_page_template( 'page-contact.php' ) || is_page( 'contact' ) ) {
        wp_enqueue_style( 'sui-contact', $dir . '/assets/css/contact.css', array( 'sui-base' ), $ver );
    }
    if ( is_page_template( 'page-privacy-policy.php' ) || is_page( 'privacy-policy' )
      || is_page_template( 'page-terms-of-service.php' ) || is_page( 'terms-of-service' ) ) {
        wp_enqueue_style( 'sui-legal', $dir . '/assets/css/legal.css', array( 'sui-base' ), $ver );
    }
}
add_action( 'wp_enqueue_scripts', 'sui_enqueue_assets' );

/* B2) Tailwind config as a PHP string (keeps the inline config CSP-friendly). */
function sui_tailwind_config() {
    return '
tailwind.config = {
  darkMode: "media",
  theme: {
    extend: {
      // Colors reference CSS custom properties (RGB channels) defined in
      // custom.css. They flip automatically with prefers-color-scheme, so the
      // whole site is theme-aware without dark: variants on every element.
      colors: {
        "on-secondary-container": "rgb(var(--m3-on-secondary-container) / <alpha-value>)",
        "surface-tint": "rgb(var(--m3-surface-tint) / <alpha-value>)",
        "on-secondary": "rgb(var(--m3-on-secondary) / <alpha-value>)",
        "on-surface-variant": "rgb(var(--m3-on-surface-variant) / <alpha-value>)",
        "secondary-fixed-dim": "rgb(var(--m3-secondary-fixed-dim) / <alpha-value>)",
        "on-surface": "rgb(var(--m3-on-surface) / <alpha-value>)",
        "on-secondary-fixed": "rgb(var(--m3-on-secondary-fixed) / <alpha-value>)",
        "secondary-fixed": "rgb(var(--m3-secondary-fixed) / <alpha-value>)",
        "on-error": "rgb(var(--m3-on-error) / <alpha-value>)",
        "surface-bright": "rgb(var(--m3-surface-bright) / <alpha-value>)",
        "on-tertiary": "rgb(var(--m3-on-tertiary) / <alpha-value>)",
        "secondary": "rgb(var(--m3-secondary) / <alpha-value>)",
        "on-tertiary-fixed": "rgb(var(--m3-on-tertiary-fixed) / <alpha-value>)",
        "primary-fixed-dim": "rgb(var(--m3-primary-fixed-dim) / <alpha-value>)",
        "primary": "rgb(var(--m3-primary) / <alpha-value>)",
        "secondary-container": "rgb(var(--m3-secondary-container) / <alpha-value>)",
        "outline": "rgb(var(--m3-outline) / <alpha-value>)",
        "on-primary-fixed-variant": "rgb(var(--m3-on-primary-fixed-variant) / <alpha-value>)",
        "tertiary-fixed": "rgb(var(--m3-tertiary-fixed) / <alpha-value>)",
        "on-secondary-fixed-variant": "rgb(var(--m3-on-secondary-fixed-variant) / <alpha-value>)",
        "surface-container-highest": "rgb(var(--m3-surface-container-highest) / <alpha-value>)",
        "primary-container": "rgb(var(--m3-primary-container) / <alpha-value>)",
        "inverse-surface": "rgb(var(--m3-inverse-surface) / <alpha-value>)",
        "on-primary-container": "rgb(var(--m3-on-primary-container) / <alpha-value>)",
        "outline-variant": "rgb(var(--m3-outline-variant) / <alpha-value>)",
        "tertiary-container": "rgb(var(--m3-tertiary-container) / <alpha-value>)",
        "inverse-primary": "rgb(var(--m3-inverse-primary) / <alpha-value>)",
        "inverse-on-surface": "rgb(var(--m3-inverse-on-surface) / <alpha-value>)",
        "on-background": "rgb(var(--m3-on-background) / <alpha-value>)",
        "on-primary": "rgb(var(--m3-on-primary) / <alpha-value>)",
        "error": "rgb(var(--m3-error) / <alpha-value>)",
        "on-primary-fixed": "rgb(var(--m3-on-primary-fixed) / <alpha-value>)",
        "surface-container": "rgb(var(--m3-surface-container) / <alpha-value>)",
        "surface-container-low": "rgb(var(--m3-surface-container-low) / <alpha-value>)",
        "on-tertiary-container": "rgb(var(--m3-on-tertiary-container) / <alpha-value>)",
        "error-container": "rgb(var(--m3-error-container) / <alpha-value>)",
        "tertiary": "rgb(var(--m3-tertiary) / <alpha-value>)",
        "surface-container-lowest": "rgb(var(--m3-surface-container-lowest) / <alpha-value>)",
        "on-error-container": "rgb(var(--m3-on-error-container) / <alpha-value>)",
        "on-tertiary-fixed-variant": "rgb(var(--m3-on-tertiary-fixed-variant) / <alpha-value>)",
        "surface-variant": "rgb(var(--m3-surface-variant) / <alpha-value>)",
        "background": "rgb(var(--m3-background) / <alpha-value>)",
        "surface": "rgb(var(--m3-surface) / <alpha-value>)",
        "surface-dim": "rgb(var(--m3-surface-dim) / <alpha-value>)",
        "tertiary-fixed-dim": "rgb(var(--m3-tertiary-fixed-dim) / <alpha-value>)",
        "surface-container-high": "rgb(var(--m3-surface-container-high) / <alpha-value>)",
        "primary-fixed": "rgb(var(--m3-primary-fixed) / <alpha-value>)",
        "on-primary-container-newsletter": "rgb(var(--m3-on-primary-container-newsletter) / <alpha-value>)",
        "surface-container-newsletter": "rgb(var(--m3-surface-container-newsletter) / <alpha-value>)",
        "secondary-newsletter": "rgb(var(--m3-secondary-newsletter) / <alpha-value>)",
        "secondary-fixed-dim-newsletter": "rgb(var(--m3-secondary-fixed-dim-newsletter) / <alpha-value>)",
        "primary-container-newsletter": "rgb(var(--m3-primary-container-newsletter) / <alpha-value>)",
        "on-primary-newsletter": "rgb(var(--m3-on-primary-newsletter) / <alpha-value>)"
      },
      borderRadius: {
        DEFAULT: "0.125rem",
        lg: "0.25rem",
        xl: "0.5rem",
        full: "0.75rem"
      },
      spacing: {
        "unit": "4px",
        "max-width": "1280px",
        "gutter": "24px",
        "margin-desktop": "64px",
        "margin-mobile": "20px",
        "stack-md": "24px",
        "stack-sm": "12px",
        "stack-lg": "48px",
        "container-max": "1200px"
      },
      fontFamily: {
        "label-md": ["Inter"],
        "caption": ["Inter"],
        "display-lg": ["\"Source Serif 4\""],
        "body-md": ["Inter"],
        "headline-lg": ["\"Source Serif 4\""],
        "body-lg": ["Inter"],
        "display-lg-mobile": ["\"Source Serif 4\""],
        "headline-md": ["\"Source Serif 4\""],
        "headline-display": ["\"Source Serif 4\""],
        "label-sm": ["Inter"],
        "headline-lg-mobile": ["\"Source Serif 4\""]
      },
      fontSize: {
        "label-md": ["14px", {"lineHeight":"20px","letterSpacing":"0.05em","fontWeight":"600"}],
        "caption": ["12px", {"lineHeight":"16px","fontWeight":"400"}],
        "display-lg": ["48px", {"lineHeight":"56px","letterSpacing":"-0.02em","fontWeight":"700"}],
        "body-md": ["16px", {"lineHeight":"24px","fontWeight":"400"}],
        "headline-lg": ["32px", {"lineHeight":"40px","fontWeight":"600"}],
        "body-lg": ["18px", {"lineHeight":"28px","fontWeight":"400"}],
        "display-lg-mobile": ["36px", {"lineHeight":"44px","letterSpacing":"-0.01em","fontWeight":"700"}],
        "headline-md": ["24px", {"lineHeight":"32px","fontWeight":"600"}],
        "headline-display": ["48px", {"lineHeight":"1.2","letterSpacing":"-0.02em","fontWeight":"700"}],
        "label-sm": ["12px", {"lineHeight":"1.2","fontWeight":"600"}],
        "headline-lg-mobile": ["28px", {"lineHeight":"1.3","fontWeight":"600"}]
      }
    }
  }
};
  ';
}

function sui_defer_scripts( $tag, $handle ) {
    if ( in_array( $handle, array( 'sui-nav', 'sui-main' ), true ) ) {
        return str_replace( ' src', ' defer src', $tag );
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'sui_defer_scripts', 10, 2 );

/* C) One-time site provisioning -------------------------------------------- */
/**
 * Create the pages, front-page assignment, and post categories the templates
 * expect. Runs once (guarded by an option) so a fresh clone of the repo works
 * after simply activating the theme — no manual page creation needed.
 * Existing pages/terms are never overwritten.
 */
function sui_provision_site_content() {
    // Versioned guard: bumping the target below re-runs provisioning once on
    // sites provisioned by an older theme version (every step is idempotent).
    if ( (int) get_option( 'sui_content_provisioned' ) >= 3 ) {
        return;
    }

    $pages = array(
        'home'          => array( 'title' => 'Home',          'template' => '' ),
        'about'         => array( 'title' => 'About Us',      'template' => 'page-about.php' ),
        'meet-our-team' => array( 'title' => 'Meet Our Team', 'template' => 'page-team.php' ),
        'newsletter'    => array( 'title' => 'Newsletter',    'template' => 'page-newsletter.php' ),
        'contact'       => array( 'title' => 'Contact Us',    'template' => 'page-contact.php' ),
        'privacy-policy'   => array( 'title' => 'Privacy Policy', 'template' => 'page-privacy-policy.php' ),
        'terms-of-service' => array( 'title' => 'Terms of Use',   'template' => 'page-terms-of-service.php' ),
    );

    foreach ( $pages as $slug => $p ) {
        $page = get_page_by_path( $slug );
        $id   = $page ? $page->ID : wp_insert_post( array(
            'post_type'   => 'page',
            'post_status' => 'publish',
            'post_title'  => $p['title'],
            'post_name'   => $slug,
        ) );
        if ( ! $id || is_wp_error( $id ) ) {
            continue;
        }
        if ( $p['template'] ) {
            update_post_meta( $id, '_wp_page_template', $p['template'] );
        }
        if ( 'home' === $slug ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', (int) $id );
        }
        // Registering the page with WordPress makes get_privacy_policy_url()
        // resolve, which is what the footer link relies on.
        if ( 'privacy-policy' === $slug ) {
            update_option( 'wp_page_for_privacy_policy', (int) $id );
        }
    }

    $categories = array(
        'communiques'     => 'Communiqués',
        'newsletter'      => 'Newsletter',
        'governance-news' => 'Governance News',
    );
    foreach ( $categories as $slug => $name ) {
        if ( ! term_exists( $slug, 'category' ) ) {
            wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
        }
    }

    // Fresh WordPress installs default to "Plain" permalinks, under which the
    // pretty URLs the theme links to (/about, /meet-our-team, …) all 404.
    // Switch to postname permalinks so every page resolves out of the box.
    if ( ! get_option( 'permalink_structure' ) ) {
        global $wp_rewrite;
        $wp_rewrite->set_permalink_structure( '/%postname%/' );
    }

    // Make CPT permalinks (/team-member/...) resolve without a manual
    // Settings → Permalinks save.
    if ( ! post_type_exists( 'sui_team_member' ) ) {
        sui_register_team_member_cpt();
    }
    flush_rewrite_rules();

    update_option( 'sui_content_provisioned', 3 );
}
// after_switch_theme covers fresh activations; admin_init covers clones where
// the theme is already active (the option guard makes the repeat call a no-op).
add_action( 'after_switch_theme', 'sui_provision_site_content' );
add_action( 'admin_init', 'sui_provision_site_content' );

/**
 * Permalink for a page by slug, with a graceful fallback when the page does
 * not exist yet (get_permalink( null ) would otherwise link to the current
 * post — a subtly wrong URL).
 *
 * @param string $slug     Page path slug.
 * @param string $fallback URL returned when the page is missing; defaults to
 *                         the pretty-permalink guess for that slug.
 */
function sui_page_url( $slug, $fallback = '' ) {
    $page = get_page_by_path( $slug );
    if ( $page && 'publish' === $page->post_status ) {
        return get_permalink( $page );
    }
    return $fallback ? $fallback : home_url( '/' . $slug . '/' );
}

/* D) Custom Post Type: sui_team_member ------------------------------------- */
function sui_register_team_member_cpt() {
    $labels = array(
        'name'          => __( 'Team Members', 'sahtu-institutional' ),
        'singular_name' => __( 'Team Member', 'sahtu-institutional' ),
        'add_new_item'  => __( 'Add New Team Member', 'sahtu-institutional' ),
        'edit_item'     => __( 'Edit Team Member', 'sahtu-institutional' ),
        'search_items'  => __( 'Search Team Members', 'sahtu-institutional' ),
        'not_found'     => __( 'No team members found', 'sahtu-institutional' ),
        'menu_name'     => __( 'Team Members', 'sahtu-institutional' ),
    );

    register_post_type( 'sui_team_member', array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => false,
        'menu_icon'    => 'dashicons-groups',
        'show_in_rest' => true,
        'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
        'rewrite'      => array( 'slug' => 'team-member' ),
        'hierarchical' => false,
    ) );
}
add_action( 'init', 'sui_register_team_member_cpt' );

/* G) Helper: sui_get_field with graceful fallback -------------------------- */
function sui_get_field( $key, $post_id = false, $default = '' ) {
    if ( function_exists( 'get_field' ) ) {
        $val = get_field( $key, $post_id );
        if ( $val !== false && $val !== '' && $val !== null && $val !== array() ) {
            return $val;
        }
    }
    // Fallback to raw post meta when ACF is unavailable (or returned empty) for
    // a real post. Options-page scope ('option') has no post meta, so skip it.
    if ( 'option' !== $post_id ) {
        $pid = $post_id ? $post_id : get_the_ID();
        if ( $pid && is_numeric( $pid ) ) {
            $meta = get_post_meta( (int) $pid, $key, true );
            if ( '' !== $meta && null !== $meta ) {
                return $meta;
            }
        }
    }
    return $default;
}

function sui_get_option( $key, $default = '' ) {
    return sui_get_field( $key, 'option', $default );
}

/* E) ACF Options Page ------------------------------------------------------ */
function sui_register_options_page() {
    if ( function_exists( 'acf_add_options_page' ) ) {
        acf_add_options_page( array(
            'page_title' => __( 'Site Settings', 'sahtu-institutional' ),
            'menu_title' => __( 'Site Settings', 'sahtu-institutional' ),
            'menu_slug'  => 'site-settings',
            'capability' => 'edit_posts',
            'redirect'   => false,
        ) );
    }
}
add_action( 'acf/init', 'sui_register_options_page' );

/* F) ACF Field Groups (registered programmatically) ------------------------ */
require get_template_directory() . '/inc/acf-fields.php';

/* F2) Legal documents (Privacy Policy, Terms of Use) ----------------------- */
require get_template_directory() . '/inc/legal-content.php';
require get_template_directory() . '/inc/legal-template.php';

/* I) Excerpt tuning -------------------------------------------------------- */
add_filter( 'excerpt_length', function () { return 25; } );
add_filter( 'excerpt_more', function () { return '&hellip;'; } );

/* H) Force the public site name used for the title-tag and templates ------- */
add_filter( 'bloginfo', function ( $output, $show ) {
    if ( 'name' === $show ) {
        return 'Sahtu United Incorporated';
    }
    return $output;
}, 10, 2 );

/* Template helpers --------------------------------------------------------- */
/**
 * Output a team member's portrait.
 *
 * Resolution order: ACF "photo" field → WordPress featured image →
 * an initials monogram (see sui_monogram) — never a stock photograph of an
 * unrelated person.
 *
 * @param int    $post_id     Team member post ID.
 * @param string $size        Registered image size for uploaded photos.
 * @param string $seed_prefix Picsum seed prefix (e.g. "sui-exec", "sui-board").
 * @param int    $w           Picsum fallback width.
 * @param int    $h           Picsum fallback height.
 */
function sui_team_photo( $post_id, $size = 'sui-team-photo', $seed_prefix = 'sui-team', $w = 300, $h = 300 ) {
    $photo = sui_get_field( 'photo', $post_id, '' );
    if ( ! empty( $photo ) && is_array( $photo ) && ! empty( $photo['ID'] ) ) {
        echo wp_get_attachment_image( (int) $photo['ID'], $size, false, array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title( $post_id ) ) ) );
        return;
    }
    if ( has_post_thumbnail( $post_id ) ) {
        echo get_the_post_thumbnail( $post_id, $size, array( 'loading' => 'lazy' ) );
        return;
    }
    // No photograph on file — render an on-brand initials monogram rather than
    // a stock photograph of an unrelated person.
    echo sui_monogram( get_the_title( $post_id ), $w, $h ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Initials monogram used wherever a person has no photograph on file.
 *
 * Inline SVG so it scales to any container and picks up the M3 theme tokens
 * (light/dark) without a second asset request.
 *
 * @param string $name Person's full name.
 * @param int    $w    Nominal width (viewBox only; the SVG scales to its box).
 * @param int    $h    Nominal height.
 * @return string SVG markup.
 */
function sui_monogram( $name, $w = 600, $h = 750 ) {
    $clean = trim( wp_strip_all_tags( (string) $name ) );
    $parts = array_values( array_filter( preg_split( '/\s+/', $clean ) ) );

    $initials = '';
    if ( $parts ) {
        $initials .= mb_substr( $parts[0], 0, 1 );
        if ( count( $parts ) > 1 ) {
            $initials .= mb_substr( (string) end( $parts ), 0, 1 );
        }
    }
    $initials = $initials ? mb_strtoupper( $initials ) : '&mdash;';

    $w = max( 1, (int) $w );
    $h = max( 1, (int) $h );
    $size = (int) round( min( $w, $h ) * 0.40 );

    return sprintf(
        '<svg class="sui-monogram" viewBox="0 0 %1$d %2$d" width="%1$d" height="%2$d" role="img" aria-label="%3$s" preserveAspectRatio="xMidYMid slice" focusable="false">'
        . '<rect class="sui-monogram__bg" width="100%%" height="100%%"/>'
        . '<text class="sui-monogram__text" x="50%%" y="50%%" dy=".34em" text-anchor="middle" font-size="%4$d">%5$s</text>'
        . '</svg>',
        $w,
        $h,
        esc_attr( $clean ),
        $size,
        esc_html( $initials )
    );
}

/**
 * Render an <img> from an ACF image field with a hard-coded URL fallback.
 *
 * @param string $field    ACF field key (read via sui_get_field for graceful degrade).
 * @param string $fallback Fallback image URL used when the field is empty.
 * @param string $alt      Alt text (ACF alt wins when present).
 * @param string $class    Optional CSS class.
 * @param int|false $post_id Optional post ID scope.
 * @return string Escaped <img> markup, or empty string when nothing resolves.
 */
function sui_img( $field = '', $fallback = '', $alt = '', $class = '', $post_id = false ) {
    $img = '';

    if ( $field ) {
        $acf = sui_get_field( $field, $post_id, '' );
        if ( ! empty( $acf ) ) {
            $url   = is_array( $acf ) ? ( $acf['url'] ?? '' ) : $acf;
            $alt_t = is_array( $acf ) && ! empty( $acf['alt'] ) ? $acf['alt'] : $alt;
            if ( $url ) {
                $img = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt_t ) . '" class="' . esc_attr( $class ) . '" loading="lazy">';
            }
        }
    }

    if ( ! $img && $fallback ) {
        $img = '<img src="' . esc_url( $fallback ) . '" alt="' . esc_attr( $alt ) . '" class="' . esc_attr( $class ) . '" loading="lazy">';
    }

    return $img;
}

function sui_person_placeholder() {
    echo '<span class="person-placeholder" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 100-10 5 5 0 000 10zm0 2c-5 0-9 2.5-9 6v2h18v-2c0-3.5-4-6-9-6z"/></svg>'
        . '</span>';
}

function sui_query_category( $slug, $count = 3, $offset = 0 ) {
    $args = array(
        'post_type'           => 'post',
        'posts_per_page'      => $count,
        'offset'              => $offset,
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    );
    if ( get_category_by_slug( $slug ) ) {
        $args['category_name'] = $slug;
    }
    return new WP_Query( $args );
}

/* Nav walkers -------------------------------------------------------------- */
/**
 * Desktop primary-nav walker. Emits bare <a> elements with Tailwind classes so
 * the menu matches the approved design (no <ul>/<li> wrappers).
 */
class SUI_Nav_Walker extends Walker_Nav_Menu {
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $is_active    = in_array( 'current-menu-item', (array) $item->classes, true )
            || in_array( 'current_page_item', (array) $item->classes, true );
        $active_class = $is_active
            ? 'text-primary dark:text-secondary-fixed-dim border-b-2 border-secondary pb-1 font-label-md text-label-md cursor-pointer'
            : 'text-on-surface-variant dark:text-on-surface-variant font-label-md text-label-md hover:text-secondary dark:hover:text-secondary-fixed-dim transition-all duration-300 cursor-pointer active:opacity-70';
        $output .= '<a class="' . esc_attr( $active_class ) . '" href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
    }
}

/**
 * Mobile primary-nav walker. Full-width stacked links with Tailwind classes.
 */
class SUI_Mobile_Nav_Walker extends Walker_Nav_Menu {
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $is_active    = in_array( 'current-menu-item', (array) $item->classes, true )
            || in_array( 'current_page_item', (array) $item->classes, true );
        $active_class = $is_active ? 'text-secondary font-semibold' : 'text-on-surface-variant';
        $output .= '<a class="' . esc_attr( $active_class ) . ' font-label-md text-label-md py-3 border-b border-outline-variant block" href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
    }
}

/* Company data ------------------------------------------------------------- *
 * Source of truth: "Sahtu United Website Info" (client-supplied). These arrays
 * back the default rendering of the About, Team and Contact templates so the
 * site is correct straight out of a clone, with no database content required.
 * ------------------------------------------------------------------------- */

/**
 * Management team and Board of Directors.
 *
 * @param string $department 'executive' or 'board'.
 * @return array[] Each: name, role, org, meta.
 */
function sui_default_team( $department = 'executive' ) {
    $people = array(
        'executive' => array(
            array(
                'name' => 'James Pope',
                'role' => 'General Manager',
                'org'  => '',
                'meta' => 'gm@sahtu.org',
            ),
            array(
                'name' => 'Sarah Baker',
                'role' => 'Local Manager',
                'org'  => '',
                'meta' => 'site@sahtu.org',
            ),
            array(
                'name' => 'Gail Leonardis',
                'role' => 'Finance Manager',
                'org'  => '',
                'meta' => 'finance@sahtu.org',
            ),
        ),
        'board' => array(
            array(
                'name' => 'Danny Gaudet',
                'role' => 'Director',
                'org'  => 'Techiq Ltd.',
                'meta' => '',
            ),
            array(
                'name' => 'Robert Overvold',
                'role' => 'Director',
                'org'  => 'Fort Good Hope Metis Development Corporation',
                'meta' => '',
            ),
            array(
                'name' => 'Clarence Campbell',
                'role' => 'Director',
                'org'  => 'Mackay Range Development Corporation',
                'meta' => '',
            ),
            array(
                'name' => 'Arnold Gaudet',
                'role' => 'Director',
                'org'  => 'Fort Norman Metis Development Corporation',
                'meta' => '',
            ),
        ),
    );

    return isset( $people[ $department ] ) ? $people[ $department ] : array();
}

/**
 * The four shareholder corporations and their owning bodies.
 */
function sui_shareholders() {
    return array(
        array( 'name' => 'Techiq Ltd.',                                'owner' => 'Deline Got’ine Government' ),
        array( 'name' => 'Fort Good Hope Metis Development Corporation','owner' => 'Fort Good Hope Metis Nation Local #54 Land Corporation' ),
        array( 'name' => 'Mackay Range Development Corporation',        'owner' => 'Tulita Land Corporation' ),
        array( 'name' => 'Fort Norman Metis Development Corporation',   'owner' => 'Fort Norman Metis Community' ),
    );
}

/**
 * Active joint venture agreements.
 */
function sui_joint_ventures() {
    return array(
        array(
            'name'    => 'Tu Dedewe',
            'partner' => 'Sahtu United / Waterline',
            'term'    => 'December 2025 to present',
        ),
        array(
            'name'    => 'Sahtu United / Northridge Contracting Ltd.',
            'partner' => 'Northridge Contracting Ltd.',
            'term'    => 'July 2025 to present',
        ),
        array(
            'name'    => 'Tlegohti JV',
            'partner' => 'Sahtu United Incorporated / Parsons Inc.',
            'term'    => '2018 to present',
        ),
    );
}

/**
 * Office contacts. Keep in sync with the Contact page.
 */
function sui_contacts() {
    return array(
        array( 'name' => 'James Pope',     'role' => 'General Manager', 'phone' => '867-621-0116', 'email' => 'gm@sahtu.org' ),
        array( 'name' => 'Sarah Baker',    'role' => 'Local Manager',   'phone' => '867-621-0139', 'email' => 'site@sahtu.org' ),
        array( 'name' => 'Gail Leonardis', 'role' => 'Finance Manager', 'phone' => '867-444-0695', 'email' => 'finance@sahtu.org' ),
    );
}
