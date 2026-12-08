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

function fc_ensure_registration_page(): int {
    $existing_page = get_page_by_path('pendaftaran');
    if ($existing_page instanceof WP_Post) {
        return (int) $existing_page->ID;
    }

    $page_id = wp_insert_post([
        'post_title'   => 'Pendaftaran Pelatihan',
        'post_name'    => 'pendaftaran',
        'post_status'  => 'publish',
        'post_type'    => 'page',
        'post_content' => '',
    ]);

    if (!is_wp_error($page_id) && $page_id > 0) {
        update_post_meta($page_id, '_wp_page_template', 'page-pendaftaran.php');
        return (int) $page_id;
    }

    return 0;
}

function fc_get_registration_page_url(): string {
    $page = get_page_by_path('pendaftaran');
    if ($page instanceof WP_Post) {
        return (string) get_permalink($page->ID);
    }

    return home_url('/pendaftaran/');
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
