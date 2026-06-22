<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Prevent direct access to this file outside of WordPress.
}

function insightcorp_setup() {
    load_theme_textdomain( 'insightcorp', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    register_nav_menus( array(
        'primary' => __( 'Primary Navigation', 'insightcorp' ),
    ) );
}
add_action( 'after_setup_theme', 'insightcorp_setup' );

function insightcorp_scripts() {
    wp_enqueue_style( 'insightcorp-style', get_stylesheet_uri(), array(), '1.0.0' );
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Be+Vietnam+Pro:wght@400;500;600&display=swap', array(), null );
    wp_enqueue_style( 'material-symbols', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap', array(), null );
}
add_action( 'wp_enqueue_scripts', 'insightcorp_scripts' );

function insightcorp_tailwind_head() {
    ?>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
              "surface-container-low": "#dbf9ff",
              "primary-fixed-dim": "#ffb3b0",
              "inverse-primary": "#ffb3b0",
              "on-tertiary": "#ffffff",
              "error-container": "#ffdad6",
              "on-secondary-fixed-variant": "#554500",
              "surface-tint": "#ae2f34",
              "secondary-fixed": "#ffe173",
              "on-surface-variant": "#584140",
              "surface-bright": "#eefcff",
              "surface-container": "#c8f6ff",
              "on-secondary": "#ffffff",
              "on-surface": "#001f24",
              "on-secondary-container": "#715d00",
              "background": "#eefcff",
              "secondary": "#705d00",
              "on-secondary-fixed": "#221b00",
              "outline-variant": "#e0bfbd",
              "on-tertiary-container": "#003b29",
              "surface-variant": "#b6ecf6",
              "primary-container": "#ff6b6b",
              "tertiary-fixed-dim": "#27e0a9",
              "tertiary-fixed": "#54fdc4",
              "secondary-container": "#fdd73b",
              "on-primary-container": "#6d0010",
              "surface-container-highest": "#b6ecf6",
              "outline": "#8c706f",
              "on-tertiary-fixed": "#002116",
              "inverse-on-surface": "#d2f7ff",
              "on-primary": "#ffffff",
              "inverse-surface": "#00363d",
              "primary-fixed": "#ffdad8",
              "surface-dim": "#ade3ee",
              "on-error": "#ffffff",
              "tertiary": "#006c4f",
              "error": "#ba1a1a",
              "on-primary-fixed": "#410006",
              "on-error-container": "#93000a",
              "on-background": "#001f24",
              "tertiary-container": "#00b083",
              "surface-container-high": "#bbf1fc",
              "on-tertiary-fixed-variant": "#00513b",
              "secondary-fixed-dim": "#e8c426",
              "primary": "#ae2f34",
              "surface": "#eefcff",
              "surface-container-lowest": "#ffffff",
              "on-primary-fixed-variant": "#8c1520"
            },
            "borderRadius": {
              "DEFAULT": "0.25rem",
              "lg": "0.5rem",
              "xl": "0.75rem",
              "full": "9999px"
            },
            "spacing": {
              "gutter": "24px",
              "xs": "4px",
              "xl": "80px",
              "md": "24px",
              "sm": "12px",
              "base": "8px",
              "container-max": "1120px",
              "lg": "48px"
            },
            "fontFamily": {
              "headline-xl": ["Lexend"],
              "headline-lg-mobile": ["Lexend"],
              "label-md": ["Lexend"],
              "label-sm": ["Lexend"],
              "body-lg": ["Be Vietnam Pro"],
              "body-md": ["Be Vietnam Pro"],
              "headline-lg": ["Lexend"],
              "headline-md": ["Lexend"]
            },
            "fontSize": {
              "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
              "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "600"}],
              "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "500"}],
              "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "600"}],
              "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
              "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
              "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
              "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}]
            }
          }
        }
      }
    </script>
    <?php
}
add_action( 'wp_head', 'insightcorp_tailwind_head', 1 );

function insightcorp_security_hardening() {
    // Remove the WordPress version meta tag to avoid leaking the exact version.
    remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'insightcorp_security_hardening' );

// Strip the version query string that WordPress appends to enqueued asset URLs,
// which otherwise discloses the WordPress/core version to anyone inspecting the page.
function insightcorp_remove_version_query( $src ) {
    if ( is_string( $src ) && strpos( $src, 'ver=' ) !== false ) {
        $src = remove_query_arg( 'ver', $src );
    }
    return $src;
}
add_filter( 'style_loader_src', 'insightcorp_remove_version_query', 9999 );
add_filter( 'script_loader_src', 'insightcorp_remove_version_query', 9999 );
