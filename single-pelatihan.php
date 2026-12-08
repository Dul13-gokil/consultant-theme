<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();

    $fc_post_id     = get_the_ID();
    $fc_meta        = fc_get_pelatihan_meta($fc_post_id);
    $fc_metode_list = get_the_terms($fc_post_id, 'metode_pelatihan');
    $fc_lokasi_list = get_the_terms($fc_post_id, 'lokasi_pelatihan');
    $fc_kat_list    = get_the_terms($fc_post_id, 'kategori_pelatihan');

    $fc_metode_slugs = is_array($fc_metode_list) ? wp_list_pluck($fc_metode_list, 'slug') : [];
    $fc_lokasi_names = is_array($fc_lokasi_list) ? wp_list_pluck($fc_lokasi_list, 'name') : [];
    $fc_kat_slugs    = is_array($fc_kat_list) ? wp_list_pluck($fc_kat_list, 'slug') : [];

    $fc_metode_labels = [
        'offline' => __('Tatap Muka (Offline)', 'fresh-consultant'),
        'online'  => __('Kelas Daring (Online)', 'fresh-consultant'),
        'hybrid'  => __('Tatap Muka & Daring (Hybrid)', 'fresh-consultant'),
    ];

    $fc_primary_metode = !empty($fc_metode_slugs) ? (string) $fc_metode_slugs[0] : '';
    $fc_metode_text    = $fc_metode_labels[$fc_primary_metode] ?? __('Tatap Muka (Offline)', 'fresh-consultant');
    $fc_lokasi_text    = !empty($fc_lokasi_names) ? implode(', ', $fc_lokasi_names) : __('Yogyakarta', 'fresh-consultant');
    $fc_tanggal        = fc_format_indonesian_date($fc_meta['tanggal_mulai']);
    $fc_first_schedule = !empty($fc_meta['jadwal_tersedia'][0]['tanggal']) ? (string) $fc_meta['jadwal_tersedia'][0]['tanggal'] : '';
    $fc_jadwal_info    = $fc_first_schedule !== '' ? $fc_first_schedule : $fc_tanggal;

    $fc_hero_thumb = get_the_post_thumbnail_url($fc_post_id, 'fc-detail-hero');
    $fc_local_hero = file_exists(FC_THEME_DIR . '/assets/images/pelatihan-card.jpg')
        ? FC_THEME_URI . '/assets/images/pelatihan-card.jpg'
        : FC_THEME_URI . '/assets/images/card-placeholder.svg';
    $fc_hero_src   = $fc_hero_thumb ? $fc_hero_thumb : $fc_local_hero;

    $fc_related_args = [
        'post_type'      => 'pelatihan',
        'post_status'    => 'publish',
        'posts_per_page' => 3,
        'post__not_in'   => [$fc_post_id],
        'orderby'        => 'date',
        'order'          => 'DESC',
    ];

    if (!empty($fc_kat_slugs)) {
        $fc_related_args['tax_query'] = [
            [
                'taxonomy' => 'kategori_pelatihan',
                'field'    => 'slug',
                'terms'    => $fc_kat_slugs,
            ],
        ];
    }

    $fc_related_query = new WP_Query($fc_related_args);
    ?>
    <main id="fc-main-content" class="fc-main fc-detail-main">
        <section class="fc-detail-hero">
            <div class="fc-container fc-detail-hero-grid">
                <div class="fc-detail-hero-copy">
                    <h1 class="fc-detail-title"><?php the_title(); ?></h1>
                    <?php if ($fc_meta['subtitle'] !== '') : ?>
                        <p class="fc-detail-subtitle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15.1 3.9a2.8 2.8 0 0 0-3.1-.5 2.8 2.8 0 0 1-3.4.3 2.8 2.8 0 0 0-3.8 1.5 2.8 2.8 0 0 1-2 2.7 2.8 2.8 0 0 0-1.1 3.9 2.8 2.8 0 0 1 0 3.4 2.8 2.8 0 0 0 1.5 3.8 2.8 2.8 0 0 1 2.7 2 2.8 2.8 0 0 0 3.9 1.1 2.8 2.8 0 0 1 3.4 0 2.8 2.8 0 0 0 3.8-1.5 2.8 2.8 0 0 1 2-2.7 2.8 2.8 0 0 0 1.1-3.9 2.8 2.8 0 0 1 .1-2.5"></path>
                                <path d="M8.5 12.2 11.2 14.9 20.5 5.2"></path>
                            </svg>
                            <span><?php echo esc_html($fc_meta['subtitle']); ?></span>
                        </p>
                    <?php endif; ?>
                    <div class="fc-detail-hero-actions">
                        <a class="fc-btn fc-btn-primary" href="#fc-sidebar-register">
                            <?php esc_html_e('Daftar Pelatihan Sekarang', 'fresh-consultant'); ?>
                        </a>
                    </div>
                </div>
                <div class="fc-detail-hero-media">
                    <img
                        src="<?php echo esc_url($fc_hero_src); ?>"
                        alt="<?php echo esc_attr(get_the_title()); ?>"
                        width="560"
                        height="360"
                        fetchpriority="high"
                    >
                </div>
            </div>
        </section>

        <section class="fc-info-bar" aria-label="<?php esc_attr_e('Ringkasan Pelaksanaan', 'fresh-consultant'); ?>">
            <div class="fc-container fc-info-bar-grid">
                <div class="fc-info-item">
                    <svg class="fc-info-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="17" rx="2.5"></rect>
                        <line x1="16" y1="2.5" x2="16" y2="6"></line>
                        <line x1="8" y1="2.5" x2="8" y2="6"></line>
                        <line x1="3" y1="9.5" x2="21" y2="9.5"></line>
                        <circle cx="8" cy="13.5" r="0.85" fill="currentColor"></circle>
                        <circle cx="12" cy="13.5" r="0.85" fill="currentColor"></circle>
                        <circle cx="16" cy="13.5" r="0.85" fill="currentColor"></circle>
                        <circle cx="8" cy="17" r="0.85" fill="currentColor"></circle>
                        <circle cx="12" cy="17" r="0.85" fill="currentColor"></circle>
                        <circle cx="16" cy="17" r="0.85" fill="currentColor"></circle>
                    </svg>
                    <strong class="fc-info-value"><?php echo esc_html($fc_jadwal_info !== '' ? $fc_jadwal_info : __('Menyesuaikan Batch', 'fresh-consultant')); ?></strong>
                </div>
                <div class="fc-info-item">
                    <svg class="fc-info-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H19v19H7.5A2.5 2.5 0 0 1 5 18.5V4.5Z"></path>
                        <path d="M5 18.5A2.5 2.5 0 0 1 7.5 16H19"></path>
                        <path d="M12 2v7l2.2-1.5L16.4 9V2"></path>
                    </svg>
                    <strong class="fc-info-value"><?php echo esc_html($fc_metode_text); ?></strong>
                </div>
                <div class="fc-info-item">
                    <svg class="fc-info-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 10c0 5.5-8 11.5-8 11.5S4 15.5 4 10a8 8 0 0 1 16 0Z"></path>
                        <circle cx="12" cy="10" r="2.8"></circle>
                    </svg>
                    <strong class="fc-info-value"><?php echo esc_html($fc_lokasi_text); ?></strong>
                </div>
            </div>
        </section>

        <nav class="fc-anchor-tabs" aria-label="<?php esc_attr_e('Bagian Detail Pelatihan', 'fresh-consultant'); ?>">
            <div class="fc-container fc-anchor-tabs-list">
                <a class="fc-tab-link is-active" href="#ringkasan"><?php esc_html_e('Overview', 'fresh-consultant'); ?></a>
                <a class="fc-tab-link" href="#kurikulum"><?php esc_html_e('Kurikulum', 'fresh-consultant'); ?></a>
                <a class="fc-tab-link" href="#persyaratan"><?php esc_html_e('Persyaratan', 'fresh-consultant'); ?></a>
                <a class="fc-tab-link" href="#fasilitas"><?php esc_html_e('Fasilitas', 'fresh-consultant'); ?></a>
                <a class="fc-tab-link" href="#training-method"><?php esc_html_e('Training Method', 'fresh-consultant'); ?></a>
                <a class="fc-tab-link" href="#jadwal"><?php esc_html_e('Jadwal', 'fresh-consultant'); ?></a>
            </div>
        </nav>

        <div class="fc-container fc-detail-layout">
            <div class="fc-detail-content">
                <section id="ringkasan" class="fc-detail-section">
                    <h2 class="fc-detail-heading"><?php esc_html_e('Tentang Pelatihan', 'fresh-consultant'); ?></h2>
                    <div class="fc-prose">
                        <?php if ($fc_meta['tentang_pelatihan'] !== '') : ?>
                            <?php echo wp_kses_post(wpautop(esc_html($fc_meta['tentang_pelatihan']))); ?>
                        <?php else : ?>
                            <?php the_content(); ?>
                        <?php endif; ?>
                    </div>
                </section>

                <?php if (!empty($fc_meta['modul_kurikulum'])) : ?>
                    <section id="kurikulum" class="fc-detail-section">
                        <h2 class="fc-detail-heading"><?php esc_html_e('Modul yang Dipelajari', 'fresh-consultant'); ?></h2>
                        <div class="fc-accordion-list">
                            <?php foreach ($fc_meta['modul_kurikulum'] as $index => $modul) : ?>
                                <?php
                                $fc_modul_judul  = isset($modul['judul']) ? (string) $modul['judul'] : '';
                                $fc_modul_materi = isset($modul['materi']) && is_array($modul['materi']) ? $modul['materi'] : [];
                                $fc_is_open      = true;
                                $fc_panel_id     = 'fc-modul-panel-' . $index;
                                ?>
                                <div class="fc-accordion-item<?php echo $fc_is_open ? ' is-open' : ''; ?>">
                                    <h3 class="fc-accordion-heading">
                                        <button
                                            type="button"
                                            class="fc-accordion-trigger"
                                            aria-expanded="<?php echo $fc_is_open ? 'true' : 'false'; ?>"
                                            aria-controls="<?php echo esc_attr($fc_panel_id); ?>"
                                        >
                                            <span><?php echo esc_html($fc_modul_judul); ?></span>
                                            <svg class="fc-accordion-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="6 9 12 15 18 9"></polyline>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div id="<?php echo esc_attr($fc_panel_id); ?>" class="fc-accordion-panel" <?php echo $fc_is_open ? '' : 'hidden'; ?>>
                                        <ul class="fc-check-list">
                                            <?php foreach ($fc_modul_materi as $materi_item) : ?>
                                                <li><?php echo esc_html((string) $materi_item); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if (!empty($fc_meta['persyaratan'])) : ?>
                    <section id="persyaratan" class="fc-detail-section">
                        <h2 class="fc-detail-heading"><?php esc_html_e('Persyaratan Peserta', 'fresh-consultant'); ?></h2>
                        <div class="fc-list-panel">
                            <ul class="fc-check-list">
                                <?php foreach ($fc_meta['persyaratan'] as $item) : ?>
                                    <li><?php echo esc_html($item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if (!empty($fc_meta['fasilitas'])) : ?>
                    <section id="fasilitas" class="fc-detail-section">
                        <h2 class="fc-detail-heading"><?php esc_html_e('Fasilitas', 'fresh-consultant'); ?></h2>
                        <div class="fc-list-panel">
                            <ul class="fc-check-list">
                                <?php foreach ($fc_meta['fasilitas'] as $item) : ?>
                                    <li><?php echo esc_html($item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if (!empty($fc_meta['training_method'])) : ?>
                    <section id="training-method" class="fc-detail-section">
                        <h2 class="fc-detail-heading"><?php esc_html_e('Training Method', 'fresh-consultant'); ?></h2>
                        <div class="fc-list-panel">
                            <ul class="fc-check-list">
                                <?php foreach ($fc_meta['training_method'] as $item) : ?>
                                    <li><?php echo esc_html($item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </section>
                <?php endif; ?>

                <section id="jadwal" class="fc-detail-section">
                    <h2 class="fc-detail-heading"><?php esc_html_e('Jadwal Pelatihan Tersedia', 'fresh-consultant'); ?></h2>
                    <?php if (!empty($fc_meta['jadwal_tersedia'])) : ?>
                        <div class="fc-table-wrap">
                            <table class="fc-schedule-table">
                                <thead>
                                    <tr>
                                        <th scope="col"><?php esc_html_e('Tanggal', 'fresh-consultant'); ?></th>
                                        <th scope="col"><?php esc_html_e('Waktu', 'fresh-consultant'); ?></th>
                                        <th scope="col"><?php esc_html_e('Kota', 'fresh-consultant'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($fc_meta['jadwal_tersedia'] as $jadwal) : ?>
                                        <tr>
                                            <td><?php echo esc_html((string) ($jadwal['tanggal'] ?? '')); ?></td>
                                            <td><?php echo esc_html((string) ($jadwal['waktu'] ?? '')); ?></td>
                                            <td><?php echo esc_html((string) ($jadwal['kota'] ?? '')); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <div class="fc-empty-state">
                            <p><?php esc_html_e('Jadwal batch terbaru sedang disiapkan. Hubungi kami melalui formulir di samping untuk permintaan jadwal in-house.', 'fresh-consultant'); ?></p>
                        </div>
                    <?php endif; ?>
                </section>
            </div>

            <div class="fc-detail-sidebar">
                <?php get_template_part('template-parts/sidebar-form', null, ['post_id' => $fc_post_id]); ?>
            </div>
        </div>

        <?php if ($fc_related_query->have_posts()) : ?>
            <section class="fc-related-section" aria-labelledby="fc-related-heading">
                <div class="fc-container">
                    <h2 id="fc-related-heading" class="fc-section-title">
                        <?php esc_html_e('Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant'); ?>
                    </h2>
                    <div class="fc-card-grid">
                        <?php
                        while ($fc_related_query->have_posts()) {
                            $fc_related_query->the_post();
                            get_template_part('template-parts/card-pelatihan', null, ['post_id' => get_the_ID()]);
                        }
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </main>
    <?php
endwhile;

get_footer();
