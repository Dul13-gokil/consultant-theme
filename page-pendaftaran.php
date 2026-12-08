<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$fc_prefill_title = isset($_GET['pelatihan']) ? sanitize_text_field(wp_unslash($_GET['pelatihan'])) : '';
$fc_all_trainings = get_posts([
    'post_type'      => 'pelatihan',
    'post_status'    => 'publish',
    'posts_per_page' => 50,
    'orderby'        => 'title',
    'order'          => 'ASC',
]);

$fc_metode_labels = [
    'offline' => __('Tatap Muka (Offline)', 'fresh-consultant'),
    'online'  => __('Kelas Daring (Online)', 'fresh-consultant'),
    'hybrid'  => __('Tatap Muka & Daring (Hybrid)', 'fresh-consultant'),
];

$fc_training_catalog = [];
foreach ($fc_all_trainings as $training_item) {
    $tid            = (int) $training_item->ID;
    $tmeta          = fc_get_pelatihan_meta($tid);
    $t_sert_terms   = get_the_terms($tid, 'jenis_sertifikasi');
    $t_kat_terms    = get_the_terms($tid, 'kategori_pelatihan');
    $t_metode_terms = get_the_terms($tid, 'metode_pelatihan');
    $t_lokasi_terms = get_the_terms($tid, 'lokasi_pelatihan');

    $t_sert_name   = (is_array($t_sert_terms) && !empty($t_sert_terms)) ? (string) $t_sert_terms[0]->name : '';
    $t_kat_name    = (is_array($t_kat_terms) && !empty($t_kat_terms)) ? (string) $t_kat_terms[0]->name : '';
    $t_metode_slug = (is_array($t_metode_terms) && !empty($t_metode_terms)) ? (string) $t_metode_terms[0]->slug : '';
    $t_metode_name = (is_array($t_metode_terms) && !empty($t_metode_terms)) ? (string) $t_metode_terms[0]->name : '';
    $t_lokasi_text = (is_array($t_lokasi_terms) && !empty($t_lokasi_terms)) ? implode(', ', wp_list_pluck($t_lokasi_terms, 'name')) : 'Yogyakarta';

    $t_first_sched = !empty($tmeta['jadwal_tersedia'][0]['tanggal']) ? (string) $tmeta['jadwal_tersedia'][0]['tanggal'] : '';
    $t_jadwal_main = $t_first_sched !== '' ? $t_first_sched : fc_format_indonesian_date($tmeta['tanggal_mulai']);
    $t_tentang     = $tmeta['tentang_pelatihan'] !== '' ? $tmeta['tentang_pelatihan'] : trim(wp_strip_all_tags($training_item->post_content));

    $fc_training_catalog[] = [
        'id'              => $tid,
        'title'           => (string) $training_item->post_title,
        'subtitle'        => $tmeta['subtitle'],
        'url'             => (string) get_permalink($tid),
        'sertifikasi'     => $t_sert_name,
        'kategori'        => $t_kat_name,
        'metode'          => $t_metode_name,
        'metode_label'    => $fc_metode_labels[$t_metode_slug] ?? ($t_metode_name !== '' ? $t_metode_name : 'Tatap Muka (Offline)'),
        'lokasi'          => $t_lokasi_text,
        'durasi'          => $tmeta['durasi'],
        'jadwal_utama'    => $t_jadwal_main !== '' ? $t_jadwal_main : 'Menyesuaikan Batch',
        'tentang'         => $t_tentang,
        'modul'           => $tmeta['modul_kurikulum'],
        'persyaratan'     => $tmeta['persyaratan'],
        'fasilitas'       => $tmeta['fasilitas'],
        'training_method' => $tmeta['training_method'],
        'jadwal_tersedia' => $tmeta['jadwal_tersedia'],
    ];
}
$fc_register_img = file_exists(FC_THEME_DIR . '/assets/images/register-engineer.jpg')
    ? FC_THEME_URI . '/assets/images/register-engineer.jpg'
    : FC_THEME_URI . '/assets/images/register-visual.svg';
?>
<main id="fc-main-content" class="fc-main fc-register-main">
    <section class="fc-register-section">
        <div class="fc-container">
            <div class="fc-register-shell">
                <div class="fc-register-aside">
                    <div class="fc-register-aside-copy">
                        <h1 class="fc-register-aside-title"><?php esc_html_e('Pendaftaran Pelatihan', 'fresh-consultant'); ?></h1>
                        <p class="fc-register-aside-subtitle">
                            <?php esc_html_e('Lengkapi data secara bertahap', 'fresh-consultant'); ?>
                        </p>
                    </div>
                    <img
                        class="fc-register-visual"
                        src="<?php echo esc_url($fc_register_img); ?>"
                        alt=""
                        width="360"
                        height="360"
                        fetchpriority="high"
                    >
                </div>

                <div class="fc-register-body">
                    <div class="fc-register-header">
                        <h2 class="fc-register-title"><?php esc_html_e('Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant'); ?></h2>
                        <div class="fc-progress-bars" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" id="fc-progress-bar">
                            <span class="fc-progress-segment is-active" data-step-bar="1"></span>
                            <span class="fc-progress-segment" data-step-bar="2"></span>
                            <span class="fc-progress-segment" data-step-bar="3"></span>
                        </div>
                        <div class="fc-progress-meta">
                            <span id="fc-step-counter"><?php esc_html_e('Langkah 1 dari 3', 'fresh-consultant'); ?></span>
                            <span id="fc-step-label"><?php esc_html_e('Kebutuhan Pelatihan', 'fresh-consultant'); ?></span>
                        </div>
                    </div>

                    <div id="fc-ms-alert" class="fc-form-alert" role="alert" aria-live="polite" hidden></div>

                    <form id="fc-multistep-form" class="fc-form" novalidate>
                        <?php wp_nonce_field('fc_ajax_nonce', 'nonce'); ?>
                        <input type="hidden" id="fc_ms_pelatihan_id" name="pelatihan_id" value="0">
                        <input type="hidden" name="tipe_form" value="multistep">
                        <input type="text" name="fc_website_hp" value="" class="fc-sr-only" tabindex="-1" autocomplete="off" aria-hidden="true">

                        <fieldset class="fc-step-panel is-active" data-step="1">
                            <legend class="fc-step-heading"><?php esc_html_e('Informasi Pelatihan', 'fresh-consultant'); ?></legend>

                            <div class="fc-field-grid">
                                <div class="fc-field fc-autocomplete-wrap">
                                    <label for="fc_ms_judul_pelatihan" class="fc-label">
                                        <?php esc_html_e('Judul Pelatihan', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="fc_ms_judul_pelatihan"
                                        name="judul_pelatihan"
                                        class="fc-input"
                                        value="<?php echo esc_attr($fc_prefill_title); ?>"
                                        placeholder="<?php esc_attr_e('Masukkan atau pilih judul pelatihan', 'fresh-consultant'); ?>"
                                        autocomplete="off"
                                        role="combobox"
                                        aria-autocomplete="list"
                                        aria-expanded="false"
                                        aria-controls="fc-judul-suggestions"
                                        required
                                    >
                                    <ul id="fc-judul-suggestions" class="fc-autocomplete-menu" role="listbox" hidden>
                                        <?php foreach ($fc_all_trainings as $training_post) : ?>
                                            <li role="presentation">
                                                <button type="button" class="fc-autocomplete-option" role="option" data-value="<?php echo esc_attr($training_post->post_title); ?>">
                                                    <?php echo esc_html($training_post->post_title); ?>
                                                </button>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <span class="fc-field-error" data-error-for="judul_pelatihan"></span>
                                </div>

                                <div class="fc-field">
                                    <label for="fc_ms_jumlah_peserta" class="fc-label">
                                        <?php esc_html_e('Jumlah Peserta', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
                                    </label>
                                    <input
                                        type="number"
                                        id="fc_ms_jumlah_peserta"
                                        name="jumlah_peserta"
                                        class="fc-input"
                                        min="1"
                                        step="1"
                                        placeholder="<?php esc_attr_e('Contoh: 10', 'fresh-consultant'); ?>"
                                        required
                                    >
                                    <span class="fc-field-error" data-error-for="jumlah_peserta"></span>
                                </div>
                            </div>

                            <div id="fc-ms-training-preview" class="fc-ms-preview-card" hidden>
                                <div class="fc-ms-preview-head">
                                    <div class="fc-ms-preview-badges" id="fc-ms-pv-badges"></div>
                                    <h3 class="fc-ms-preview-title" id="fc-ms-pv-title"></h3>
                                    <p class="fc-ms-preview-subtitle" id="fc-ms-pv-subtitle"></p>
                                    <div class="fc-ms-preview-meta">
                                        <span class="fc-ms-meta-chip">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2.5"></rect><line x1="16" y1="2.5" x2="16" y2="6"></line><line x1="8" y1="2.5" x2="8" y2="6"></line><line x1="3" y1="9.5" x2="21" y2="9.5"></line></svg>
                                            <span id="fc-ms-pv-jadwal">-</span>
                                        </span>
                                        <span class="fc-ms-meta-chip">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H19v19H7.5A2.5 2.5 0 0 1 5 18.5V4.5Z"></path><path d="M5 18.5A2.5 2.5 0 0 1 7.5 16H19"></path></svg>
                                            <span id="fc-ms-pv-metode">-</span>
                                        </span>
                                        <span class="fc-ms-meta-chip">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5.5-8 11.5-8 11.5S4 15.5 4 10a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="2.8"></circle></svg>
                                            <span id="fc-ms-pv-lokasi">-</span>
                                        </span>
                                    </div>
                                    <div class="fc-ms-preview-controls">
                                        <button type="button" id="fc-ms-preview-toggle" class="fc-ms-preview-toggle" aria-expanded="false" aria-controls="fc-ms-preview-details">
                                            <span><?php esc_html_e('Lihat Detail Kurikulum & Jadwal', 'fresh-consultant'); ?></span>
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <a id="fc-ms-pv-link" class="fc-ms-preview-link" href="#" target="_blank" rel="noopener noreferrer">
                                            <?php esc_html_e('Buka Halaman Detail', 'fresh-consultant'); ?>
                                        </a>
                                    </div>
                                </div>
                                <div id="fc-ms-preview-details" class="fc-ms-preview-details" hidden>
                                    <div class="fc-ms-pv-block">
                                        <h4><?php esc_html_e('Tentang Pelatihan', 'fresh-consultant'); ?></h4>
                                        <p id="fc-ms-pv-tentang"></p>
                                    </div>
                                    <div class="fc-ms-pv-block">
                                        <h4><?php esc_html_e('Modul yang Dipelajari', 'fresh-consultant'); ?></h4>
                                        <div id="fc-ms-pv-moduls"></div>
                                    </div>
                                    <div class="fc-ms-pv-block">
                                        <h4><?php esc_html_e('Persyaratan Peserta', 'fresh-consultant'); ?></h4>
                                        <ul id="fc-ms-pv-persyaratan" class="fc-ms-pv-list"></ul>
                                    </div>
                                    <div class="fc-ms-pv-block">
                                        <h4><?php esc_html_e('Fasilitas', 'fresh-consultant'); ?></h4>
                                        <ul id="fc-ms-pv-fasilitas" class="fc-ms-pv-list"></ul>
                                    </div>
                                    <div class="fc-ms-pv-block">
                                        <h4><?php esc_html_e('Training Method', 'fresh-consultant'); ?></h4>
                                        <ul id="fc-ms-pv-method" class="fc-ms-pv-list"></ul>
                                    </div>
                                    <div class="fc-ms-pv-block">
                                        <h4><?php esc_html_e('Jadwal Pelatihan Tersedia', 'fresh-consultant'); ?></h4>
                                        <div id="fc-ms-pv-jadwal-table"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="fc-field">
                                <label for="fc_ms_nama_perusahaan" class="fc-label">
                                    <?php esc_html_e('Nama Perusahaan', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="fc_ms_nama_perusahaan"
                                    name="nama_perusahaan"
                                    class="fc-input"
                                    placeholder="<?php esc_attr_e('Masukkan nama perusahaan', 'fresh-consultant'); ?>"
                                    required
                                >
                                <span class="fc-field-error" data-error-for="nama_perusahaan"></span>
                            </div>

                            <div class="fc-step-actions fc-step-actions-end">
                                <button type="button" class="fc-btn fc-btn-primary fc-next-step">
                                    <span><?php esc_html_e('Selanjutnya', 'fresh-consultant'); ?></span>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                </button>
                            </div>
                        </fieldset>

                        <fieldset class="fc-step-panel" data-step="2" hidden>
                            <legend class="fc-step-heading"><?php esc_html_e('Data Penanggung Jawab & Kontak', 'fresh-consultant'); ?></legend>

                            <div class="fc-field">
                                <label for="fc_ms_nama_lengkap" class="fc-label">
                                    <?php esc_html_e('Nama Lengkap', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="fc_ms_nama_lengkap"
                                    name="nama_lengkap"
                                    class="fc-input"
                                    placeholder="<?php esc_attr_e('Masukkan nama lengkap Anda', 'fresh-consultant'); ?>"
                                    required
                                >
                                <span class="fc-field-error" data-error-for="nama_lengkap"></span>
                            </div>

                            <div class="fc-field-grid">
                                <div class="fc-field">
                                    <label for="fc_ms_email" class="fc-label">
                                        <?php esc_html_e('Email', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
                                    </label>
                                    <input
                                        type="email"
                                        id="fc_ms_email"
                                        name="email"
                                        class="fc-input"
                                        placeholder="<?php esc_attr_e('email@perusahaan.com', 'fresh-consultant'); ?>"
                                        required
                                    >
                                    <span class="fc-field-error" data-error-for="email"></span>
                                </div>

                                <div class="fc-field">
                                    <label for="fc_ms_nomor_wa" class="fc-label">
                                        <?php esc_html_e('Nomor WhatsApp', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
                                    </label>
                                    <input
                                        type="tel"
                                        id="fc_ms_nomor_wa"
                                        name="nomor_wa"
                                        class="fc-input"
                                        placeholder="<?php esc_attr_e('Contoh: 081234567890', 'fresh-consultant'); ?>"
                                        required
                                    >
                                    <span class="fc-field-error" data-error-for="nomor_wa"></span>
                                </div>
                            </div>

                            <div class="fc-step-actions">
                                <button type="button" class="fc-btn fc-btn-outline fc-prev-step">
                                    <?php esc_html_e('Kembali', 'fresh-consultant'); ?>
                                </button>
                                <button type="button" class="fc-btn fc-btn-primary fc-next-step">
                                    <?php esc_html_e('Selanjutnya', 'fresh-consultant'); ?>
                                </button>
                            </div>
                        </fieldset>

                        <fieldset class="fc-step-panel" data-step="3" hidden>
                            <legend class="fc-step-heading"><?php esc_html_e('Informasi Tambahan & Konfirmasi', 'fresh-consultant'); ?></legend>

                            <div class="fc-field">
                                <span id="fc_ms_sumber_label" class="fc-label">
                                    <?php esc_html_e('Sumber Informasi', 'fresh-consultant'); ?>
                                </span>
                                <div class="fc-dropdown fc-dropdown-full" id="fc-ms-sumber-dropdown" data-default-label="<?php esc_attr_e('Pilih sumber informasi', 'fresh-consultant'); ?>" data-default-value="">
                                    <input type="hidden" id="fc_ms_sumber_info" name="sumber_info" value="">
                                    <button
                                        type="button"
                                        class="fc-dropdown-trigger fc-dropdown-trigger-input"
                                        aria-labelledby="fc_ms_sumber_label"
                                        aria-haspopup="listbox"
                                        aria-expanded="false"
                                        aria-controls="fc-ms-sumber-menu"
                                    >
                                        <span class="fc-dropdown-label"><?php esc_html_e('Pilih sumber informasi', 'fresh-consultant'); ?></span>
                                        <svg class="fc-dropdown-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <ul id="fc-ms-sumber-menu" class="fc-dropdown-menu" role="listbox" hidden>
                                        <?php
                                        $fc_sumber_options = [
                                            'Google Search',
                                            'Instagram / Media Sosial',
                                            'Rekomendasi Rekan Kerja',
                                            'Email Penawaran',
                                            'Lainnya',
                                        ];
                                        foreach ($fc_sumber_options as $sumber_opt) :
                                            ?>
                                            <li role="presentation">
                                                <button type="button" class="fc-dropdown-option" role="option" aria-selected="false" data-value="<?php echo esc_attr($sumber_opt); ?>" data-label="<?php echo esc_attr($sumber_opt); ?>">
                                                    <span><?php echo esc_html($sumber_opt); ?></span>
                                                    <svg class="fc-option-check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                </button>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <span class="fc-field-error" data-error-for="sumber_info"></span>
                            </div>

                            <div class="fc-field">
                                <label for="fc_ms_pesan" class="fc-label">
                                    <?php esc_html_e('Pesan / Catatan Tambahan', 'fresh-consultant'); ?>
                                </label>
                                <textarea
                                    id="fc_ms_pesan"
                                    name="pesan"
                                    class="fc-input fc-textarea"
                                    rows="3"
                                    placeholder="<?php esc_attr_e('Tuliskan preferensi jadwal, lokasi, atau catatan lainnya...', 'fresh-consultant'); ?>"
                                ></textarea>
                                <span class="fc-field-error" data-error-for="pesan"></span>
                            </div>

                            <div class="fc-summary-box" aria-label="<?php esc_attr_e('Ringkasan Pendaftaran', 'fresh-consultant'); ?>">
                                <h3 class="fc-summary-title"><?php esc_html_e('Ringkasan Data', 'fresh-consultant'); ?></h3>
                                <dl class="fc-summary-list">
                                    <div>
                                        <dt><?php esc_html_e('Pelatihan', 'fresh-consultant'); ?></dt>
                                        <dd id="fc-summary-judul">-</dd>
                                    </div>
                                    <div>
                                        <dt><?php esc_html_e('Jumlah Peserta', 'fresh-consultant'); ?></dt>
                                        <dd id="fc-summary-peserta">-</dd>
                                    </div>
                                    <div>
                                        <dt><?php esc_html_e('Perusahaan', 'fresh-consultant'); ?></dt>
                                        <dd id="fc-summary-perusahaan">-</dd>
                                    </div>
                                    <div>
                                        <dt><?php esc_html_e('Kontak', 'fresh-consultant'); ?></dt>
                                        <dd id="fc-summary-kontak">-</dd>
                                    </div>
                                    <div id="fc-summary-schedule-row" hidden>
                                        <dt><?php esc_html_e('Jadwal Terdekat', 'fresh-consultant'); ?></dt>
                                        <dd id="fc-summary-jadwal">-</dd>
                                    </div>
                                    <div id="fc-summary-mode-row" hidden>
                                        <dt><?php esc_html_e('Metode & Lokasi', 'fresh-consultant'); ?></dt>
                                        <dd id="fc-summary-mode">-</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="fc-step-actions">
                                <button type="button" class="fc-btn fc-btn-outline fc-prev-step">
                                    <?php esc_html_e('Kembali', 'fresh-consultant'); ?>
                                </button>
                                <button type="submit" id="fc-ms-submit-btn" class="fc-btn fc-btn-primary">
                                    <?php esc_html_e('Kirim Pendaftaran', 'fresh-consultant'); ?>
                                </button>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>
<script type="application/json" id="fc-training-catalog-data"><?php echo wp_json_encode($fc_training_catalog, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
<?php
get_footer();
