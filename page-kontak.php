<?php
/*
Template Name: Kontak
*/

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main id="fc-main-content" class="fc-main fc-inner-main">
    <section class="fc-page-banner">
        <div class="fc-container">
            <p class="fc-page-kicker"><?php esc_html_e('Hubungi Kami', 'fresh-consultant'); ?></p>
            <h1 class="fc-page-title"><?php esc_html_e('Kontak PT Fresh Galang Mandiri', 'fresh-consultant'); ?></h1>
            <p class="fc-page-lead">
                <?php esc_html_e('Tim konsultasi kami siap membantu informasi jadwal pelatihan, sertifikasi KEMNAKER RI & BNSP, serta penawaran in-house training.', 'fresh-consultant'); ?>
            </p>
        </div>
    </section>

    <section class="fc-inner-section">
        <div class="fc-container fc-contact-page-grid">
            <div class="fc-contact-info-card">
                <h2 class="fc-detail-heading"><?php esc_html_e('Informasi Kantor', 'fresh-consultant'); ?></h2>
                <p class="fc-contact-company"><?php esc_html_e('PT FRESH GALANG MANDIRI (Fresh Consultant)', 'fresh-consultant'); ?></p>

                <ul class="fc-contact-details-list">
                    <li>
                        <strong><?php esc_html_e('Alamat Kantor', 'fresh-consultant'); ?></strong>
                        <span><?php esc_html_e('No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'fresh-consultant'); ?></span>
                    </li>
                    <li>
                        <strong><?php esc_html_e('Telepon', 'fresh-consultant'); ?></strong>
                        <a href="tel:+622744221986">(0274) 422-1986</a>
                    </li>
                    <li>
                        <strong><?php esc_html_e('Email', 'fresh-consultant'); ?></strong>
                        <a href="mailto:fresh_consultant@yahoo.com">fresh_consultant@yahoo.com</a>
                    </li>
                    <li>
                        <strong><?php esc_html_e('Jam Operasional', 'fresh-consultant'); ?></strong>
                        <span><?php esc_html_e('Senin - Jumat, 08.00 - 17.00 WIB', 'fresh-consultant'); ?></span>
                    </li>
                </ul>

                <div class="fc-contact-quick-links">
                    <a class="fc-btn fc-btn-outline" href="https://maps.google.com/?q=Nitikan+Jaya+Residence+Sorosutan+Umbulharjo+Yogyakarta" target="_blank" rel="noopener noreferrer">
                        <?php esc_html_e('Buka di Google Maps', 'fresh-consultant'); ?>
                    </a>
                    <a class="fc-btn fc-btn-primary" href="<?php echo esc_url(fc_get_registration_page_url()); ?>">
                        <?php esc_html_e('Ke Form Pendaftaran', 'fresh-consultant'); ?>
                    </a>
                </div>
            </div>

            <div class="fc-sidebar-card">
                <h2 class="fc-detail-heading"><?php esc_html_e('Kirim Pesan atau Pertanyaan', 'fresh-consultant'); ?></h2>

                <div id="fc-sidebar-alert" class="fc-form-alert" role="alert" aria-live="polite" hidden></div>

                <form id="fc-quick-register-form" class="fc-form" novalidate>
                    <?php wp_nonce_field('fc_ajax_nonce', 'nonce'); ?>
                    <input type="hidden" name="pelatihan_id" value="0">
                    <input type="hidden" name="tipe_form" value="quick_sidebar">
                    <input type="hidden" name="sumber_info" value="Halaman Kontak">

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
                        <input type="text" id="fc_qs_nama_perusahaan" name="nama_perusahaan" class="fc-input" placeholder="<?php esc_attr_e('Nama perusahaan / instansi Anda', 'fresh-consultant'); ?>" required>
                        <span class="fc-field-error" data-error-for="nama_perusahaan"></span>
                    </div>

                    <div class="fc-field-grid">
                        <div class="fc-field">
                            <label for="fc_qs_email" class="fc-label">
                                <?php esc_html_e('Email', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
                            </label>
                            <input type="email" id="fc_qs_email" name="email" class="fc-input" placeholder="<?php esc_attr_e('Masukkan email Anda', 'fresh-consultant'); ?>" required>
                            <span class="fc-field-error" data-error-for="email"></span>
                        </div>

                        <div class="fc-field">
                            <label for="fc_qs_nomor_wa" class="fc-label">
                                <?php esc_html_e('No Hp / WhatsApp', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
                            </label>
                            <input type="tel" id="fc_qs_nomor_wa" name="nomor_wa" class="fc-input" placeholder="<?php esc_attr_e('Contoh: 081234567890', 'fresh-consultant'); ?>" required>
                            <span class="fc-field-error" data-error-for="nomor_wa"></span>
                        </div>
                    </div>

                    <div class="fc-field">
                        <label for="fc_qs_judul_pelatihan" class="fc-label">
                            <?php esc_html_e('Topik / Pelatihan yang Diminati', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
                        </label>
                        <input type="text" id="fc_qs_judul_pelatihan" name="judul_pelatihan" class="fc-input" value="<?php esc_attr_e('Konsultasi Program Pelatihan', 'fresh-consultant'); ?>" placeholder="<?php esc_attr_e('Contoh: In-House Training Ahli K3 Umum', 'fresh-consultant'); ?>" required>
                        <span class="fc-field-error" data-error-for="judul_pelatihan"></span>
                    </div>

                    <div class="fc-field">
                        <label for="fc_qs_pesan" class="fc-label">
                            <?php esc_html_e('Pesan', 'fresh-consultant'); ?> <span class="fc-required" aria-hidden="true">*</span>
                        </label>
                        <textarea id="fc_qs_pesan" name="pesan" class="fc-input fc-textarea" rows="4" placeholder="<?php esc_attr_e('Tuliskan pertanyaan atau kebutuhan pelatihan Anda...', 'fresh-consultant'); ?>" required></textarea>
                        <span class="fc-field-error" data-error-for="pesan"></span>
                    </div>

                    <button type="submit" id="fc-qs-submit-btn" class="fc-btn fc-btn-primary fc-btn-full">
                        <?php esc_html_e('Kirim Pesan', 'fresh-consultant'); ?>
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
