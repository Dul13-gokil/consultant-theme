<?php

if (!defined('ABSPATH')) {
    exit;
}

function fc_theme_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 220,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    register_nav_menus([
        'fc_primary_menu' => __('Navigasi Utama', 'fresh-consultant'),
        'fc_footer_menu'  => __('Navigasi Footer', 'fresh-consultant'),
    ]);

    add_image_size('fc-card-thumb', 400, 260, true);
    add_image_size('fc-detail-hero', 800, 520, true);
}
add_action('after_setup_theme', 'fc_theme_setup');

function fc_render_site_favicon(): void {
    if (function_exists('has_site_icon') && has_site_icon()) {
        return;
    }

    $favicon_url = FC_THEME_URI . '/assets/images/favicon.png?v=' . rawurlencode(FC_THEME_VERSION);
    echo '<link rel="icon" type="image/png" sizes="256x256" href="' . esc_url($favicon_url) . '">' . "\n";
    echo '<link rel="shortcut icon" type="image/png" href="' . esc_url($favicon_url) . '">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url($favicon_url) . '">' . "\n";
}
add_action('wp_head', 'fc_render_site_favicon', 5);
add_action('admin_head', 'fc_render_site_favicon', 5);
add_action('login_head', 'fc_render_site_favicon', 5);

function fc_ensure_core_pages(): void {
    $pages = [
        [
            'slug'  => 'pendaftaran',
            'title' => 'Pendaftaran Pelatihan',
        ],
        [
            'slug'  => 'tentang-kami',
            'title' => 'Tentang Kami',
        ],
        [
            'slug'  => 'artikel',
            'title' => 'Artikel',
        ],
        [
            'slug'  => 'aktivitas',
            'title' => 'Aktivitas',
        ],
        [
            'slug'  => 'kontak',
            'title' => 'Kontak',
        ],
    ];

    foreach ($pages as $page_config) {
        $existing = get_page_by_path($page_config['slug']);
        if ($existing instanceof WP_Post) {
            delete_post_meta($existing->ID, '_wp_page_template');
            continue;
        }

        wp_insert_post([
            'post_title'   => $page_config['title'],
            'post_name'    => $page_config['slug'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ]);
    }
}

function fc_ensure_registration_page(): int {
    fc_ensure_core_pages();
    $page = get_page_by_path('pendaftaran');
    return $page instanceof WP_Post ? (int) $page->ID : 0;
}

function fc_get_page_url_by_slug(string $slug): string {
    $page = get_page_by_path($slug);
    if ($page instanceof WP_Post) {
        return (string) get_permalink($page->ID);
    }

    return home_url('/' . trim($slug, '/') . '/');
}

function fc_get_registration_page_url(): string {
    return fc_get_page_url_by_slug('pendaftaran');
}

function fc_format_indonesian_date(string $date_string): string {
    $date_string = trim($date_string);
    if ($date_string === '') {
        return '';
    }

    $timestamp = strtotime($date_string);
    if ($timestamp === false) {
        return $date_string;
    }

    $months = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $day   = (int) date('j', $timestamp);
    $month = (int) date('n', $timestamp);
    $year  = (int) date('Y', $timestamp);

    return sprintf('%d %s %d', $day, $months[$month] ?? '', $year);
}

function fc_activate_theme(): void {
    if (function_exists('fc_register_pelatihan_post_type')) {
        fc_register_pelatihan_post_type();
    }

    if (function_exists('fc_register_pelatihan_taxonomies')) {
        fc_register_pelatihan_taxonomies();
    }

    if (function_exists('fc_create_registrations_table')) {
        fc_create_registrations_table();
    }

    fc_ensure_registration_page();

    if (function_exists('fc_maybe_seed_dummy_data')) {
        fc_maybe_seed_dummy_data();
    }

    flush_rewrite_rules();
}
add_action('after_switch_theme', 'fc_activate_theme');
