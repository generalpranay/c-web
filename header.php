<!DOCTYPE html>
<html class="light" <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'font-body-md text-on-background' ); ?>>
<?php wp_body_open(); ?>

<!-- TopNavBar -->
<nav class="w-full top-0 sticky z-50 bg-surface dark:bg-surface-dim">
    <div class="max-w-container-max mx-auto px-gutter flex justify-between items-center h-20">
        <a class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary tracking-tight"
           href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <?php bloginfo( 'name' ); ?>
        </a>
        <div class="hidden md:flex items-center gap-lg">
            <a class="font-label-md text-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#">Stories</a>
            <a class="font-label-md text-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#">Community</a>
            <a class="font-label-md text-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#">Archive</a>
            <a class="font-label-md text-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#">About</a>
        </div>
        <div class="flex items-center gap-md">
            <button class="hidden sm:block text-on-surface-variant hover:text-primary transition-colors duration-200 p-2">
                <span class="material-symbols-outlined">search</span>
            </button>
            <button class="bg-primary text-on-primary px-6 py-2 rounded-full font-label-md text-label-md scale-95 transition-transform active:scale-90 hover:opacity-90">
                Subscribe
            </button>
        </div>
    </div>
</nav>

<main>
