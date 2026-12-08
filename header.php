<?php

if (!defined('ABSPATH')) {
    exit;
}

$fc_registration_url = fc_get_registration_page_url();
$fc_about_url        = fc_get_page_url_by_slug('tentang-kami');
$fc_article_url      = fc_get_page_url_by_slug('artikel');
$fc_activity_url     = fc_get_page_url_by_slug('aktivitas');
$fc_contact_url      = fc_get_page_url_by_slug('kontak');

$fc_is_hero_header   = is_front_page();
$fc_header_class     = $fc_is_hero_header ? 'fc-header fc-header-overlay' : 'fc-header';
$fc_logo_src         = $fc_is_hero_header
    ? FC_THEME_URI . '/assets/images/logo-white.png'
    : FC_THEME_URI . '/assets/images/logo-blue.png';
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
        <a class="fc-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Fresh Consultant Beranda', 'fresh-consultant'); ?>">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <img
                    class="fc-brand-img"
                    src="<?php echo esc_url($fc_logo_src); ?>"
                    alt="<?php esc_attr_e('Fresh Consultant', 'fresh-consultant'); ?>"
                    width="126"
                    height="66"
                >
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
                    <a class="fc-nav-link<?php echo is_page('tentang-kami') ? ' is-current' : ''; ?>" href="<?php echo esc_url($fc_about_url); ?>">
                        <?php esc_html_e('Tentang Kami', 'fresh-consultant'); ?>
                    </a>
                </li>
                <li class="fc-nav-dropdown">
                    <button type="button" class="fc-nav-link fc-nav-dropdown-btn<?php echo (is_singular('pelatihan') || is_page('pendaftaran')) ? ' is-current' : ''; ?>" aria-expanded="false" aria-controls="fc-pelatihan-submenu">
                        <span><?php esc_html_e('Pelatihan', 'fresh-consultant'); ?></span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>
                    <ul id="fc-pelatihan-submenu" class="fc-submenu" hidden>
                        <li><a href="<?php echo esc_url(home_url('/#section-sertifikasi')); ?>"><?php esc_html_e('Program Sertifikasi', 'fresh-consultant'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/#section-non-sertifikasi')); ?>"><?php esc_html_e('Program Non Sertifikasi', 'fresh-consultant'); ?></a></li>
                        <li><a href="<?php echo esc_url($fc_registration_url); ?>"><?php esc_html_e('Pendaftaran Pelatihan', 'fresh-consultant'); ?></a></li>
                    </ul>
                </li>
                <li>
                    <a class="fc-nav-link<?php echo is_page('artikel') ? ' is-current' : ''; ?>" href="<?php echo esc_url($fc_article_url); ?>">
                        <?php esc_html_e('Artikel', 'fresh-consultant'); ?>
                    </a>
                </li>
                <li>
                    <a class="fc-nav-link<?php echo is_page('aktivitas') ? ' is-current' : ''; ?>" href="<?php echo esc_url($fc_activity_url); ?>">
                        <?php esc_html_e('Aktivitas', 'fresh-consultant'); ?>
                    </a>
                </li>
                <li>
                    <a class="fc-nav-link<?php echo is_page('kontak') ? ' is-current' : ''; ?>" href="<?php echo esc_url($fc_contact_url); ?>">
                        <?php esc_html_e('Kontak', 'fresh-consultant'); ?>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="fc-header-actions">
            <a class="fc-icon-btn" href="<?php echo esc_url(home_url('/#fc-filter-search')); ?>" aria-label="<?php esc_attr_e('Cari program pelatihan', 'fresh-consultant'); ?>">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </a>
            <a class="fc-btn fc-btn-primary fc-header-cta" href="<?php echo esc_url($fc_contact_url); ?>">
                <?php esc_html_e('Hubungi Kami', 'fresh-consultant'); ?>
            </a>
            <button
                type="button"
                class="fc-menu-toggle"
                id="fc-menu-toggle"
                aria-controls="fc-primary-nav"
                aria-expanded="false"
                aria-label="<?php esc_attr_e('Buka menu navigasi', 'fresh-consultant'); ?>"
            >
                <span class="fc-menu-toggle-icon" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
        </div>
    </div>
</header>
