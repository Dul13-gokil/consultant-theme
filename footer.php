<?php

if (!defined('ABSPATH')) {
    exit;
}

$fc_registration_url = fc_get_registration_page_url();
?>
<footer id="fc-footer-contact" class="fc-footer">
    <div class="fc-container">
        <div class="fc-footer-grid">
            <div class="fc-footer-brand-col">
                <a class="fc-brand fc-brand-light" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Fresh Consultant Beranda', 'fresh-consultant'); ?>">
                    <svg class="fc-brand-logo-svg" width="136" height="40" viewBox="0 0 136 40" fill="none" aria-hidden="true">
                        <path d="M18 33C42 39 98 28 122 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity="0.55"/>
                        <path d="M12 10C38 2 90 4 124 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity="0.35"/>
                        <text x="16" y="21" fill="currentColor" font-family="Georgia, serif" font-size="16" font-weight="700" letter-spacing="1.8">FRESH</text>
                        <text x="8" y="34" fill="currentColor" font-family="Plus Jakarta Sans, sans-serif" font-size="13.5" font-weight="800" letter-spacing="0.4">Consultant</text>
                    </svg>
                </a>
                <p class="fc-footer-company"><?php esc_html_e('PT FRESH GALANG MANDIRI', 'fresh-consultant'); ?></p>
                <p class="fc-footer-address">
                    <?php esc_html_e('No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'fresh-consultant'); ?>
                </p>
            </div>

            <div class="fc-footer-links-col">
                <h2 class="fc-footer-heading"><?php esc_html_e('Navigasi', 'fresh-consultant'); ?></h2>
                <ul class="fc-footer-list">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#section-sertifikasi')); ?>"><?php esc_html_e('Program Sertifikasi', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#section-non-sertifikasi')); ?>"><?php esc_html_e('Program Non Sertifikasi', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url($fc_registration_url); ?>"><?php esc_html_e('Pendaftaran Pelatihan', 'fresh-consultant'); ?></a></li>
                </ul>
            </div>

            <div class="fc-footer-contact-col">
                <h2 class="fc-footer-heading"><?php esc_html_e('Butuh bantuan?', 'fresh-consultant'); ?></h2>
                <ul class="fc-contact-list">
                    <li>
                        <a class="fc-contact-item" href="tel:+622744221986">
                            <span class="fc-contact-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </span>
                            <span>
                                <span class="fc-contact-label"><?php esc_html_e('Kontak', 'fresh-consultant'); ?></span>
                                <span class="fc-contact-value">(0274) 422-1986</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="fc-contact-item" href="mailto:fresh_consultant@yahoo.com">
                            <span class="fc-contact-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </span>
                            <span>
                                <span class="fc-contact-label"><?php esc_html_e('Email', 'fresh-consultant'); ?></span>
                                <span class="fc-contact-value">fresh_consultant@yahoo.com</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="fc-footer-bottom">
            <p class="fc-copyright">
                <?php echo esc_html(sprintf(__('Copyright %s. PT FRESH GALANG MANDIRI', 'fresh-consultant'), date('Y'))); ?>
            </p>
        </div>
    </div>
</footer>
<script>
    (function () {
        var toggle = document.getElementById('fc-menu-toggle');
        var nav = document.getElementById('fc-primary-nav');
        if (!toggle || !nav) {
            return;
        }
        toggle.addEventListener('click', function () {
            var isOpen = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && nav.classList.contains('is-open')) {
                nav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
        });
    })();
</script>
<?php wp_footer(); ?>
</body>
</html>
