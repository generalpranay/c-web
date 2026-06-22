</main>

<!-- Footer -->
<footer class="w-full rounded-t-xl bg-surface-container-low dark:bg-inverse-surface mt-xl">
    <div class="max-w-container-max mx-auto px-gutter py-xl flex flex-col items-center gap-md text-center">
        <div class="font-headline-md text-headline-md font-bold text-primary dark:text-inverse-primary">
            <?php bloginfo( 'name' ); ?>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant dark:text-surface-variant max-w-md">
            A weekly exploration of what it means to be human in a digital world. Built with heart for the curious.
        </p>
        <div class="flex flex-wrap justify-center gap-lg my-sm">
            <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors"
               href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Privacy Policy</a>
            <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors" href="#">Terms of Service</a>
            <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors"
               href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Contact Us</a>
            <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-secondary dark:hover:text-secondary-fixed transition-colors" href="#">Join the Team</a>
        </div>
        <div class="flex gap-md">
            <a class="w-10 h-10 rounded-full bg-surface flex items-center justify-center text-primary tonal-elevation hover:bg-primary hover:text-white transition-all" href="#">
                <span class="material-symbols-outlined text-lg">public</span>
            </a>
            <a class="w-10 h-10 rounded-full bg-surface flex items-center justify-center text-primary tonal-elevation hover:bg-primary hover:text-white transition-all" href="#">
                <span class="material-symbols-outlined text-lg">chat</span>
            </a>
            <a class="w-10 h-10 rounded-full bg-surface flex items-center justify-center text-primary tonal-elevation hover:bg-primary hover:text-white transition-all" href="#">
                <span class="material-symbols-outlined text-lg">alternate_email</span>
            </a>
        </div>
        <p class="font-label-sm text-label-sm text-on-surface-variant opacity-60 mt-md">
            &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Built with heart for the curious.
        </p>
    </div>
</footer>

<script>
    // Scope the demo submit handler to newsletter forms only so it never
    // hijacks WordPress search or comment forms (which must submit normally).
    document.querySelectorAll('.js-newsletter-form').forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            if (!btn) return;
            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span>';
            btn.disabled = true;
            setTimeout(() => {
                btn.innerHTML = 'Welcome aboard! ✨';
                btn.classList.replace('bg-primary', 'bg-tertiary');
                form.reset();
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.classList.replace('bg-tertiary', 'bg-primary');
                    btn.disabled = false;
                }, 2500);
            }, 1500);
        });
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
                entry.target.classList.remove('opacity-0', 'translate-y-8');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.tonal-elevation').forEach(el => {
        el.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-8');
        observer.observe(el);
    });
</script>

<?php wp_footer(); ?>
</body>
</html>
