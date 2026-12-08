<?php

if (!defined('ABSPATH')) {
    exit;
}

function fc_get_localized_ajax_data(): array {
    return [
        'ajaxUrl'        => admin_url('admin-ajax.php'),
        'homeUrl'        => home_url('/'),
        'nonce'          => wp_create_nonce('fc_ajax_nonce'),
        'filterAction'   => 'fc_filter_pelatihan',
        'registerAction' => 'fc_submit_registration',
    ];
}

function fc_enqueue_assets(): void {
    wp_enqueue_style(
        'fc-google-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'fc-theme-style',
        get_stylesheet_uri(),
        [],
        FC_THEME_VERSION
    );

    $main_css_path = FC_THEME_DIR . '/assets/css/main.css';
    if (file_exists($main_css_path)) {
        wp_enqueue_style(
            'fc-main-style',
            FC_THEME_URI . '/assets/css/main.css',
            ['fc-google-fonts', 'fc-theme-style'],
            (string) filemtime($main_css_path)
        );
    }

    $ajax_data = fc_get_localized_ajax_data();

    $filter_js_path = FC_THEME_DIR . '/assets/js/filter.js';
    if ((is_front_page() || is_home() || is_post_type_archive('pelatihan')) && file_exists($filter_js_path)) {
        wp_enqueue_script(
            'fc-filter-script',
            FC_THEME_URI . '/assets/js/filter.js',
            [],
            (string) filemtime($filter_js_path),
            true
        );
        wp_localize_script('fc-filter-script', 'fcAjax', $ajax_data);
    }

    $detail_js_path = FC_THEME_DIR . '/assets/js/detail.js';
    if ((is_singular('pelatihan') || is_page_template('page-kontak.php') || is_page('kontak')) && file_exists($detail_js_path)) {
        wp_enqueue_script(
            'fc-detail-script',
            FC_THEME_URI . '/assets/js/detail.js',
            [],
            (string) filemtime($detail_js_path),
            true
        );
        wp_localize_script('fc-detail-script', 'fcAjax', $ajax_data);
    }

    $multistep_js_path = FC_THEME_DIR . '/assets/js/multistep-form.js';
    if ((is_page_template('page-pendaftaran.php') || is_page('pendaftaran')) && file_exists($multistep_js_path)) {
        wp_enqueue_script(
            'fc-multistep-script',
            FC_THEME_URI . '/assets/js/multistep-form.js',
            [],
            (string) filemtime($multistep_js_path),
            true
        );
        wp_localize_script('fc-multistep-script', 'fcAjax', $ajax_data);
    }
}
add_action('wp_enqueue_scripts', 'fc_enqueue_assets');
