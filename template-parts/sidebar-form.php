<?php

if (!defined('ABSPATH')) {
    exit;
}

$fc_post_id = isset($args['post_id']) ? absint($args['post_id']) : get_the_ID();
$fc_title   = $fc_post_id > 0 ? get_the_title($fc_post_id) : '';
?>
<aside id="fc-sidebar-register" class="fc-sidebar-card" aria-labelledby="fc-sidebar-form-title">
    <h2 id="fc-sidebar-form-title" class="fc-sr-only">
        <?php esc_html_e('Form Pendaftaran Cepat', 'fresh-consultant'); ?>
    </h2>

    <div id="fc-sidebar-alert" class="fc-form-alert" role="alert" aria-live="polite" hidden></div>

    <form id="fc-quick-register-form" class="fc-form" novalidate>
        <?php wp_nonce_field('fc_ajax_nonce', 'nonce'); ?>
        <input type="hidden" name="pelatihan_id" value="<?php echo esc_attr((string) $fc_post_id); ?>">
        <input type="hidden" name="tipe_form" value="quick_sidebar">
        <input type="hidden" name="sumber_info" value="Website Detail Pelatihan">
        <input type="text" name="fc_website_hp" value="" class="fc-sr-only" tabindex="-1" autocomplete="off" aria-hidden="true">

        <div class="fc-field">
            <label for="fc_qs_nama_lengkap" class="fc-label">
                <?php esc_html_e('Nama Lengkap', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
            </label>
            <input type="text" id="fc_qs_nama_lengkap" name="nama_lengkap" class="fc-input" placeholder="<?php esc_attr_e('Masukkan nama lengkap Anda', 'fresh-consultant'); ?>" required>
            <span class="fc-field-error" data-error-for="nama_lengkap"></span>
        </div>

        <div class="fc-field">
            <label for="fc_qs_nama_perusahaan" class="fc-label">
                <?php esc_html_e('Nama Perusahaan', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
            </label>
            <input type="text" id="fc_qs_nama_perusahaan" name="nama_perusahaan" class="fc-input" placeholder="<?php esc_attr_e('Masukkan nama perusahaan', 'fresh-consultant'); ?>" required>
            <span class="fc-field-error" data-error-for="nama_perusahaan"></span>
        </div>

        <div class="fc-field">
            <label for="fc_qs_email" class="fc-label">
                <?php esc_html_e('Email', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
            </label>
            <input type="email" id="fc_qs_email" name="email" class="fc-input" placeholder="<?php esc_attr_e('Masukkan email Anda', 'fresh-consultant'); ?>" required>
            <span class="fc-field-error" data-error-for="email"></span>
        </div>

        <div class="fc-field">
            <label for="fc_qs_nomor_wa" class="fc-label">
                <?php esc_html_e('No Hp', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
            </label>
            <input type="tel" id="fc_qs_nomor_wa" name="nomor_wa" class="fc-input" placeholder="<?php esc_attr_e('Masukkan nomor HP Anda', 'fresh-consultant'); ?>" required>
            <span class="fc-field-error" data-error-for="nomor_wa"></span>
        </div>

        <div class="fc-field">
            <label for="fc_qs_judul_pelatihan" class="fc-label">
                <?php esc_html_e('Judul Pelatihan', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
            </label>
            <div class="fc-input-locked-wrap">
                <input type="text" id="fc_qs_judul_pelatihan" name="judul_pelatihan" class="fc-input fc-input-locked" value="<?php echo esc_attr($fc_title); ?>" readonly aria-readonly="true" required>
                <span class="fc-input-lock-icon" aria-hidden="true" title="<?php esc_attr_e('Pelatihan terkunci sesuai halaman ini', 'fresh-consultant'); ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </span>
            </div>
            <span class="fc-field-error" data-error-for="judul_pelatihan"></span>
        </div>

        <div class="fc-field">
            <label for="fc_qs_pesan" class="fc-label">
                <?php esc_html_e('Pesan', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
            </label>
            <input type="text" id="fc_qs_pesan" name="pesan" class="fc-input" placeholder="<?php esc_attr_e('Tulis pesan Anda', 'fresh-consultant'); ?>" required>
            <span class="fc-field-error" data-error-for="pesan"></span>
        </div>

        <button type="submit" id="fc-qs-submit-btn" class="fc-btn fc-btn-primary fc-btn-full">
            <?php esc_html_e('Daftar Pelatihan Sekarang', 'fresh-consultant'); ?>
        </button>
    </form>
</aside>
