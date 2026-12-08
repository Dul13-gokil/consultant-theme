<?php
/*
Template Name: Aktivitas
*/

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$fc_upcoming_query = new WP_Query([
    'post_type'      => 'pelatihan',
    'post_status'    => 'publish',
    'posts_per_page' => 9,
    'meta_key'       => 'fc_tanggal_mulai',
    'orderby'        => 'meta_value',
    'order'          => 'ASC',
]);
?>
<main id="fc-main-content" class="fc-main fc-inner-main">
    <section class="fc-page-banner">
        <div class="fc-container">
            <p class="fc-page-kicker"><?php esc_html_e('Agenda & Batch Terdekat', 'fresh-consultant'); ?></p>
            <h1 class="fc-page-title"><?php esc_html_e('Aktivitas & Jadwal Pelatihan', 'fresh-consultant'); ?></h1>
            <p class="fc-page-lead">
                <?php esc_html_e('Daftar agenda pembinaan, sertifikasi, dan workshop terdekat dari PT Fresh Galang Mandiri yang terbuka untuk pendaftaran.', 'fresh-consultant'); ?>
            </p>
        </div>
    </section>

    <section class="fc-inner-section">
        <div class="fc-container">
            <?php if ($fc_upcoming_query->have_posts()) : ?>
                <div class="fc-card-grid">
                    <?php
                    while ($fc_upcoming_query->have_posts()) {
                        $fc_upcoming_query->the_post();
                        get_template_part('template-parts/card-pelatihan', null, ['post_id' => get_the_ID()]);
                    }
                    wp_reset_postdata();
                    ?>
                </div>
            <?php else : ?>
                <div class="fc-empty-state">
                    <p><?php esc_html_e('Belum ada agenda aktivitas pelatihan yang dijadwalkan.', 'fresh-consultant'); ?></p>
                </div>
            <?php endif; ?>

            <div class="fc-cta-strip fc-mt-40">
                <div>
                    <h3><?php esc_html_e('Ingin Menjadwalkan In-House Training?', 'fresh-consultant'); ?></h3>
                    <p><?php esc_html_e('Tentukan tanggal, lokasi, dan materi sesuai kebutuhan perusahaan Anda.', 'fresh-consultant'); ?></p>
                </div>
                <div class="fc-cta-strip-actions">
                    <a class="fc-btn fc-btn-primary" href="<?php echo esc_url(fc_get_registration_page_url()); ?>">
                        <?php esc_html_e('Ajukan Jadwal Pelatihan', 'fresh-consultant'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
