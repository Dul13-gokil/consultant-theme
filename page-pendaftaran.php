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
<?php
get_footer();
