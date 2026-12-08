<?php

if (!defined('ABSPATH')) {
    exit;
}

$fc_kategories = get_terms(['taxonomy' => 'kategori_pelatihan', 'hide_empty' => false]);
$fc_metodes    = get_terms(['taxonomy' => 'metode_pelatihan', 'hide_empty' => false]);
$fc_sertifs    = get_terms(['taxonomy' => 'jenis_sertifikasi', 'hide_empty' => false]);
$fc_lokasis    = get_terms(['taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false]);
$fc_chevron    = '<svg class="fc-select-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>';
?>
<section id="katalog-pelatihan" class="fc-filter-section" aria-label="<?php esc_attr_e('Pencarian dan Filter Pelatihan', 'fresh-consultant'); ?>">
    <div class="fc-container">
        <form id="fc-filter-form" class="fc-filter-form" role="search">
            <div class="fc-search-row">
                <div class="fc-search-input-wrap">
                    <label for="fc-filter-search" class="fc-sr-only"><?php esc_html_e('Cari pelatihan atau sertifikasi', 'fresh-consultant'); ?></label>
                    <svg class="fc-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="search"
                        id="fc-filter-search"
                        name="search"
                        class="fc-search-input"
                        placeholder="<?php esc_attr_e('Cari pelatihan atau kompetensi...', 'fresh-consultant'); ?>"
                        autocomplete="off"
                    >
                </div>
                <button type="submit" class="fc-btn fc-btn-primary fc-search-submit">
                    <?php esc_html_e('Cari Pelatihan', 'fresh-consultant'); ?>
                </button>
            </div>

            <div class="fc-filter-row">
                <div class="fc-select-wrap">
                    <label for="fc-filter-kategori" class="fc-sr-only"><?php esc_html_e('Kategori', 'fresh-consultant'); ?></label>
                    <select id="fc-filter-kategori" name="kategori" class="fc-select">
                        <option value=""><?php esc_html_e('Kategori', 'fresh-consultant'); ?></option>
                        <?php if (is_array($fc_kategories)) : ?>
                            <?php foreach ($fc_kategories as $term) : ?>
                                <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <?php echo $fc_chevron; ?>
                </div>

                <div class="fc-select-wrap">
                    <label for="fc-filter-metode" class="fc-sr-only"><?php esc_html_e('Metode', 'fresh-consultant'); ?></label>
                    <select id="fc-filter-metode" name="metode" class="fc-select">
                        <option value=""><?php esc_html_e('Metode', 'fresh-consultant'); ?></option>
                        <?php if (is_array($fc_metodes)) : ?>
                            <?php foreach ($fc_metodes as $term) : ?>
                                <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <?php echo $fc_chevron; ?>
                </div>

                <div class="fc-select-wrap">
                    <label for="fc-filter-sertifikasi" class="fc-sr-only"><?php esc_html_e('Sertifikasi', 'fresh-consultant'); ?></label>
                    <select id="fc-filter-sertifikasi" name="sertifikasi" class="fc-select">
                        <option value=""><?php esc_html_e('Sertifikasi', 'fresh-consultant'); ?></option>
                        <?php if (is_array($fc_sertifs)) : ?>
                            <?php foreach ($fc_sertifs as $term) : ?>
                                <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <?php echo $fc_chevron; ?>
                </div>

                <div class="fc-select-wrap">
                    <label for="fc-filter-lokasi" class="fc-sr-only"><?php esc_html_e('Lokasi', 'fresh-consultant'); ?></label>
                    <select id="fc-filter-lokasi" name="lokasi" class="fc-select">
                        <option value=""><?php esc_html_e('Lokasi', 'fresh-consultant'); ?></option>
                        <?php if (is_array($fc_lokasis)) : ?>
                            <?php foreach ($fc_lokasis as $term) : ?>
                                <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <?php echo $fc_chevron; ?>
                </div>

                <div class="fc-select-wrap">
                    <label for="fc-filter-orderby" class="fc-sr-only"><?php esc_html_e('Urutkan', 'fresh-consultant'); ?></label>
                    <select id="fc-filter-orderby" name="orderby" class="fc-select">
                        <option value="terbaru"><?php esc_html_e('Urutkan', 'fresh-consultant'); ?></option>
                        <option value="tanggal_terdekat"><?php esc_html_e('Jadwal Terdekat', 'fresh-consultant'); ?></option>
                        <option value="judul_asc"><?php esc_html_e('Judul A - Z', 'fresh-consultant'); ?></option>
                        <option value="judul_desc"><?php esc_html_e('Judul Z - A', 'fresh-consultant'); ?></option>
                        <option value="terlama"><?php esc_html_e('Terlama', 'fresh-consultant'); ?></option>
                    </select>
                    <?php echo $fc_chevron; ?>
                </div>

                <button type="button" id="fc-filter-reset" class="fc-btn fc-btn-ghost" hidden>
                    <?php esc_html_e('Reset Filter', 'fresh-consultant'); ?>
                </button>
            </div>
        </form>

        <div id="fc-filter-status" class="fc-filter-status" role="status" aria-live="polite" hidden></div>
    </div>
</section>
