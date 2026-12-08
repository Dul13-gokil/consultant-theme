<?php

if (!defined('ABSPATH')) {
    exit;
}

function fc_get_registrations_table_name(): string {
    global $wpdb;
    return $wpdb->prefix . 'fc_registrations';
}

function fc_create_registrations_table(): void {
    global $wpdb;

    $table_name      = fc_get_registrations_table_name();
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE {$table_name} (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        pelatihan_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
        judul_pelatihan VARCHAR(255) NOT NULL DEFAULT '',
        jumlah_peserta INT(11) UNSIGNED NOT NULL DEFAULT 1,
        nama_lengkap VARCHAR(191) NOT NULL DEFAULT '',
        nama_perusahaan VARCHAR(191) NOT NULL DEFAULT '',
        email VARCHAR(191) NOT NULL DEFAULT '',
        nomor_wa VARCHAR(30) NOT NULL DEFAULT '',
        sumber_info VARCHAR(191) NOT NULL DEFAULT '',
        pesan TEXT NOT NULL,
        tipe_form VARCHAR(30) NOT NULL DEFAULT 'quick_sidebar',
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_pelatihan_id (pelatihan_id),
        KEY idx_tipe_form (tipe_form),
        KEY idx_created_at (created_at)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}

function fc_insert_registration(array $data): int|false {
    global $wpdb;

    $table_name = fc_get_registrations_table_name();

    $inserted = $wpdb->insert(
        $table_name,
        [
            'pelatihan_id'    => isset($data['pelatihan_id']) ? absint($data['pelatihan_id']) : 0,
            'judul_pelatihan' => isset($data['judul_pelatihan']) ? sanitize_text_field((string) $data['judul_pelatihan']) : '',
            'jumlah_peserta'  => isset($data['jumlah_peserta']) ? max(1, absint($data['jumlah_peserta'])) : 1,
            'nama_lengkap'    => isset($data['nama_lengkap']) ? sanitize_text_field((string) $data['nama_lengkap']) : '',
            'nama_perusahaan' => isset($data['nama_perusahaan']) ? sanitize_text_field((string) $data['nama_perusahaan']) : '',
            'email'           => isset($data['email']) ? sanitize_email((string) $data['email']) : '',
            'nomor_wa'        => isset($data['nomor_wa']) ? sanitize_text_field((string) $data['nomor_wa']) : '',
            'sumber_info'     => isset($data['sumber_info']) ? sanitize_text_field((string) $data['sumber_info']) : '',
            'pesan'           => isset($data['pesan']) ? sanitize_textarea_field((string) $data['pesan']) : '',
            'tipe_form'       => isset($data['tipe_form']) ? sanitize_key((string) $data['tipe_form']) : 'quick_sidebar',
            'created_at'      => current_time('mysql'),
        ],
        [
            '%d',
            '%s',
            '%d',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
            '%s',
        ]
    );

    if ($inserted === false) {
        return false;
    }

    return (int) $wpdb->insert_id;
}

function fc_get_registrations(int $limit = 50, int $offset = 0): array {
    global $wpdb;

    $table_name = fc_get_registrations_table_name();
    $query      = $wpdb->prepare(
        "SELECT * FROM {$table_name} ORDER BY created_at DESC LIMIT %d OFFSET %d",
        $limit,
        $offset
    );

    $results = $wpdb->get_results($query, ARRAY_A);
    return is_array($results) ? $results : [];
}

function fc_count_registrations(): int {
    global $wpdb;

    $table_name = fc_get_registrations_table_name();
    $count      = $wpdb->get_var("SELECT COUNT(*) FROM {$table_name}");

    return (int) $count;
}

function fc_register_registrations_admin_menu(): void {
    add_submenu_page(
        'edit.php?post_type=pelatihan',
        __('Data Pendaftar Pelatihan', 'fresh-consultant'),
        __('Data Pendaftar', 'fresh-consultant'),
        'manage_options',
        'fc-registrations',
        'fc_render_registrations_admin_page'
    );
}
add_action('admin_menu', 'fc_register_registrations_admin_menu');

function fc_render_registrations_admin_page(): void {
    if (!current_user_can('manage_options')) {
        return;
    }

    $current_page = isset($_GET['paged']) ? max(1, absint($_GET['paged'])) : 1;
    $per_page     = 20;
    $offset       = ($current_page - 1) * $per_page;
    $rows         = fc_get_registrations($per_page, $offset);
    $total        = fc_count_registrations();
    $total_pages  = (int) ceil($total / $per_page);
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Data Pendaftar Pelatihan', 'fresh-consultant'); ?></h1>
        <p><?php echo esc_html(sprintf(__('Total pendaftar tercatat: %d', 'fresh-consultant'), $total)); ?></p>

        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php esc_html_e('ID', 'fresh-consultant'); ?></th>
                    <th><?php esc_html_e('Tanggal', 'fresh-consultant'); ?></th>
                    <th><?php esc_html_e('Pelatihan', 'fresh-consultant'); ?></th>
                    <th><?php esc_html_e('Peserta', 'fresh-consultant'); ?></th>
                    <th><?php esc_html_e('Nama Lengkap', 'fresh-consultant'); ?></th>
                    <th><?php esc_html_e('Perusahaan', 'fresh-consultant'); ?></th>
                    <th><?php esc_html_e('Email', 'fresh-consultant'); ?></th>
                    <th><?php esc_html_e('WhatsApp', 'fresh-consultant'); ?></th>
                    <th><?php esc_html_e('Sumber Info', 'fresh-consultant'); ?></th>
                    <th><?php esc_html_e('Tipe Form', 'fresh-consultant'); ?></th>
                    <th><?php esc_html_e('Pesan', 'fresh-consultant'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)) : ?>
                    <tr>
                        <td colspan="11"><?php esc_html_e('Belum ada data pendaftar.', 'fresh-consultant'); ?></td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($rows as $row) : ?>
                        <tr>
                            <td><?php echo esc_html((string) $row['id']); ?></td>
                            <td><?php echo esc_html((string) $row['created_at']); ?></td>
                            <td><?php echo esc_html((string) $row['judul_pelatihan']); ?></td>
                            <td><?php echo esc_html((string) $row['jumlah_peserta']); ?></td>
                            <td><?php echo esc_html((string) $row['nama_lengkap']); ?></td>
                            <td><?php echo esc_html((string) $row['nama_perusahaan']); ?></td>
                            <td><?php echo esc_html((string) $row['email']); ?></td>
                            <td><?php echo esc_html((string) $row['nomor_wa']); ?></td>
                            <td><?php echo esc_html((string) $row['sumber_info']); ?></td>
                            <td><?php echo esc_html((string) $row['tipe_form']); ?></td>
                            <td><?php echo esc_html((string) $row['pesan']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($total_pages > 1) : ?>
            <div class="tablenav bottom">
                <div class="tablenav-pages">
                    <?php
                    echo wp_kses_post(paginate_links([
                        'base'      => add_query_arg('paged', '%#%'),
                        'format'    => '',
                        'prev_text' => '&laquo;',
                        'next_text' => '&raquo;',
                        'total'     => $total_pages,
                        'current'   => $current_page,
                    ]));
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php
}
