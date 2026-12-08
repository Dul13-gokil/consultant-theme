<?php

if (!defined('ABSPATH')) {
    exit;
}

function fc_build_pelatihan_query_args(array $filters, string $sertifikasi_slug, int $paged = 1, int $per_page = 6): array {
    $tax_query = [
        'relation' => 'AND',
        [
            'taxonomy' => 'jenis_sertifikasi',
            'field'    => 'slug',
            'terms'    => $sertifikasi_slug,
        ],
    ];

    if (!empty($filters['kategori'])) {
        $tax_query[] = [
            'taxonomy' => 'kategori_pelatihan',
            'field'    => 'slug',
            'terms'    => $filters['kategori'],
        ];
    }

    if (!empty($filters['metode'])) {
        $tax_query[] = [
            'taxonomy' => 'metode_pelatihan',
            'field'    => 'slug',
            'terms'    => $filters['metode'],
        ];
    }

    if (!empty($filters['lokasi'])) {
        $tax_query[] = [
            'taxonomy' => 'lokasi_pelatihan',
            'field'    => 'slug',
            'terms'    => $filters['lokasi'],
        ];
    }

    $args = [
        'post_type'      => 'pelatihan',
        'post_status'    => 'publish',
        'posts_per_page' => max(1, min(24, $per_page)),
        'paged'          => max(1, $paged),
        'tax_query'      => $tax_query,
    ];

    if (!empty($filters['search'])) {
        $args['s'] = $filters['search'];
    }

    $orderby = $filters['orderby'] ?? 'terbaru';

    switch ($orderby) {
        case 'terlama':
            $args['orderby'] = 'date';
            $args['order']   = 'ASC';
            break;
        case 'judul_asc':
            $args['orderby'] = 'title';
            $args['order']   = 'ASC';
            break;
        case 'judul_desc':
            $args['orderby'] = 'title';
            $args['order']   = 'DESC';
            break;
        case 'tanggal_terdekat':
            $args['meta_key'] = 'fc_tanggal_mulai';
            $args['orderby']  = 'meta_value';
            $args['order']    = 'ASC';
            break;
        default:
            $args['orderby'] = 'date';
            $args['order']   = 'DESC';
            break;
    }

    return $args;
}

function fc_render_pelatihan_card_html(int $post_id): string {
    $template_path = FC_THEME_DIR . '/template-parts/card-pelatihan.php';
    if (file_exists($template_path)) {
        ob_start();
        get_template_part('template-parts/card-pelatihan', null, ['post_id' => $post_id]);
        return (string) ob_get_clean();
    }

    $title       = get_the_title($post_id);
    $permalink   = get_permalink($post_id);
    $meta        = fc_get_pelatihan_meta($post_id);
    $metode_list = get_the_terms($post_id, 'metode_pelatihan');
    $kat_list    = get_the_terms($post_id, 'kategori_pelatihan');
    $lokasi_list = get_the_terms($post_id, 'lokasi_pelatihan');

    $metode_name = (is_array($metode_list) && !empty($metode_list)) ? $metode_list[0]->name : '';
    $kat_name    = (is_array($kat_list) && !empty($kat_list)) ? $kat_list[0]->name : '';
    $lokasi_name = (is_array($lokasi_list) && !empty($lokasi_list)) ? $lokasi_list[0]->name : '';
    $tanggal     = fc_format_indonesian_date($meta['tanggal_mulai']);

    ob_start();
    ?>
    <article class="fc-card">
        <a class="fc-card-link" href="<?php echo esc_url((string) $permalink); ?>">
            <?php if ($metode_name !== '') : ?>
                <span class="fc-card-badge"><?php echo esc_html($metode_name); ?></span>
            <?php endif; ?>
            <h3 class="fc-card-title"><?php echo esc_html($title); ?></h3>
            <p class="fc-card-meta">
                <?php echo esc_html(trim($kat_name . ($kat_name !== '' && $lokasi_name !== '' ? ' | ' : '') . $lokasi_name)); ?>
            </p>
            <?php if ($tanggal !== '') : ?>
                <time class="fc-card-date" datetime="<?php echo esc_attr($meta['tanggal_mulai']); ?>">
                    <?php echo esc_html($tanggal); ?>
                </time>
            <?php endif; ?>
        </a>
    </article>
    <?php
    return (string) ob_get_clean();
}

function fc_render_section_pagination_html(int $current_page, int $max_pages, string $section): string {
    if ($max_pages <= 1) {
        return '';
    }

    ob_start();
    ?>
    <nav class="fc-pagination" aria-label="<?php echo esc_attr(sprintf(__('Navigasi halaman %s', 'fresh-consultant'), $section)); ?>">
        <button
            type="button"
            class="fc-page-btn fc-page-prev"
            data-section="<?php echo esc_attr($section); ?>"
            data-page="<?php echo esc_attr((string) max(1, $current_page - 1)); ?>"
            <?php disabled($current_page <= 1); ?>
            aria-label="<?php esc_attr_e('Halaman sebelumnya', 'fresh-consultant'); ?>"
        ><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg></button>
        <?php for ($page = 1; $page <= $max_pages; $page++) : ?>
            <button
                type="button"
                class="fc-page-btn<?php echo $page === $current_page ? ' is-active' : ''; ?>"
                data-section="<?php echo esc_attr($section); ?>"
                data-page="<?php echo esc_attr((string) $page); ?>"
                <?php echo $page === $current_page ? 'aria-current="page"' : ''; ?>
            ><?php echo esc_html((string) $page); ?></button>
        <?php endfor; ?>
        <button
            type="button"
            class="fc-page-btn fc-page-next"
            data-section="<?php echo esc_attr($section); ?>"
            data-page="<?php echo esc_attr((string) min($max_pages, $current_page + 1)); ?>"
            <?php disabled($current_page >= $max_pages); ?>
            aria-label="<?php esc_attr_e('Halaman berikutnya', 'fresh-consultant'); ?>"
        ><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
    </nav>
    <?php
    return (string) ob_get_clean();
}

function fc_query_pelatihan_section(array $filters, string $sertifikasi_slug, int $paged = 1, int $per_page = 6): array {
    $args  = fc_build_pelatihan_query_args($filters, $sertifikasi_slug, $paged, $per_page);
    $query = new WP_Query($args);

    $cards_html = '';
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $cards_html .= fc_render_pelatihan_card_html(get_the_ID());
        }
        wp_reset_postdata();
    } else {
        $cards_html = '<div class="fc-empty-state"><p>' . esc_html__('Tidak ada program pelatihan yang sesuai dengan filter Anda.', 'fresh-consultant') . '</p></div>';
    }

    $max_pages = (int) $query->max_num_pages;

    return [
        'visible'      => true,
        'html'         => $cards_html,
        'pagination'   => fc_render_section_pagination_html($paged, $max_pages, $sertifikasi_slug),
        'found_posts'  => (int) $query->found_posts,
        'max_pages'    => $max_pages,
        'current_page' => max(1, $paged),
    ];
}

function fc_handle_filter_pelatihan(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        wp_send_json_error([
            'message' => __('Metode permintaan tidak diizinkan.', 'fresh-consultant'),
        ], 405);
    }

    check_ajax_referer('fc_ajax_nonce', 'nonce');

    $filters = [
        'search'      => isset($_POST['search']) ? mb_substr(sanitize_text_field(wp_unslash($_POST['search'])), 0, 120) : '',
        'kategori'    => isset($_POST['kategori']) ? sanitize_title(wp_unslash($_POST['kategori'])) : '',
        'metode'      => isset($_POST['metode']) ? sanitize_title(wp_unslash($_POST['metode'])) : '',
        'sertifikasi' => isset($_POST['sertifikasi']) ? sanitize_title(wp_unslash($_POST['sertifikasi'])) : '',
        'lokasi'      => isset($_POST['lokasi']) ? sanitize_title(wp_unslash($_POST['lokasi'])) : '',
        'orderby'     => isset($_POST['orderby']) ? sanitize_key(wp_unslash($_POST['orderby'])) : 'terbaru',
    ];

    $paged_sertifikasi     = isset($_POST['paged_sertifikasi']) ? max(1, absint($_POST['paged_sertifikasi'])) : 1;
    $paged_non_sertifikasi = isset($_POST['paged_non_sertifikasi']) ? max(1, absint($_POST['paged_non_sertifikasi'])) : 1;
    $per_page              = isset($_POST['per_page']) ? max(1, min(24, absint($_POST['per_page']))) : 6;

    $empty_hidden_section = [
        'visible'      => false,
        'html'         => '',
        'pagination'   => '',
        'found_posts'  => 0,
        'max_pages'    => 0,
        'current_page' => 1,
    ];

    $sertifikasi_data     = $empty_hidden_section;
    $non_sertifikasi_data = $empty_hidden_section;

    if ($filters['sertifikasi'] === '' || $filters['sertifikasi'] === 'sertifikasi') {
        $sertifikasi_data = fc_query_pelatihan_section($filters, 'sertifikasi', $paged_sertifikasi, $per_page);
    }

    if ($filters['sertifikasi'] === '' || $filters['sertifikasi'] === 'non-sertifikasi') {
        $non_sertifikasi_data = fc_query_pelatihan_section($filters, 'non-sertifikasi', $paged_non_sertifikasi, $per_page);
    }

    wp_send_json_success([
        'sertifikasi'     => $sertifikasi_data,
        'non_sertifikasi' => $non_sertifikasi_data,
    ]);
}
add_action('wp_ajax_fc_filter_pelatihan', 'fc_handle_filter_pelatihan');
add_action('wp_ajax_nopriv_fc_filter_pelatihan', 'fc_handle_filter_pelatihan');

function fc_validate_registration_payload(array $payload): array {
    $errors = [];

    $tipe_form = $payload['tipe_form'] ?? 'quick_sidebar';
    if (!in_array($tipe_form, ['quick_sidebar', 'multistep'], true)) {
        $errors['tipe_form'] = __('Tipe formulir tidak valid.', 'fresh-consultant');
    }

    if ($tipe_form === 'multistep' && $payload['judul_pelatihan'] === '') {
        $errors['judul_pelatihan'] = __('Judul pelatihan wajib diisi.', 'fresh-consultant');
    }

    if ($tipe_form === 'multistep') {
        if ($payload['jumlah_peserta_raw'] === '' || !ctype_digit($payload['jumlah_peserta_raw']) || (int) $payload['jumlah_peserta_raw'] < 1 || (int) $payload['jumlah_peserta_raw'] > 10000) {
            $errors['jumlah_peserta'] = __('Jumlah peserta harus berupa angka antara 1 hingga 10.000.', 'fresh-consultant');
        }
    }

    if ($payload['nama_lengkap'] === '') {
        $errors['nama_lengkap'] = __('Nama lengkap wajib diisi.', 'fresh-consultant');
    }

    if ($payload['nama_perusahaan'] === '') {
        $errors['nama_perusahaan'] = __('Nama perusahaan wajib diisi.', 'fresh-consultant');
    }

    if ($payload['email'] === '' || !is_email($payload['email'])) {
        $errors['email'] = __('Format alamat email tidak valid.', 'fresh-consultant');
    }

    $wa_digits = preg_replace('/\D+/', '', $payload['nomor_wa']);
    if ($payload['nomor_wa'] === '' || !is_string($wa_digits) || strlen($wa_digits) < 9 || strlen($wa_digits) > 15) {
        $errors['nomor_wa'] = __('Nomor WhatsApp harus berisi 9 hingga 15 digit angka.', 'fresh-consultant');
    }

    if ($tipe_form === 'quick_sidebar' && $payload['judul_pelatihan'] === '') {
        $errors['judul_pelatihan'] = __('Judul pelatihan wajib diisi.', 'fresh-consultant');
    }

    if ($tipe_form === 'quick_sidebar' && $payload['pesan'] === '') {
        $errors['pesan'] = __('Pesan wajib diisi.', 'fresh-consultant');
    }

    return $errors;
}

function fc_handle_submit_registration(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        wp_send_json_error([
            'message' => __('Metode permintaan tidak diizinkan.', 'fresh-consultant'),
        ], 405);
    }

    check_ajax_referer('fc_ajax_nonce', 'nonce');

    $honeypot = isset($_POST['fc_website_hp']) ? trim((string) wp_unslash($_POST['fc_website_hp'])) : '';
    if ($honeypot !== '') {
        wp_send_json_error([
            'message' => __('Permintaan tidak valid.', 'fresh-consultant'),
        ], 400);
    }

    if (function_exists('fc_check_registration_rate_limit') && !fc_check_registration_rate_limit(5, 600)) {
        wp_send_json_error([
            'message' => __('Terlalu banyak percobaan pengiriman. Silakan tunggu beberapa menit lalu coba lagi.', 'fresh-consultant'),
        ], 429);
    }

    $pelatihan_id    = isset($_POST['pelatihan_id']) ? absint($_POST['pelatihan_id']) : 0;
    $judul_pelatihan = isset($_POST['judul_pelatihan']) ? mb_substr(sanitize_text_field(wp_unslash($_POST['judul_pelatihan'])), 0, 200) : '';

    if ($pelatihan_id > 0) {
        $post = get_post($pelatihan_id);
        if ($post instanceof WP_Post && $post->post_type === 'pelatihan' && $post->post_status === 'publish') {
            if ($judul_pelatihan === '') {
                $judul_pelatihan = $post->post_title;
            }
        } else {
            $pelatihan_id = 0;
        }
    }

    $tipe_form          = isset($_POST['tipe_form']) ? sanitize_key(wp_unslash($_POST['tipe_form'])) : 'quick_sidebar';
    $jumlah_peserta_raw = isset($_POST['jumlah_peserta']) ? trim(sanitize_text_field(wp_unslash($_POST['jumlah_peserta']))) : '';

    $payload = [
        'pelatihan_id'       => $pelatihan_id,
        'judul_pelatihan'    => $judul_pelatihan,
        'jumlah_peserta_raw' => $jumlah_peserta_raw,
        'jumlah_peserta'     => $jumlah_peserta_raw !== '' ? max(1, min(10000, absint($jumlah_peserta_raw))) : 1,
        'nama_lengkap'       => isset($_POST['nama_lengkap']) ? mb_substr(sanitize_text_field(wp_unslash($_POST['nama_lengkap'])), 0, 120) : '',
        'nama_perusahaan'    => isset($_POST['nama_perusahaan']) ? mb_substr(sanitize_text_field(wp_unslash($_POST['nama_perusahaan'])), 0, 150) : '',
        'email'              => isset($_POST['email']) ? mb_substr(sanitize_email(wp_unslash($_POST['email'])), 0, 150) : '',
        'nomor_wa'           => isset($_POST['nomor_wa']) ? mb_substr(sanitize_text_field(wp_unslash($_POST['nomor_wa'])), 0, 30) : '',
        'sumber_info'        => isset($_POST['sumber_info']) ? mb_substr(sanitize_text_field(wp_unslash($_POST['sumber_info'])), 0, 120) : '',
        'pesan'              => isset($_POST['pesan']) ? mb_substr(sanitize_textarea_field(wp_unslash($_POST['pesan'])), 0, 2000) : '',
        'tipe_form'          => $tipe_form,
    ];

    $errors = fc_validate_registration_payload($payload);
    if (!empty($errors)) {
        wp_send_json_error([
            'message' => __('Mohon periksa kembali data yang Anda masukkan.', 'fresh-consultant'),
            'errors'  => $errors,
        ], 422);
    }

    $registration_id = fc_insert_registration($payload);
    if ($registration_id === false) {
        wp_send_json_error([
            'message' => __('Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.', 'fresh-consultant'),
        ], 500);
    }

    wp_send_json_success([
        'message'         => __('Pendaftaran berhasil dikirim. Tim Fresh Consultant akan segera menghubungi Anda.', 'fresh-consultant'),
        'registration_id' => $registration_id,
    ]);
}
add_action('wp_ajax_fc_submit_registration', 'fc_handle_submit_registration');
add_action('wp_ajax_nopriv_fc_submit_registration', 'fc_handle_submit_registration');
