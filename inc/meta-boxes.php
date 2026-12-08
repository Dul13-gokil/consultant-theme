<?php

if (!defined('ABSPATH')) {
    exit;
}

function fc_register_pelatihan_meta_boxes(): void {
    add_meta_box(
        'fc_pelatihan_details_box',
        __('Detail & Informasi Pelatihan', 'fresh-consultant'),
        'fc_render_pelatihan_meta_box',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fc_register_pelatihan_meta_boxes');

function fc_parse_lines_to_array(string $raw_text): array {
    $lines  = preg_split('/\r\n|\r|\n/', $raw_text);
    $result = [];

    if (!is_array($lines)) {
        return $result;
    }

    foreach ($lines as $line) {
        $cleaned = trim($line);
        if ($cleaned !== '') {
            $result[] = $cleaned;
        }
    }

    return $result;
}

function fc_decode_json_meta(string $raw_json): array {
    if (trim($raw_json) === '') {
        return [];
    }

    $decoded = json_decode($raw_json, true);
    return is_array($decoded) ? $decoded : [];
}

function fc_get_pelatihan_meta(int $post_id): array {
    $subtitle          = (string) get_post_meta($post_id, 'fc_subtitle', true);
    $tentang_pelatihan = (string) get_post_meta($post_id, 'fc_tentang_pelatihan', true);
    $tanggal_mulai     = (string) get_post_meta($post_id, 'fc_tanggal_mulai', true);
    $durasi            = (string) get_post_meta($post_id, 'fc_durasi', true);
    $modul_raw         = (string) get_post_meta($post_id, 'fc_modul_kurikulum', true);
    $persyaratan_raw   = (string) get_post_meta($post_id, 'fc_persyaratan', true);
    $fasilitas_raw     = (string) get_post_meta($post_id, 'fc_fasilitas', true);
    $method_raw        = (string) get_post_meta($post_id, 'fc_training_method', true);
    $jadwal_raw        = (string) get_post_meta($post_id, 'fc_jadwal_tersedia', true);

    return [
        'subtitle'            => $subtitle,
        'tentang_pelatihan'   => $tentang_pelatihan,
        'tanggal_mulai'       => $tanggal_mulai,
        'durasi'              => $durasi,
        'modul_kurikulum'     => fc_decode_json_meta($modul_raw),
        'persyaratan'         => fc_parse_lines_to_array($persyaratan_raw),
        'persyaratan_raw'     => $persyaratan_raw,
        'fasilitas'           => fc_parse_lines_to_array($fasilitas_raw),
        'fasilitas_raw'       => $fasilitas_raw,
        'training_method'     => fc_parse_lines_to_array($method_raw),
        'training_method_raw' => $method_raw,
        'jadwal_tersedia'     => fc_decode_json_meta($jadwal_raw),
    ];
}

function fc_get_first_term_slug(int $post_id, string $taxonomy): string {
    $terms = get_the_terms($post_id, $taxonomy);
    if (is_array($terms) && !empty($terms)) {
        return (string) $terms[0]->slug;
    }
    return '';
}

function fc_render_pelatihan_meta_box(WP_Post $post): void {
    wp_nonce_field('fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce');
    $meta   = fc_get_pelatihan_meta($post->ID);
    $moduls = !empty($meta['modul_kurikulum']) ? $meta['modul_kurikulum'] : [
        ['judul' => 'Kelompok Dasar', 'materi' => []],
    ];
    $jadwals = !empty($meta['jadwal_tersedia']) ? $meta['jadwal_tersedia'] : [
        ['tanggal' => '', 'waktu' => '', 'kota' => ''],
    ];

    $tentang_value = $meta['tentang_pelatihan'];
    if ($tentang_value === '' && trim($post->post_content) !== '') {
        $tentang_value = trim(wp_strip_all_tags($post->post_content));
    }

    $sertifikasi_terms = get_terms(['taxonomy' => 'jenis_sertifikasi', 'hide_empty' => false]);
    $kategori_terms    = get_terms(['taxonomy' => 'kategori_pelatihan', 'hide_empty' => false]);
    $metode_terms      = get_terms(['taxonomy' => 'metode_pelatihan', 'hide_empty' => false]);
    $lokasi_terms      = get_terms(['taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false]);

    $current_sertifikasi = fc_get_first_term_slug($post->ID, 'jenis_sertifikasi');
    $current_kategori    = fc_get_first_term_slug($post->ID, 'kategori_pelatihan');
    $current_metode      = fc_get_first_term_slug($post->ID, 'metode_pelatihan');
    $current_lokasi      = fc_get_first_term_slug($post->ID, 'lokasi_pelatihan');

    $preview_thumb = get_the_post_thumbnail_url($post->ID, 'fc-detail-hero');
    if (!$preview_thumb) {
        $preview_thumb = file_exists(FC_THEME_DIR . '/assets/images/pelatihan-card.jpg')
            ? FC_THEME_URI . '/assets/images/pelatihan-card.jpg'
            : FC_THEME_URI . '/assets/images/card-placeholder.svg';
    }
    $view_url = ($post->post_status === 'publish') ? get_permalink($post->ID) : '';
    ?>
    <style>
        .fc-admin-box { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #0F172A; }
        .fc-admin-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 14px; margin: -6px -12px 18px; background: #F8FAFC; border-bottom: 1px solid #E2E8F0; }
        .fc-admin-tabs { display: inline-flex; background: #E2E8F0; padding: 3px; border-radius: 999px; gap: 3px; }
        .fc-admin-tab-btn { border: 0; background: transparent; color: #334155; font-size: 13px; font-weight: 600; padding: 7px 16px; border-radius: 999px; cursor: pointer; transition: background 0.16s ease, color 0.16s ease; }
        .fc-admin-tab-btn.is-active { background: #1D4EA3; color: #FFFFFF; box-shadow: 0 2px 6px rgba(29, 78, 163, 0.25); }
        .fc-admin-view-link { display: inline-flex; align-items: center; gap: 6px; text-decoration: none; font-size: 13px; font-weight: 600; color: #1D4EA3; padding: 7px 14px; border: 1px solid #CBD5E1; border-radius: 999px; background: #FFFFFF; }
        .fc-admin-view-link:hover { border-color: #1D4EA3; background: #E8EEF8; color: #163E85; }
        .fc-admin-section { border: 1px solid #E2E8F0; border-radius: 10px; padding: 16px; margin-bottom: 16px; background: #FFFFFF; }
        .fc-admin-section-title { margin: 0 0 12px; font-size: 14px; font-weight: 700; color: #0F172A; padding-bottom: 8px; border-bottom: 1px solid #F1F5F9; }
        .fc-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .fc-meta-grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
        .fc-meta-field { margin-bottom: 14px; }
        .fc-meta-field:last-child { margin-bottom: 0; }
        .fc-meta-field label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 6px; color: #1E293B; }
        .fc-meta-field input[type="text"],
        .fc-meta-field input[type="date"],
        .fc-meta-field select,
        .fc-meta-field textarea { width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 13.5px; background: #FFFFFF; color: #0F172A; box-sizing: border-box; }
        .fc-meta-field input:focus,
        .fc-meta-field select:focus,
        .fc-meta-field textarea:focus { border-color: #1D4EA3; box-shadow: 0 0 0 2px rgba(29, 78, 163, 0.14); outline: none; }
        .fc-repeater-group { border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px; margin-bottom: 10px; background: #F8FAFC; }
        .fc-repeater-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)) auto; gap: 8px; align-items: end; margin-bottom: 8px; }
        .fc-repeater-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 8px; }
        .fc-admin-preview-panel[hidden], .fc-admin-form-panel[hidden] { display: none; }
        .fc-pv-shell { border: 1px solid #E2E8F0; border-radius: 14px; overflow: hidden; background: #FFFFFF; }
        .fc-pv-hero { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 24px; padding: 28px; background: #FFFFFF; align-items: center; border-bottom: 1px solid #F1F5F9; }
        .fc-pv-badges { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px; }
        .fc-pv-badge { display: inline-flex; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #E8EEF8; color: #1D4EA3; }
        .fc-pv-title { margin: 0 0 10px; font-size: 24px; line-height: 1.25; font-weight: 700; color: #0F172A; }
        .fc-pv-subtitle { margin: 0 0 18px; font-size: 13.5px; color: #475569; display: flex; align-items: flex-start; gap: 8px; }
        .fc-pv-cta { display: inline-flex; padding: 10px 20px; border-radius: 999px; background: #1D4EA3; color: #FFFFFF; font-size: 13px; font-weight: 600; }
        .fc-pv-media img { width: 100%; height: 210px; object-fit: cover; border-radius: 12px; display: block; }
        .fc-pv-infobar { display: flex; flex-wrap: wrap; gap: 28px; padding: 16px 28px; background: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-size: 13.5px; font-weight: 600; color: #0F172A; }
        .fc-pv-info-item { display: inline-flex; align-items: center; gap: 8px; }
        .fc-pv-info-item svg { color: #1D4EA3; flex-shrink: 0; }
        .fc-pv-body { padding: 24px 28px; display: flex; flex-direction: column; gap: 24px; }
        .fc-pv-heading { margin: 0 0 12px; font-size: 18px; font-weight: 700; color: #0F172A; }
        .fc-pv-prose { font-size: 14px; line-height: 1.65; color: #334155; white-space: pre-line; }
        .fc-pv-modul-card { border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; margin-bottom: 10px; }
        .fc-pv-modul-head { background: #F3F6FC; padding: 12px 16px; font-size: 14px; font-weight: 700; color: #0F172A; }
        .fc-pv-list { list-style: none; margin: 0; padding: 8px 16px; }
        .fc-pv-list li { position: relative; padding: 8px 0 8px 24px; border-bottom: 1px solid #F1F5F9; font-size: 13.5px; color: #334155; }
        .fc-pv-list li:last-child { border-bottom: 0; }
        .fc-pv-list li::before { content: "\2713"; position: absolute; left: 0; top: 8px; width: 17px; height: 17px; border-radius: 50%; background: #E8EEF8; color: #1D4EA3; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; }
        .fc-pv-list-box { border: 1px solid #E2E8F0; border-radius: 12px; background: #FFFFFF; }
        .fc-pv-table { width: 100%; border-collapse: collapse; border-radius: 10px; overflow: hidden; border: 1px solid #E2E8F0; }
        .fc-pv-table thead th { background: #141B34; color: #FFFFFF; text-align: left; padding: 10px 14px; font-size: 13px; font-weight: 600; }
        .fc-pv-table tbody td { padding: 10px 14px; font-size: 13.5px; color: #334155; border-bottom: 1px solid #F1F5F9; }
        .fc-pv-empty { margin: 0; padding: 12px 14px; border-radius: 8px; background: #F8FAFC; color: #64748B; font-size: 13px; }
        @media (max-width: 960px) {
            .fc-meta-grid-4, .fc-meta-grid, .fc-pv-hero { grid-template-columns: 1fr; }
            .fc-repeater-row { grid-template-columns: 1fr; }
        }
    </style>

    <div class="fc-admin-box" id="fc-admin-pelatihan-box" data-fallback-title="<?php echo esc_attr($post->post_title); ?>" data-thumb="<?php echo esc_url($preview_thumb); ?>">
        <div class="fc-admin-toolbar">
            <div class="fc-admin-tabs" role="tablist">
                <button type="button" class="fc-admin-tab-btn is-active" data-fc-mode="form" role="tab" aria-selected="true">
                    <?php esc_html_e('Form Input Pelatihan', 'fresh-consultant'); ?>
                </button>
                <button type="button" class="fc-admin-tab-btn" data-fc-mode="preview" role="tab" aria-selected="false">
                    <?php esc_html_e('Live Preview Halaman Detail', 'fresh-consultant'); ?>
                </button>
            </div>
            <?php if ($view_url !== '') : ?>
                <a class="fc-admin-view-link" href="<?php echo esc_url($view_url); ?>" target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e('Buka Halaman Asli', 'fresh-consultant'); ?>
                </a>
            <?php endif; ?>
        </div>

        <div id="fc-admin-form-panel" class="fc-admin-form-panel">
            <div class="fc-admin-section">
                <h3 class="fc-admin-section-title"><?php esc_html_e('Klasifikasi, Metode & Lokasi', 'fresh-consultant'); ?></h3>
                <div class="fc-meta-grid-4">
                    <div class="fc-meta-field">
                        <label for="fc_tax_sertifikasi"><?php esc_html_e('Jenis Sertifikasi', 'fresh-consultant'); ?></label>
                        <select id="fc_tax_sertifikasi" name="fc_tax_sertifikasi">
                            <option value=""><?php esc_html_e('-- Pilih Jenis --', 'fresh-consultant'); ?></option>
                            <?php if (is_array($sertifikasi_terms)) : ?>
                                <?php foreach ($sertifikasi_terms as $term) : ?>
                                    <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($current_sertifikasi, $term->slug); ?>>
                                        <?php echo esc_html($term->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="fc-meta-field">
                        <label for="fc_tax_kategori"><?php esc_html_e('Kategori Pelatihan', 'fresh-consultant'); ?></label>
                        <select id="fc_tax_kategori" name="fc_tax_kategori">
                            <option value=""><?php esc_html_e('-- Pilih Kategori --', 'fresh-consultant'); ?></option>
                            <?php if (is_array($kategori_terms)) : ?>
                                <?php foreach ($kategori_terms as $term) : ?>
                                    <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($current_kategori, $term->slug); ?>>
                                        <?php echo esc_html($term->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="fc-meta-field">
                        <label for="fc_tax_metode"><?php esc_html_e('Metode (Online / Offline / Hybrid)', 'fresh-consultant'); ?></label>
                        <select id="fc_tax_metode" name="fc_tax_metode">
                            <option value=""><?php esc_html_e('-- Pilih Metode --', 'fresh-consultant'); ?></option>
                            <?php if (is_array($metode_terms)) : ?>
                                <?php foreach ($metode_terms as $term) : ?>
                                    <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($current_metode, $term->slug); ?>>
                                        <?php echo esc_html($term->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="fc-meta-field">
                        <label for="fc_tax_lokasi"><?php esc_html_e('Lokasi Pelatihan', 'fresh-consultant'); ?></label>
                        <select id="fc_tax_lokasi" name="fc_tax_lokasi">
                            <option value=""><?php esc_html_e('-- Pilih Lokasi --', 'fresh-consultant'); ?></option>
                            <?php if (is_array($lokasi_terms)) : ?>
                                <?php foreach ($lokasi_terms as $term) : ?>
                                    <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($current_lokasi, $term->slug); ?>>
                                        <?php echo esc_html($term->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="fc-admin-section">
                <h3 class="fc-admin-section-title"><?php esc_html_e('Informasi Utama & Tentang Pelatihan', 'fresh-consultant'); ?></h3>
                <div class="fc-meta-field">
                    <label for="fc_subtitle"><?php esc_html_e('Subtitle / Dasar Regulasi', 'fresh-consultant'); ?></label>
                    <input type="text" id="fc_subtitle" name="fc_subtitle" value="<?php echo esc_attr($meta['subtitle']); ?>" placeholder="Sesuai Kepdirjen Binwasnaker KEMNAKER RI..." />
                </div>

                <div class="fc-meta-grid">
                    <div class="fc-meta-field">
                        <label for="fc_tanggal_mulai"><?php esc_html_e('Tanggal Mulai Terdekat', 'fresh-consultant'); ?></label>
                        <input type="date" id="fc_tanggal_mulai" name="fc_tanggal_mulai" value="<?php echo esc_attr($meta['tanggal_mulai']); ?>" />
                    </div>
                    <div class="fc-meta-field">
                        <label for="fc_durasi"><?php esc_html_e('Durasi Pelatihan', 'fresh-consultant'); ?></label>
                        <input type="text" id="fc_durasi" name="fc_durasi" value="<?php echo esc_attr($meta['durasi']); ?>" placeholder="Contoh: 3 Hari (24 JP)" />
                    </div>
                </div>

                <div class="fc-meta-field">
                    <label for="fc_tentang_pelatihan"><?php esc_html_e('Tentang Pelatihan', 'fresh-consultant'); ?></label>
                    <textarea id="fc_tentang_pelatihan" name="fc_tentang_pelatihan" rows="4" placeholder="Jelaskan tujuan, manfaat, dan gambaran umum program pelatihan ini..."><?php echo esc_textarea($tentang_value); ?></textarea>
                </div>
            </div>

            <div class="fc-admin-section">
                <h3 class="fc-admin-section-title"><?php esc_html_e('Modul yang Dipelajari (Per Kelompok)', 'fresh-consultant'); ?></h3>
                <div id="fc-modul-repeater">
                    <?php foreach ($moduls as $modul) : ?>
                        <?php
                        $modul_judul  = isset($modul['judul']) ? (string) $modul['judul'] : '';
                        $modul_materi = isset($modul['materi']) && is_array($modul['materi']) ? implode("\n", $modul['materi']) : '';
                        ?>
                        <div class="fc-repeater-group fc-modul-item">
                            <div class="fc-repeater-header">
                                <input type="text" name="fc_modul_judul[]" value="<?php echo esc_attr($modul_judul); ?>" placeholder="Nama Kelompok (Contoh: Kelompok Dasar / Kelompok Inti / Kelompok Penunjang)" />
                                <button type="button" class="button fc-remove-modul"><?php esc_html_e('Hapus', 'fresh-consultant'); ?></button>
                            </div>
                            <textarea name="fc_modul_materi[]" rows="4" placeholder="Satu materi per baris"><?php echo esc_textarea($modul_materi); ?></textarea>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="button button-secondary" id="fc-add-modul"><?php esc_html_e('+ Tambah Kelompok Modul', 'fresh-consultant'); ?></button>
            </div>

            <div class="fc-admin-section">
                <h3 class="fc-admin-section-title"><?php esc_html_e('Persyaratan Peserta, Fasilitas & Training Method', 'fresh-consultant'); ?></h3>
                <div class="fc-meta-grid">
                    <div class="fc-meta-field">
                        <label for="fc_persyaratan"><?php esc_html_e('Persyaratan Peserta (1 item per baris)', 'fresh-consultant'); ?></label>
                        <textarea id="fc_persyaratan" name="fc_persyaratan" rows="5" placeholder="Pendidikan minimal SLTA/sederajat..."><?php echo esc_textarea($meta['persyaratan_raw']); ?></textarea>
                    </div>
                    <div class="fc-meta-field">
                        <label for="fc_fasilitas"><?php esc_html_e('Fasilitas (1 item per baris)', 'fresh-consultant'); ?></label>
                        <textarea id="fc_fasilitas" name="fc_fasilitas" rows="5" placeholder="Sertifikat resmi KEMNAKER RI / BNSP..."><?php echo esc_textarea($meta['fasilitas_raw']); ?></textarea>
                    </div>
                </div>
                <div class="fc-meta-field" style="margin-top: 14px;">
                    <label for="fc_training_method"><?php esc_html_e('Training Method (1 item per baris)', 'fresh-consultant'); ?></label>
                    <textarea id="fc_training_method" name="fc_training_method" rows="4" placeholder="Pemaparan materi interaktif, studi kasus, praktik lapangan..."><?php echo esc_textarea($meta['training_method_raw']); ?></textarea>
                </div>
            </div>

            <div class="fc-admin-section">
                <h3 class="fc-admin-section-title"><?php esc_html_e('Jadwal Pelatihan Tersedia', 'fresh-consultant'); ?></h3>
                <div id="fc-jadwal-repeater">
                    <?php foreach ($jadwals as $jadwal) : ?>
                        <?php
                        $jadwal_tanggal = isset($jadwal['tanggal']) ? (string) $jadwal['tanggal'] : '';
                        $jadwal_waktu   = isset($jadwal['waktu']) ? (string) $jadwal['waktu'] : '';
                        $jadwal_kota    = isset($jadwal['kota']) ? (string) $jadwal['kota'] : '';
                        ?>
                        <div class="fc-repeater-row fc-jadwal-item">
                            <div class="fc-meta-field">
                                <label><?php esc_html_e('Tanggal', 'fresh-consultant'); ?></label>
                                <input type="text" name="fc_jadwal_tanggal[]" value="<?php echo esc_attr($jadwal_tanggal); ?>" placeholder="12 - 14 September 2026" />
                            </div>
                            <div class="fc-meta-field">
                                <label><?php esc_html_e('Waktu', 'fresh-consultant'); ?></label>
                                <input type="text" name="fc_jadwal_waktu[]" value="<?php echo esc_attr($jadwal_waktu); ?>" placeholder="08.00 - 16.00 WIB" />
                            </div>
                            <div class="fc-meta-field">
                                <label><?php esc_html_e('Kota', 'fresh-consultant'); ?></label>
                                <input type="text" name="fc_jadwal_kota[]" value="<?php echo esc_attr($jadwal_kota); ?>" placeholder="Yogyakarta" />
                            </div>
                            <button type="button" class="button fc-remove-jadwal"><?php esc_html_e('Hapus', 'fresh-consultant'); ?></button>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="button button-secondary" id="fc-add-jadwal"><?php esc_html_e('+ Tambah Jadwal', 'fresh-consultant'); ?></button>
            </div>
        </div>

        <div id="fc-admin-preview-panel" class="fc-admin-preview-panel" hidden>
            <div class="fc-pv-shell">
                <div class="fc-pv-hero">
                    <div>
                        <div class="fc-pv-badges" id="fc-pv-badges"></div>
                        <h2 class="fc-pv-title" id="fc-pv-title"></h2>
                        <p class="fc-pv-subtitle" id="fc-pv-subtitle"></p>
                        <span class="fc-pv-cta"><?php esc_html_e('Daftar Pelatihan Sekarang', 'fresh-consultant'); ?></span>
                    </div>
                    <div class="fc-pv-media">
                        <img src="<?php echo esc_url($preview_thumb); ?>" alt="">
                    </div>
                </div>
                <div class="fc-pv-infobar">
                    <span class="fc-pv-info-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="2.5"></rect><line x1="16" y1="2.5" x2="16" y2="6"></line><line x1="8" y1="2.5" x2="8" y2="6"></line><line x1="3" y1="9.5" x2="21" y2="9.5"></line></svg>
                        <span id="fc-pv-jadwal-main">-</span>
                    </span>
                    <span class="fc-pv-info-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H19v19H7.5A2.5 2.5 0 0 1 5 18.5V4.5Z"></path><path d="M5 18.5A2.5 2.5 0 0 1 7.5 16H19"></path></svg>
                        <span id="fc-pv-metode">-</span>
                    </span>
                    <span class="fc-pv-info-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5.5-8 11.5-8 11.5S4 15.5 4 10a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="2.8"></circle></svg>
                        <span id="fc-pv-lokasi">-</span>
                    </span>
                </div>
                <div class="fc-pv-body">
                    <div>
                        <h3 class="fc-pv-heading"><?php esc_html_e('Tentang Pelatihan', 'fresh-consultant'); ?></h3>
                        <div class="fc-pv-prose" id="fc-pv-tentang"></div>
                    </div>
                    <div>
                        <h3 class="fc-pv-heading"><?php esc_html_e('Modul yang Dipelajari', 'fresh-consultant'); ?></h3>
                        <div id="fc-pv-moduls"></div>
                    </div>
                    <div>
                        <h3 class="fc-pv-heading"><?php esc_html_e('Persyaratan Peserta', 'fresh-consultant'); ?></h3>
                        <div id="fc-pv-persyaratan"></div>
                    </div>
                    <div>
                        <h3 class="fc-pv-heading"><?php esc_html_e('Fasilitas', 'fresh-consultant'); ?></h3>
                        <div id="fc-pv-fasilitas"></div>
                    </div>
                    <div>
                        <h3 class="fc-pv-heading"><?php esc_html_e('Training Method', 'fresh-consultant'); ?></h3>
                        <div id="fc-pv-method"></div>
                    </div>
                    <div>
                        <h3 class="fc-pv-heading"><?php esc_html_e('Jadwal Pelatihan Tersedia', 'fresh-consultant'); ?></h3>
                        <div id="fc-pv-jadwal-table"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var rootBox = document.getElementById('fc-admin-pelatihan-box');
            if (!rootBox) {
                return;
            }

            var formPanel = document.getElementById('fc-admin-form-panel');
            var previewPanel = document.getElementById('fc-admin-preview-panel');
            var tabButtons = rootBox.querySelectorAll('.fc-admin-tab-btn');
            var modulContainer = document.getElementById('fc-modul-repeater');
            var addModulBtn = document.getElementById('fc-add-modul');
            var jadwalContainer = document.getElementById('fc-jadwal-repeater');
            var addJadwalBtn = document.getElementById('fc-add-jadwal');

            var metodeMap = {
                offline: 'Tatap Muka (Offline)',
                online: 'Kelas Daring (Online)',
                hybrid: 'Tatap Muka & Daring (Hybrid)'
            };

            var monthsId = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            var formatIndoDate = function (raw) {
                if (!raw) {
                    return '';
                }
                var parts = raw.split('-');
                if (parts.length !== 3) {
                    return raw;
                }
                var d = parseInt(parts[2], 10);
                var m = parseInt(parts[1], 10) - 1;
                var y = parts[0];
                return (d && monthsId[m]) ? (d + ' ' + monthsId[m] + ' ' + y) : raw;
            };

            var getEditorTitle = function () {
                try {
                    if (window.wp && window.wp.data && window.wp.data.select('core/editor')) {
                        var t = window.wp.data.select('core/editor').getEditedPostAttribute('title');
                        if (t && t.trim() !== '') {
                            return t.trim();
                        }
                    }
                } catch (e) {
                }
                var classicTitle = document.getElementById('title');
                if (classicTitle && classicTitle.value.trim() !== '') {
                    return classicTitle.value.trim();
                }
                return rootBox.getAttribute('data-fallback-title') || 'Judul Program Pelatihan';
            };

            var parseLines = function (raw) {
                return (raw || '').split(/\r?\n/).map(function (s) {
                    return s.trim();
                }).filter(Boolean);
            };

            var renderBulletList = function (container, items, emptyText) {
                container.innerHTML = '';
                if (!items.length) {
                    var p = document.createElement('p');
                    p.className = 'fc-pv-empty';
                    p.textContent = emptyText;
                    container.appendChild(p);
                    return;
                }
                var box = document.createElement('div');
                box.className = 'fc-pv-list-box';
                var ul = document.createElement('ul');
                ul.className = 'fc-pv-list';
                items.forEach(function (item) {
                    var li = document.createElement('li');
                    li.textContent = item;
                    ul.appendChild(li);
                });
                box.appendChild(ul);
                container.appendChild(box);
            };

            var getSelectText = function (id) {
                var sel = document.getElementById(id);
                if (!sel || !sel.value) {
                    return '';
                }
                return sel.options[sel.selectedIndex] ? sel.options[sel.selectedIndex].text.trim() : '';
            };

            var updatePreview = function () {
                var titleEl = document.getElementById('fc-pv-title');
                var subEl = document.getElementById('fc-pv-subtitle');
                var badgesEl = document.getElementById('fc-pv-badges');
                var jadwalMainEl = document.getElementById('fc-pv-jadwal-main');
                var metodeEl = document.getElementById('fc-pv-metode');
                var lokasiEl = document.getElementById('fc-pv-lokasi');
                var tentangEl = document.getElementById('fc-pv-tentang');
                var modulsEl = document.getElementById('fc-pv-moduls');
                var persEl = document.getElementById('fc-pv-persyaratan');
                var fasEl = document.getElementById('fc-pv-fasilitas');
                var methEl = document.getElementById('fc-pv-method');
                var jadTableEl = document.getElementById('fc-pv-jadwal-table');

                if (titleEl) {
                    titleEl.textContent = getEditorTitle();
                }

                var subVal = (document.getElementById('fc_subtitle') || {}).value || '';
                if (subEl) {
                    subEl.textContent = subVal.trim() || 'Subtitle / dasar regulasi pelatihan akan tampil di sini.';
                }

                if (badgesEl) {
                    badgesEl.innerHTML = '';
                    var sertText = getSelectText('fc_tax_sertifikasi');
                    var katText = getSelectText('fc_tax_kategori');
                    var durVal = ((document.getElementById('fc_durasi') || {}).value || '').trim();
                    [sertText, katText, durVal].filter(Boolean).forEach(function (lbl) {
                        var span = document.createElement('span');
                        span.className = 'fc-pv-badge';
                        span.textContent = lbl;
                        badgesEl.appendChild(span);
                    });
                }

                var jadwalRows = [];
                rootBox.querySelectorAll('.fc-jadwal-item').forEach(function (row) {
                    var t = (row.querySelector('[name="fc_jadwal_tanggal[]"]') || {}).value || '';
                    var w = (row.querySelector('[name="fc_jadwal_waktu[]"]') || {}).value || '';
                    var k = (row.querySelector('[name="fc_jadwal_kota[]"]') || {}).value || '';
                    if (t.trim() || w.trim() || k.trim()) {
                        jadwalRows.push({ tanggal: t.trim(), waktu: w.trim(), kota: k.trim() });
                    }
                });

                var tglMulai = ((document.getElementById('fc_tanggal_mulai') || {}).value || '').trim();
                var firstSchedule = jadwalRows.length && jadwalRows[0].tanggal ? jadwalRows[0].tanggal : formatIndoDate(tglMulai);
                if (jadwalMainEl) {
                    jadwalMainEl.textContent = firstSchedule || 'Menyesuaikan Batch';
                }

                var metodeSlug = ((document.getElementById('fc_tax_metode') || {}).value || '').trim();
                if (metodeEl) {
                    metodeEl.textContent = metodeMap[metodeSlug] || getSelectText('fc_tax_metode') || 'Tatap Muka (Offline)';
                }

                if (lokasiEl) {
                    lokasiEl.textContent = getSelectText('fc_tax_lokasi') || 'Yogyakarta';
                }

                var tentangVal = ((document.getElementById('fc_tentang_pelatihan') || {}).value || '').trim();
                if (tentangEl) {
                    tentangEl.textContent = tentangVal || 'Deskripsi tentang pelatihan belum diisi.';
                }

                if (modulsEl) {
                    modulsEl.innerHTML = '';
                    var modulCount = 0;
                    rootBox.querySelectorAll('.fc-modul-item').forEach(function (item) {
                        var j = ((item.querySelector('[name="fc_modul_judul[]"]') || {}).value || '').trim();
                        var m = parseLines((item.querySelector('[name="fc_modul_materi[]"]') || {}).value || '');
                        if (!j && !m.length) {
                            return;
                        }
                        modulCount++;
                        var card = document.createElement('div');
                        card.className = 'fc-pv-modul-card';
                        var head = document.createElement('div');
                        head.className = 'fc-pv-modul-head';
                        head.textContent = j || ('Kelompok Modul ' + modulCount);
                        card.appendChild(head);
                        var ul = document.createElement('ul');
                        ul.className = 'fc-pv-list';
                        m.forEach(function (line) {
                            var li = document.createElement('li');
                            li.textContent = line;
                            ul.appendChild(li);
                        });
                        card.appendChild(ul);
                        modulsEl.appendChild(card);
                    });
                    if (!modulCount) {
                        var mp = document.createElement('p');
                        mp.className = 'fc-pv-empty';
                        mp.textContent = 'Belum ada kelompok modul yang diisi.';
                        modulsEl.appendChild(mp);
                    }
                }

                if (persEl) {
                    renderBulletList(persEl, parseLines((document.getElementById('fc_persyaratan') || {}).value || ''), 'Belum ada persyaratan peserta yang diisi.');
                }
                if (fasEl) {
                    renderBulletList(fasEl, parseLines((document.getElementById('fc_fasilitas') || {}).value || ''), 'Belum ada fasilitas yang diisi.');
                }
                if (methEl) {
                    renderBulletList(methEl, parseLines((document.getElementById('fc_training_method') || {}).value || ''), 'Belum ada training method yang diisi.');
                }

                if (jadTableEl) {
                    jadTableEl.innerHTML = '';
                    if (!jadwalRows.length) {
                        var jp = document.createElement('p');
                        jp.className = 'fc-pv-empty';
                        jp.textContent = 'Belum ada jadwal tersedia yang diisi.';
                        jadTableEl.appendChild(jp);
                    } else {
                        var table = document.createElement('table');
                        table.className = 'fc-pv-table';
                        var thead = document.createElement('thead');
                        var headTr = document.createElement('tr');
                        ['Tanggal', 'Waktu', 'Kota'].forEach(function (col) {
                            var th = document.createElement('th');
                            th.textContent = col;
                            headTr.appendChild(th);
                        });
                        thead.appendChild(headTr);
                        table.appendChild(thead);

                        var tbody = document.createElement('tbody');
                        jadwalRows.forEach(function (r) {
                            var tr = document.createElement('tr');
                            [r.tanggal, r.waktu, r.kota].forEach(function (val) {
                                var td = document.createElement('td');
                                td.textContent = val || '-';
                                tr.appendChild(td);
                            });
                            tbody.appendChild(tr);
                        });
                        table.appendChild(tbody);
                        jadTableEl.appendChild(table);
                    }
                }
            };

            tabButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var mode = btn.getAttribute('data-fc-mode');
                    tabButtons.forEach(function (b) {
                        var active = b === btn;
                        b.classList.toggle('is-active', active);
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    if (mode === 'preview') {
                        updatePreview();
                        formPanel.hidden = true;
                        previewPanel.hidden = false;
                    } else {
                        previewPanel.hidden = true;
                        formPanel.hidden = false;
                    }
                });
            });

            if (addModulBtn && modulContainer) {
                addModulBtn.addEventListener('click', function () {
                    var wrapper = document.createElement('div');
                    wrapper.className = 'fc-repeater-group fc-modul-item';
                    wrapper.innerHTML = '<div class="fc-repeater-header">'
                        + '<input type="text" name="fc_modul_judul[]" value="" placeholder="Nama Kelompok (Contoh: Kelompok Inti)" />'
                        + '<button type="button" class="button fc-remove-modul">Hapus</button>'
                        + '</div>'
                        + '<textarea name="fc_modul_materi[]" rows="4" placeholder="Satu materi per baris"></textarea>';
                    modulContainer.appendChild(wrapper);
                });

                modulContainer.addEventListener('click', function (event) {
                    if (event.target.classList.contains('fc-remove-modul')) {
                        var items = modulContainer.querySelectorAll('.fc-modul-item');
                        if (items.length > 1) {
                            event.target.closest('.fc-modul-item').remove();
                        }
                    }
                });
            }

            if (addJadwalBtn && jadwalContainer) {
                addJadwalBtn.addEventListener('click', function () {
                    var row = document.createElement('div');
                    row.className = 'fc-repeater-row fc-jadwal-item';
                    row.innerHTML = '<div class="fc-meta-field"><label>Tanggal</label><input type="text" name="fc_jadwal_tanggal[]" value="" placeholder="12 - 14 September 2026" /></div>'
                        + '<div class="fc-meta-field"><label>Waktu</label><input type="text" name="fc_jadwal_waktu[]" value="" placeholder="08.00 - 16.00 WIB" /></div>'
                        + '<div class="fc-meta-field"><label>Kota</label><input type="text" name="fc_jadwal_kota[]" value="" placeholder="Yogyakarta" /></div>'
                        + '<button type="button" class="button fc-remove-jadwal">Hapus</button>';
                    jadwalContainer.appendChild(row);
                });

                jadwalContainer.addEventListener('click', function (event) {
                    if (event.target.classList.contains('fc-remove-jadwal')) {
                        var items = jadwalContainer.querySelectorAll('.fc-jadwal-item');
                        if (items.length > 1) {
                            event.target.closest('.fc-jadwal-item').remove();
                        }
                    }
                });
            }

            rootBox.addEventListener('input', function () {
                if (!previewPanel.hidden) {
                    updatePreview();
                }
            });
            rootBox.addEventListener('change', function () {
                if (!previewPanel.hidden) {
                    updatePreview();
                }
            });
        })();
    </script>
    <?php
}

function fc_save_pelatihan_meta_box(int $post_id): void {
    if (!isset($_POST['fc_pelatihan_meta_nonce'])) {
        return;
    }

    $nonce = sanitize_text_field(wp_unslash($_POST['fc_pelatihan_meta_nonce']));
    if (!wp_verify_nonce($nonce, 'fc_save_pelatihan_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (get_post_type($post_id) !== 'pelatihan') {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $tax_map = [
        'fc_tax_sertifikasi' => 'jenis_sertifikasi',
        'fc_tax_kategori'    => 'kategori_pelatihan',
        'fc_tax_metode'      => 'metode_pelatihan',
        'fc_tax_lokasi'      => 'lokasi_pelatihan',
    ];

    foreach ($tax_map as $field_key => $taxonomy_name) {
        if (!isset($_POST[$field_key])) {
            continue;
        }
        $slug = sanitize_title(wp_unslash($_POST[$field_key]));
        if ($slug !== '' && term_exists($slug, $taxonomy_name)) {
            wp_set_object_terms($post_id, [$slug], $taxonomy_name, false);
        }
    }

    $subtitle          = isset($_POST['fc_subtitle']) ? sanitize_text_field(wp_unslash($_POST['fc_subtitle'])) : '';
    $tentang_pelatihan = isset($_POST['fc_tentang_pelatihan']) ? sanitize_textarea_field(wp_unslash($_POST['fc_tentang_pelatihan'])) : '';
    $tanggal_mulai     = isset($_POST['fc_tanggal_mulai']) ? sanitize_text_field(wp_unslash($_POST['fc_tanggal_mulai'])) : '';
    $durasi            = isset($_POST['fc_durasi']) ? sanitize_text_field(wp_unslash($_POST['fc_durasi'])) : '';
    $persyaratan       = isset($_POST['fc_persyaratan']) ? sanitize_textarea_field(wp_unslash($_POST['fc_persyaratan'])) : '';
    $fasilitas         = isset($_POST['fc_fasilitas']) ? sanitize_textarea_field(wp_unslash($_POST['fc_fasilitas'])) : '';
    $method            = isset($_POST['fc_training_method']) ? sanitize_textarea_field(wp_unslash($_POST['fc_training_method'])) : '';

    update_post_meta($post_id, 'fc_subtitle', $subtitle);
    update_post_meta($post_id, 'fc_tentang_pelatihan', $tentang_pelatihan);
    update_post_meta($post_id, 'fc_tanggal_mulai', $tanggal_mulai);
    update_post_meta($post_id, 'fc_durasi', $durasi);
    update_post_meta($post_id, 'fc_persyaratan', $persyaratan);
    update_post_meta($post_id, 'fc_fasilitas', $fasilitas);
    update_post_meta($post_id, 'fc_training_method', $method);

    $modul_juduls  = isset($_POST['fc_modul_judul']) && is_array($_POST['fc_modul_judul']) ? wp_unslash($_POST['fc_modul_judul']) : [];
    $modul_materis = isset($_POST['fc_modul_materi']) && is_array($_POST['fc_modul_materi']) ? wp_unslash($_POST['fc_modul_materi']) : [];
    $modul_items   = [];

    foreach ($modul_juduls as $index => $raw_judul) {
        $judul        = sanitize_text_field((string) $raw_judul);
        $materi_text  = isset($modul_materis[$index]) ? sanitize_textarea_field((string) $modul_materis[$index]) : '';
        $materi_lines = fc_parse_lines_to_array($materi_text);

        if ($judul !== '' || !empty($materi_lines)) {
            $modul_items[] = [
                'judul'  => $judul,
                'materi' => $materi_lines,
            ];
        }
    }

    update_post_meta($post_id, 'fc_modul_kurikulum', wp_slash(wp_json_encode($modul_items, JSON_UNESCAPED_UNICODE)));

    $jadwal_tanggals = isset($_POST['fc_jadwal_tanggal']) && is_array($_POST['fc_jadwal_tanggal']) ? wp_unslash($_POST['fc_jadwal_tanggal']) : [];
    $jadwal_waktus   = isset($_POST['fc_jadwal_waktu']) && is_array($_POST['fc_jadwal_waktu']) ? wp_unslash($_POST['fc_jadwal_waktu']) : [];
    $jadwal_kotas    = isset($_POST['fc_jadwal_kota']) && is_array($_POST['fc_jadwal_kota']) ? wp_unslash($_POST['fc_jadwal_kota']) : [];
    $jadwal_items    = [];

    foreach ($jadwal_tanggals as $index => $raw_tanggal) {
        $tanggal = sanitize_text_field((string) $raw_tanggal);
        $waktu   = isset($jadwal_waktus[$index]) ? sanitize_text_field((string) $jadwal_waktus[$index]) : '';
        $kota    = isset($jadwal_kotas[$index]) ? sanitize_text_field((string) $jadwal_kotas[$index]) : '';

        if ($tanggal !== '' || $waktu !== '' || $kota !== '') {
            $jadwal_items[] = [
                'tanggal' => $tanggal,
                'waktu'   => $waktu,
                'kota'    => $kota,
            ];
        }
    }

    update_post_meta($post_id, 'fc_jadwal_tersedia', wp_slash(wp_json_encode($jadwal_items, JSON_UNESCAPED_UNICODE)));
}
add_action('save_post_pelatihan', 'fc_save_pelatihan_meta_box');

function fc_render_admin_pelatihan_toast(): void {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'pelatihan') {
        return;
    }

    $message_code = isset($_GET['message']) ? absint($_GET['message']) : 0;
    $messages     = [
        1  => ['Pelatihan Diperbarui', 'Perubahan data program pelatihan berhasil disimpan.'],
        6  => ['Pelatihan Diterbitkan', 'Program pelatihan baru kini tampil di website Fresh Consultant.'],
        7  => ['Pelatihan Disimpan', 'Data program pelatihan berhasil disimpan.'],
        9  => ['Pelatihan Dijadwalkan', 'Program pelatihan berhasil dijadwalkan untuk terbit.'],
        10 => ['Draft Pelatihan Disimpan', 'Draft program pelatihan berhasil disimpan.'],
    ];

    if (!isset($messages[$message_code])) {
        return;
    }

    $toast_title   = $messages[$message_code][0];
    $toast_message = $messages[$message_code][1];
    ?>
    <style>
        .fc-admin-toast-root {
            position: fixed;
            top: 48px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 999999;
            width: calc(100% - 32px);
            max-width: 460px;
            pointer-events: none;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .fc-admin-toast {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 15px 16px;
            border-radius: 16px;
            background: #FFFFFF;
            box-shadow: 0 18px 44px rgba(0, 13, 39, 0.16), 0 2px 8px rgba(0, 13, 39, 0.06);
            pointer-events: auto;
            opacity: 0;
            transform: translateY(-16px);
            transition: opacity 0.28s ease, transform 0.28s ease;
        }
        .fc-admin-toast.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .fc-admin-toast-icon {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #DCFCE7;
            color: #16A34A;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .fc-admin-toast-content {
            flex: 1;
        }
        .fc-admin-toast-title {
            margin: 0 0 3px;
            font-size: 15px;
            font-weight: 700;
            color: #0F172A;
        }
        .fc-admin-toast-msg {
            margin: 0;
            font-size: 13.5px;
            color: #475569;
        }
        .fc-admin-toast-close {
            width: 32px;
            height: 32px;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: #64748B;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .fc-admin-toast-close:hover {
            background: #F1F5F9;
            color: #0F172A;
        }
    </style>
    <div class="fc-admin-toast-root" aria-live="polite">
        <div id="fc-admin-toast" class="fc-admin-toast" role="status">
            <span class="fc-admin-toast-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </span>
            <div class="fc-admin-toast-content">
                <p class="fc-admin-toast-title"><?php echo esc_html($toast_title); ?></p>
                <p class="fc-admin-toast-msg"><?php echo esc_html($toast_message); ?></p>
            </div>
            <button type="button" id="fc-admin-toast-close" class="fc-admin-toast-close" aria-label="<?php esc_attr_e('Tutup notifikasi', 'fresh-consultant'); ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
    </div>
    <script>
        (function () {
            var toast = document.getElementById('fc-admin-toast');
            var closeBtn = document.getElementById('fc-admin-toast-close');
            if (!toast) {
                return;
            }
            requestAnimationFrame(function () {
                toast.classList.add('is-visible');
            });
            var hideToast = function () {
                toast.classList.remove('is-visible');
            };
            var timer = setTimeout(hideToast, 5500);
            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    clearTimeout(timer);
                    hideToast();
                });
            }
        })();
    </script>
    <?php
}
add_action('admin_footer', 'fc_render_admin_pelatihan_toast');
