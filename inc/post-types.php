<?php

if (!defined('ABSPATH')) {
    exit;
}

function fc_register_pelatihan_post_type(): void {
    $labels = [
        'name'                  => __('Pelatihan', 'fresh-consultant'),
        'singular_name'         => __('Pelatihan', 'fresh-consultant'),
        'menu_name'             => __('Pelatihan', 'fresh-consultant'),
        'name_admin_bar'        => __('Pelatihan', 'fresh-consultant'),
        'add_new'               => __('Tambah Baru', 'fresh-consultant'),
        'add_new_item'          => __('Tambah Pelatihan Baru', 'fresh-consultant'),
        'new_item'              => __('Pelatihan Baru', 'fresh-consultant'),
        'edit_item'             => __('Edit Pelatihan', 'fresh-consultant'),
        'view_item'             => __('Lihat Pelatihan', 'fresh-consultant'),
        'all_items'             => __('Semua Pelatihan', 'fresh-consultant'),
        'search_items'          => __('Cari Pelatihan', 'fresh-consultant'),
        'not_found'             => __('Pelatihan tidak ditemukan.', 'fresh-consultant'),
        'not_found_in_trash'    => __('Tidak ada pelatihan di sampah.', 'fresh-consultant'),
        'featured_image'        => __('Gambar Pelatihan', 'fresh-consultant'),
        'set_featured_image'    => __('Atur gambar pelatihan', 'fresh-consultant'),
        'remove_featured_image' => __('Hapus gambar pelatihan', 'fresh-consultant'),
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => ['slug' => 'pelatihan', 'with_front' => false],
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-welcome-learn-more',
        'show_in_rest'       => true,
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt'],
    ];

    register_post_type('pelatihan', $args);
}
add_action('init', 'fc_register_pelatihan_post_type');

function fc_register_pelatihan_taxonomies(): void {
    $taxonomies = [
        'kategori_pelatihan' => [
            'singular' => __('Kategori Pelatihan', 'fresh-consultant'),
            'plural'   => __('Kategori Pelatihan', 'fresh-consultant'),
            'slug'     => 'kategori-pelatihan',
        ],
        'metode_pelatihan'   => [
            'singular' => __('Metode Pelatihan', 'fresh-consultant'),
            'plural'   => __('Metode Pelatihan', 'fresh-consultant'),
            'slug'     => 'metode-pelatihan',
        ],
        'jenis_sertifikasi'  => [
            'singular' => __('Jenis Sertifikasi', 'fresh-consultant'),
            'plural'   => __('Jenis Sertifikasi', 'fresh-consultant'),
            'slug'     => 'jenis-sertifikasi',
        ],
        'lokasi_pelatihan'   => [
            'singular' => __('Lokasi Pelatihan', 'fresh-consultant'),
            'plural'   => __('Lokasi Pelatihan', 'fresh-consultant'),
            'slug'     => 'lokasi-pelatihan',
        ],
    ];

    foreach ($taxonomies as $taxonomy_key => $config) {
        $labels = [
            'name'              => $config['plural'],
            'singular_name'     => $config['singular'],
            'search_items'      => sprintf(__('Cari %s', 'fresh-consultant'), $config['plural']),
            'all_items'         => sprintf(__('Semua %s', 'fresh-consultant'), $config['plural']),
            'parent_item'       => sprintf(__('Induk %s', 'fresh-consultant'), $config['singular']),
            'parent_item_colon' => sprintf(__('Induk %s:', 'fresh-consultant'), $config['singular']),
            'edit_item'         => sprintf(__('Edit %s', 'fresh-consultant'), $config['singular']),
            'update_item'       => sprintf(__('Perbarui %s', 'fresh-consultant'), $config['singular']),
            'add_new_item'      => sprintf(__('Tambah %s Baru', 'fresh-consultant'), $config['singular']),
            'new_item_name'     => sprintf(__('Nama %s Baru', 'fresh-consultant'), $config['singular']),
            'menu_name'         => $config['plural'],
        ];

        register_taxonomy($taxonomy_key, ['pelatihan'], [
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => $config['slug'], 'with_front' => false],
        ]);
    }
}
add_action('init', 'fc_register_pelatihan_taxonomies');
