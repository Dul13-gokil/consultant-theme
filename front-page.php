<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$fc_initial_filters = [
    'search'      => '',
    'kategori'    => '',
    'metode'      => '',
    'sertifikasi' => '',
    'lokasi'      => '',
    'orderby'     => 'terbaru',
];

$fc_sertifikasi     = fc_query_pelatihan_section($fc_initial_filters, 'sertifikasi', 1, 6);
$fc_non_sertifikasi = fc_query_pelatihan_section($fc_initial_filters, 'non-sertifikasi', 1, 6);
?>
<main id="fc-main-content" class="fc-main">
    <section class="fc-hero">
        <img
            class="fc-hero-bg"
            src="<?php echo esc_url(FC_THEME_URI . '/assets/images/hero-pelatihan.svg'); ?>"
            alt=""
            width="1440"
            height="420"
            fetchpriority="high"
        >
        <div class="fc-hero-scrim" aria-hidden="true"></div>
        <div class="fc-container fc-hero-content">
            <p class="fc-hero-kicker"><?php esc_html_e('Program Pelatihan', 'fresh-consultant'); ?></p>
            <h1 class="fc-hero-title">
                <?php esc_html_e('Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant'); ?>
            </h1>
        </div>
    </section>

    <?php get_template_part('template-parts/filter-bar'); ?>

    <section id="section-sertifikasi" class="fc-catalog-section fc-catalog-sertifikasi" aria-labelledby="fc-heading-sertifikasi">
        <div class="fc-container">
            <div class="fc-section-header">
                <h2 id="fc-heading-sertifikasi" class="fc-section-title"><?php esc_html_e('Sertifikasi', 'fresh-consultant'); ?></h2>
                <span id="fc-count-sertifikasi" class="fc-section-count">
                    <?php echo esc_html(sprintf(__('%d Program', 'fresh-consultant'), $fc_sertifikasi['found_posts'])); ?>
                </span>
            </div>
            <div id="fc-grid-sertifikasi" class="fc-card-grid">
                <?php echo $fc_sertifikasi['html']; ?>
            </div>
            <div id="fc-pagination-sertifikasi" class="fc-pagination-wrap">
                <?php echo $fc_sertifikasi['pagination']; ?>
            </div>
        </div>
    </section>

    <section id="section-non-sertifikasi" class="fc-catalog-section fc-catalog-non-sertifikasi" aria-labelledby="fc-heading-non-sertifikasi">
        <div class="fc-container">
            <div class="fc-section-header">
                <h2 id="fc-heading-non-sertifikasi" class="fc-section-title"><?php esc_html_e('Non Sertifikasi', 'fresh-consultant'); ?></h2>
                <span id="fc-count-non-sertifikasi" class="fc-section-count">
                    <?php echo esc_html(sprintf(__('%d Program', 'fresh-consultant'), $fc_non_sertifikasi['found_posts'])); ?>
                </span>
            </div>
            <div id="fc-grid-non-sertifikasi" class="fc-card-grid">
                <?php echo $fc_non_sertifikasi['html']; ?>
            </div>
            <div id="fc-pagination-non-sertifikasi" class="fc-pagination-wrap">
                <?php echo $fc_non_sertifikasi['pagination']; ?>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
