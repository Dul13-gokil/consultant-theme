<?php
/*
Template Name: Tentang Kami
*/

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$fc_registration_url = fc_get_registration_page_url();
$fc_contact_url      = fc_get_page_url_by_slug('kontak');
$fc_photo_url        = file_exists(FC_THEME_DIR . '/assets/images/pelatihan-card.jpg')
    ? FC_THEME_URI . '/assets/images/pelatihan-card.jpg'
    : FC_THEME_URI . '/assets/images/card-placeholder.svg';
?>
<main id="fc-main-content" class="fc-main fc-inner-main">
    <section class="fc-page-banner">
        <div class="fc-container">
            <p class="fc-page-kicker"><?php esc_html_e('Profil Perusahaan', 'fresh-consultant'); ?></p>
            <h1 class="fc-page-title"><?php esc_html_e('Tentang PT Fresh Galang Mandiri', 'fresh-consultant'); ?></h1>
            <p class="fc-page-lead">
                <?php esc_html_e('Fresh Consultant adalah penyelenggara pembinaan, sertifikasi kompetensi, dan pelatihan peningkatan SDM bidang K3, manajemen mutu, lingkungan, serta kepemimpinan berbasis di Yogyakarta.', 'fresh-consultant'); ?>
            </p>
        </div>
    </section>

    <section class="fc-inner-section">
        <div class="fc-container fc-about-grid">
            <div class="fc-about-media">
                <img
                    src="<?php echo esc_url($fc_photo_url); ?>"
                    alt="<?php esc_attr_e('Tim Instruktur dan Praktisi Fresh Consultant', 'fresh-consultant'); ?>"
                    width="600"
                    height="440"
                    fetchpriority="high"
                >
            </div>
            <div class="fc-about-copy">
                <h2 class="fc-detail-heading"><?php esc_html_e('Komitmen Pengembangan Kompetensi', 'fresh-consultant'); ?></h2>
                <p>
                    <?php esc_html_e('PT Fresh Galang Mandiri (Fresh Consultant) membantu perusahaan dan tenaga kerja memenuhi standar keselamatan kerja, kepatuhan regulasi nasional, serta sistem manajemen internasional melalui pendekatan belajar aplikatif.', 'fresh-consultant'); ?>
                </p>
                <p>
                    <?php esc_html_e('Program tersedia dalam format Tatap Muka (Offline), Kelas Daring (Online), maupun Hybrid untuk kebutuhan Public Training maupun In-House Training di seluruh Indonesia.', 'fresh-consultant'); ?>
                </p>

                <div class="fc-about-badges">
                    <div class="fc-about-badge-item">
                        <span class="fc-about-badge-caption"><?php esc_html_e('Terdaftar di', 'fresh-consultant'); ?></span>
                        <img src="<?php echo esc_url(FC_THEME_URI . '/assets/images/badge-alpk3.png'); ?>" alt="<?php esc_attr_e('ALPK3 Indonesia', 'fresh-consultant'); ?>" width="140" height="50">
                    </div>
                    <div class="fc-about-badge-item">
                        <span class="fc-about-badge-caption"><?php esc_html_e('Tersertifikasi', 'fresh-consultant'); ?></span>
                        <div class="fc-iso-row">
                            <img src="<?php echo esc_url(FC_THEME_URI . '/assets/images/badge-iso-9001.png'); ?>" alt="<?php esc_attr_e('ISO 9001:2015', 'fresh-consultant'); ?>" width="48" height="48">
                            <img src="<?php echo esc_url(FC_THEME_URI . '/assets/images/badge-iso-45001.png'); ?>" alt="<?php esc_attr_e('ISO 45001:2018', 'fresh-consultant'); ?>" width="48" height="48">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="fc-inner-section fc-inner-tinted">
        <div class="fc-container">
            <h2 class="fc-section-title fc-mb-24"><?php esc_html_e('Layanan Utama Kami', 'fresh-consultant'); ?></h2>
            <div class="fc-pillars-grid">
                <article class="fc-pillar-card">
                    <h3><?php esc_html_e('Pembinaan & Sertifikasi KEMNAKER RI', 'fresh-consultant'); ?></h3>
                    <p><?php esc_html_e('Program resmi seperti Ahli K3 Umum, Ahli K3 Listrik, Auditor SMK3, TKBT, Operator Forklift, dan Petugas P3K sesuai regulasi Kementerian Ketenagakerjaan.', 'fresh-consultant'); ?></p>
                </article>
                <article class="fc-pillar-card">
                    <h3><?php esc_html_e('Sertifikasi Profesi BNSP', 'fresh-consultant'); ?></h3>
                    <p><?php esc_html_e('Pembekalan berbasis SKKNI dan uji kompetensi bersama asesor berlisensi BNSP untuk bidang lingkungan hidup, SDM, dan keselamatan kerja.', 'fresh-consultant'); ?></p>
                </article>
                <article class="fc-pillar-card">
                    <h3><?php esc_html_e('Pelatihan Korporasi & Sistem Manajemen', 'fresh-consultant'); ?></h3>
                    <p><?php esc_html_e('Workshop praktis ISO 9001, ISO 14001, ISO 45001, HIRADC & JSA, pengelolaan limbah B3, KPI, hingga kepemimpinan operasional.', 'fresh-consultant'); ?></p>
                </article>
            </div>
            <div class="fc-cta-strip">
                <div>
                    <h3><?php esc_html_e('Butuh Program Pelatihan untuk Tim Anda?', 'fresh-consultant'); ?></h3>
                    <p><?php esc_html_e('Konsultasikan jadwal public training atau penawaran in-house bersama tim Fresh Consultant.', 'fresh-consultant'); ?></p>
                </div>
                <div class="fc-cta-strip-actions">
                    <a class="fc-btn fc-btn-primary" href="<?php echo esc_url($fc_registration_url); ?>"><?php esc_html_e('Daftarkan Pelatihan', 'fresh-consultant'); ?></a>
                    <a class="fc-btn fc-btn-outline" href="<?php echo esc_url($fc_contact_url); ?>"><?php esc_html_e('Hubungi Kami', 'fresh-consultant'); ?></a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
