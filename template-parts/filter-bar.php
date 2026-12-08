<?php

if (!defined('ABSPATH')) {
    exit;
}

$fc_kategories = get_terms(['taxonomy' => 'kategori_pelatihan', 'hide_empty' => false]);
$fc_metodes    = get_terms(['taxonomy' => 'metode_pelatihan', 'hide_empty' => false]);
$fc_sertifs    = get_terms(['taxonomy' => 'jenis_sertifikasi', 'hide_empty' => false]);
$fc_lokasis    = get_terms(['taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false]);

$fc_dropdowns = [
    [
        'id'            => 'fc-filter-kategori',
        'name'          => 'kategori',
        'default_label' => __('Kategori', 'fresh-consultant'),
        'all_label'     => __('Semua Kategori', 'fresh-consultant'),
        'default_value' => '',
        'options'       => is_array($fc_kategories) ? array_map(static function ($term) {
            return ['value' => $term->slug, 'label' => $term->name];
        }, $fc_kategories) : [],
    ],
    [
        'id'            => 'fc-filter-metode',
        'name'          => 'metode',
        'default_label' => __('Metode', 'fresh-consultant'),
        'all_label'     => __('Semua Metode', 'fresh-consultant'),
        'default_value' => '',
        'options'       => is_array($fc_metodes) ? array_map(static function ($term) {
            return ['value' => $term->slug, 'label' => $term->name];
        }, $fc_metodes) : [],
    ],
    [
        'id'            => 'fc-filter-sertifikasi',
        'name'          => 'sertifikasi',
        'default_label' => __('Sertifikasi', 'fresh-consultant'),
        'all_label'     => __('Semua Jenis', 'fresh-consultant'),
        'default_value' => '',
        'options'       => is_array($fc_sertifs) ? array_map(static function ($term) {
            return ['value' => $term->slug, 'label' => $term->name];
        }, $fc_sertifs) : [],
    ],
    [
        'id'            => 'fc-filter-lokasi',
        'name'          => 'lokasi',
        'default_label' => __('Lokasi', 'fresh-consultant'),
        'all_label'     => __('Semua Lokasi', 'fresh-consultant'),
        'default_value' => '',
        'options'       => is_array($fc_lokasis) ? array_map(static function ($term) {
            return ['value' => $term->slug, 'label' => $term->name];
        }, $fc_lokasis) : [],
    ],
    [
        'id'            => 'fc-filter-orderby',
        'name'          => 'orderby',
        'default_label' => __('Urutkan', 'fresh-consultant'),
        'all_label'     => __('Terbaru', 'fresh-consultant'),
        'default_value' => 'terbaru',
        'options'       => [
            ['value' => 'tanggal_terdekat', 'label' => __('Jadwal Terdekat', 'fresh-consultant')],
            ['value' => 'judul_asc', 'label' => __('Judul A - Z', 'fresh-consultant')],
            ['value' => 'judul_desc', 'label' => __('Judul Z - A', 'fresh-consultant')],
            ['value' => 'terlama', 'label' => __('Terlama', 'fresh-consultant')],
        ],
    ],
];
?>
<section id="katalog-pelatihan" class="fc-filter-section" aria-label="<?php esc_attr_e('Pencarian dan Filter Pelatihan', 'fresh-consultant'); ?>">
    <div class="fc-container">
        <form id="fc-filter-form" class="fc-filter-form" role="search">
            <div class="fc-search-row">
                <div class="fc-search-input-wrap">
                    <label for="fc-filter-search" class="fc-sr-only"><?php esc_html_e('Cari pelatihan atau kompetensi', 'fresh-consultant'); ?></label>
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
                <?php foreach ($fc_dropdowns as $dropdown) : ?>
                    <?php $fc_menu_id = $dropdown['id'] . '-menu'; ?>
                    <div
                        class="fc-dropdown"
                        data-default-label="<?php echo esc_attr($dropdown['default_label']); ?>"
                        data-default-value="<?php echo esc_attr($dropdown['default_value']); ?>"
                    >
                        <input
                            type="hidden"
                            id="<?php echo esc_attr($dropdown['id']); ?>"
                            name="<?php echo esc_attr($dropdown['name']); ?>"
                            value="<?php echo esc_attr($dropdown['default_value']); ?>"
                        >
                        <button
                            type="button"
                            class="fc-dropdown-trigger"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                            aria-controls="<?php echo esc_attr($fc_menu_id); ?>"
                        >
                            <span class="fc-dropdown-label"><?php echo esc_html($dropdown['default_label']); ?></span>
                            <svg class="fc-dropdown-chevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        <ul id="<?php echo esc_attr($fc_menu_id); ?>" class="fc-dropdown-menu" role="listbox" hidden>
                            <li role="presentation">
                                <button
                                    type="button"
                                    class="fc-dropdown-option is-selected"
                                    role="option"
                                    aria-selected="true"
                                    data-value="<?php echo esc_attr($dropdown['default_value']); ?>"
                                    data-label="<?php echo esc_attr($dropdown['default_label']); ?>"
                                >
                                    <span><?php echo esc_html($dropdown['all_label']); ?></span>
                                    <svg class="fc-option-check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                </button>
                            </li>
                            <?php foreach ($dropdown['options'] as $opt) : ?>
                                <li role="presentation">
                                    <button
                                        type="button"
                                        class="fc-dropdown-option"
                                        role="option"
                                        aria-selected="false"
                                        data-value="<?php echo esc_attr($opt['value']); ?>"
                                        data-label="<?php echo esc_attr($opt['label']); ?>"
                                    >
                                        <span><?php echo esc_html($opt['label']); ?></span>
                                        <svg class="fc-option-check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>

                <button type="button" id="fc-filter-reset" class="fc-btn fc-btn-ghost" hidden>
                    <?php esc_html_e('Reset Filter', 'fresh-consultant'); ?>
                </button>
            </div>
        </form>

        <div id="fc-filter-status" class="fc-filter-status" role="status" aria-live="polite" hidden></div>
    </div>
</section>
