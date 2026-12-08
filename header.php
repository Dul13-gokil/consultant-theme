<?php

if (!defined('ABSPATH')) {
    exit;
}

$fc_registration_url = fc_get_registration_page_url();
$fc_is_hero_header   = is_front_page();
$fc_header_class     = $fc_is_hero_header ? 'fc-header fc-header-overlay' : 'fc-header';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="fc-skip-link" href="#fc-main-content"><?php esc_html_e('Langsung ke konten utama', 'fresh-consultant'); ?></a>

<header class="<?php echo esc_attr($fc_header_class); ?>">
    <div class="fc-container fc-header-inner">
        <a class="fc-brand<?php echo $fc_is_hero_header ? ' fc-brand-light' : ''; ?>" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Fresh Consultant Beranda', 'fresh-consultant'); ?>">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <svg class="fc-brand-logo-svg" width="136" height="40" viewBox="0 0 136 40" fill="none" aria-hidden="true">
                    <path d="M18 33C42 39 98 28 122 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" opacity="0.55"/>
                    <path d="M12 10C38 2 90 4 124 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity="0.35"/>
                    <text x="16" y="21" fill="currentColor" font-family="Georgia, serif" font-size="16" font-weight="700" letter-spacing="1.8">FRESH</text>
                    <text x="8" y="34" fill="currentColor" font-family="Plus Jakarta Sans, sans-serif" font-size="13.5" font-weight="800" letter-spacing="0.4">Consultant</text>
                </svg>
            <?php endif; ?>
        </a>

        <nav id="fc-primary-nav" class="fc-nav" aria-label="<?php esc_attr_e('Navigasi Utama', 'fresh-consultant'); ?>">
            <ul class="fc-nav-list">
                <li>
                    <a class="fc-nav-link<?php echo is_front_page() ? ' is-current' : ''; ?>" href="<?php echo esc_url(home_url('/')); ?>">
                        <?php esc_html_e('Beranda', 'fresh-consultant'); ?>
                    </a>
                </li>
                <li>
                    <a class="fc-nav-link" href="<?php echo esc_url(home_url('/#section-sertifikasi')); ?>">
                        <?php esc_html_e('Sertifikasi', 'fresh-consultant'); ?>
                    </a>
                </li>
                <li>
                    <a class="fc-nav-link" href="<?php echo esc_url(home_url('/#section-non-sertifikasi')); ?>">
                        <?php esc_html_e('Non Sertifikasi', 'fresh-consultant'); ?>
                    </a>
                </li>
                <li>
                    <a class="fc-nav-link<?php echo (is_page_template('page-pendaftaran.php') || is_page('pendaftaran')) ? ' is-current' : ''; ?>" href="<?php echo esc_url($fc_registration_url); ?>">
                        <?php esc_html_e('Pendaftaran', 'fresh-consultant'); ?>
                    </a>
                </li>
                <li>
                    <a class="fc-nav-link" href="#fc-footer-contact">
                        <?php esc_html_e('Kontak', 'fresh-consultant'); ?>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="fc-header-actions">
            <a class="fc-icon-btn" href="<?php echo esc_url(home_url('/#fc-filter-search')); ?>" aria-label="<?php esc_attr_e('Cari program pelatihan', 'fresh-consultant'); ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </a>
            <a class="fc-btn fc-btn-primary fc-header-cta" href="<?php echo esc_url($fc_registration_url); ?>">
                <?php esc_html_e('Hubungi Kami', 'fresh-consultant'); ?>
            </a>
            <button
                type="button"
                class="fc-menu-toggle"
                id="fc-menu-toggle"
                aria-controls="fc-primary-nav"
                aria-expanded="false"
            >
                <span class="fc-menu-toggle-icon" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
                <span><?php esc_html_e('Menu', 'fresh-consultant'); ?></span>
            </button>
        </div>
    </div>
</header>
