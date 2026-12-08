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
                <a class="fc-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Fresh Consultant Beranda', 'fresh-consultant'); ?>">
                    <img
                        class="fc-brand-img"
                        src="<?php echo esc_url(FC_THEME_URI . '/assets/images/logo-white.png'); ?>"
                        alt="<?php esc_attr_e('Fresh Consultant', 'fresh-consultant'); ?>"
                        width="126"
                        height="66"
                        loading="lazy"
                    >
                </a>

                <p class="fc-footer-company"><?php esc_html_e('PT FRESH GALANG MANDIRI', 'fresh-consultant'); ?></p>
                <hr class="fc-footer-divider">
                <p class="fc-footer-address">
                    <?php esc_html_e('No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'fresh-consultant'); ?>
                </p>
                <hr class="fc-footer-divider">

                <div class="fc-footer-badges">
                    <div class="fc-footer-badge-group">
                        <span class="fc-footer-badge-label"><?php esc_html_e('Terdaftar di', 'fresh-consultant'); ?></span>
                        <img
                            class="fc-badge-alpk3-img"
                            src="<?php echo esc_url(FC_THEME_URI . '/assets/images/badge-alpk3.png'); ?>"
                            alt="<?php esc_attr_e('ALPK3 Indonesia', 'fresh-consultant'); ?>"
                            width="145"
                            height="52"
                            loading="lazy"
                        >
                    </div>
                    <div class="fc-footer-badge-group">
                        <span class="fc-footer-badge-label"><?php esc_html_e('Tersertifikasi', 'fresh-consultant'); ?></span>
                        <div class="fc-iso-row">
                            <img
                                class="fc-badge-iso-img"
                                src="<?php echo esc_url(FC_THEME_URI . '/assets/images/badge-iso-9001.png'); ?>"
                                alt="<?php esc_attr_e('ISO 9001:2015', 'fresh-consultant'); ?>"
                                width="50"
                                height="50"
                                loading="lazy"
                            >
                            <img
                                class="fc-badge-iso-img"
                                src="<?php echo esc_url(FC_THEME_URI . '/assets/images/badge-iso-45001.png'); ?>"
                                alt="<?php esc_attr_e('ISO 45001:2018', 'fresh-consultant'); ?>"
                                width="50"
                                height="50"
                                loading="lazy"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div class="fc-footer-links-col">
                <h2 class="fc-footer-heading"><?php esc_html_e('Navigasi', 'fresh-consultant'); ?></h2>
                <ul class="fc-footer-list">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#fc-footer-contact')); ?>"><?php esc_html_e('Tentang Kami', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url($fc_registration_url); ?>"><?php esc_html_e('Kontak', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#section-sertifikasi')); ?>"><?php esc_html_e('Artikel', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/#section-non-sertifikasi')); ?>"><?php esc_html_e('Aktivitas', 'fresh-consultant'); ?></a></li>
                </ul>
            </div>

            <div class="fc-footer-contact-col">
                <h2 class="fc-footer-heading"><?php esc_html_e('Butuh bantuan?', 'fresh-consultant'); ?></h2>
                <ul class="fc-contact-list">
                    <li>
                        <a class="fc-contact-item" href="tel:+622744221986">
                            <span class="fc-contact-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
            <div class="fc-social-row" aria-label="<?php esc_attr_e('Media Sosial', 'fresh-consultant'); ?>">
                <a class="fc-social-btn" href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">in</a>
                <a class="fc-social-btn" href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r="1"></circle></svg>
                </a>
                <a class="fc-social-btn" href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a>
                <a class="fc-social-btn" href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="9.5 7.5 16.5 12 9.5 16.5 9.5 7.5"></polygon></svg>
                </a>
                <a class="fc-social-btn" href="https://tiktok.com" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path></svg>
                </a>
            </div>
        </div>
    </div>
</footer>
<script>
    (function () {
        var toggle = document.getElementById('fc-menu-toggle');
        var nav = document.getElementById('fc-primary-nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                var isOpen = nav.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        }

        var dropBtn = document.querySelector('.fc-nav-dropdown-btn');
        var submenu = document.getElementById('fc-pelatihan-submenu');
        if (dropBtn && submenu) {
            dropBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                var willOpen = submenu.hidden;
                submenu.hidden = !willOpen;
                dropBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
            document.addEventListener('click', function () {
                if (!submenu.hidden) {
                    submenu.hidden = true;
                    dropBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                if (submenu && !submenu.hidden) {
                    submenu.hidden = true;
                    if (dropBtn) {
                        dropBtn.setAttribute('aria-expanded', 'false');
                    }
                }
                if (nav && nav.classList.contains('is-open')) {
                    nav.classList.remove('is-open');
                    if (toggle) {
                        toggle.setAttribute('aria-expanded', 'false');
                        toggle.focus();
                    }
                }
            }
        });
    })();
</script>
<?php wp_footer(); ?>
</body>
</html>
