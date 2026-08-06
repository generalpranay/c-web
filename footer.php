<?php
/**
 * Footer template — output on every page via get_footer().
 * Closes the <main> opened in header.php, then renders the footer.
 *
 * @package Sahtu_Institutional
 */
?>
</main>

<!-- Footer — exact match to approved design -->
<footer class="site-footer w-full border-t border-outline-variant bg-surface-container dark:bg-surface-container-highest transition-all duration-200 ease-in-out relative z-50">
  <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter max-w-max-width mx-auto px-margin-mobile md:px-margin-desktop py-12">

    <!-- Brand column -->
    <div class="md:col-span-1 flex flex-col gap-4">
      <span class="font-headline-md text-headline-md text-primary dark:text-on-surface uppercase tracking-tight flex items-center gap-2">
        <?php
        $logo = get_template_directory_uri() . '/assets/images/logo.webp';
        echo '<img src="' . esc_url( $logo ) . '" alt="Sahtu United Incorporated" class="sui-nav-logo-img-footer" width="28" height="28">';
        ?>
        Sahtu United
      </span>
      <p class="font-body-md text-body-md text-on-surface dark:text-on-surface-variant mt-2 max-w-xs">
        Sahtu-owned. Formed in 2018 by four beneficiary corporations of the Sahtu Dene and Metis Comprehensive Land Claim Agreement.
      </p>
    </div>

    <!-- Footer nav links — 2 columns -->
    <div class="md:col-span-2 grid grid-cols-2 gap-8 md:ml-auto">
      <div class="flex flex-col gap-3">
        <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary hover:underline decoration-secondary underline-offset-4 transition-all duration-200 ease-in-out" href="<?php echo esc_url( sui_page_url( 'newsletter' ) ); ?>">Regional Governance</a>
        <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary hover:underline decoration-secondary underline-offset-4 transition-all duration-200 ease-in-out" href="<?php echo esc_url( sui_page_url( 'contact' ) ); ?>">Contact Us</a>
      </div>
      <div class="flex flex-col gap-3">
        <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary hover:underline decoration-secondary underline-offset-4 transition-all duration-200 ease-in-out" href="<?php echo esc_url( get_privacy_policy_url() ?: '#' ); ?>">Privacy Policy</a>
        <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary hover:underline decoration-secondary underline-offset-4 transition-all duration-200 ease-in-out" href="<?php echo esc_url( sui_page_url( 'terms-of-service', '#' ) ); ?>">Terms of Use</a>
        <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary hover:underline decoration-secondary underline-offset-4 transition-all duration-200 ease-in-out" href="#">Accessibility</a>
      </div>
    </div>

    <!-- Copyright -->
    <div class="md:col-span-1 flex items-end md:justify-end mt-8 md:mt-0">
      <p class="font-body-md text-body-md text-on-surface dark:text-on-surface-variant">
        &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Sahtu United Incorporated. All rights reserved.
      </p>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
