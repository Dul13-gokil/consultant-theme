<?php

if (!defined('ABSPATH')) {
    exit;
}

function fc_register_pelatihan_meta_boxes(): void {
    add_meta_box(
        'fc_pelatihan_details_box',
        __('Detail & Informasi Pelatihan', 'fresh-consultant'),
        'fc_render_pelatihan_meta_box',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fc_register_pelatihan_meta_boxes');

function fc_parse_lines_to_array(string $raw_text): array {
    $lines  = preg_split('/\r\n|\r|\n/', $raw_text);
    $result = [];

    if (!is_array($lines)) {
        return $result;
    }

    foreach ($lines as $line) {
        $cleaned = trim($line);
        if ($cleaned !== '') {
            $result[] = $cleaned;
        }
    }

    return $result;
}

function fc_decode_json_meta(string $raw_json): array {
    if (trim($raw_json) === '') {
        return [];
    }

    $decoded = json_decode($raw_json, true);
    return is_array($decoded) ? $decoded : [];
}

function fc_get_pelatihan_meta(int $post_id): array {
    $subtitle        = (string) get_post_meta($post_id, 'fc_subtitle', true);
    $tanggal_mulai   = (string) get_post_meta($post_id, 'fc_tanggal_mulai', true);
    $durasi          = (string) get_post_meta($post_id, 'fc_durasi', true);
    $modul_raw       = (string) get_post_meta($post_id, 'fc_modul_kurikulum', true);
    $persyaratan_raw = (string) get_post_meta($post_id, 'fc_persyaratan', true);
    $fasilitas_raw   = (string) get_post_meta($post_id, 'fc_fasilitas', true);
    $method_raw      = (string) get_post_meta($post_id, 'fc_training_method', true);
    $jadwal_raw      = (string) get_post_meta($post_id, 'fc_jadwal_tersedia', true);

    return [
        'subtitle'            => $subtitle,
        'tanggal_mulai'       => $tanggal_mulai,
        'durasi'              => $durasi,
        'modul_kurikulum'     => fc_decode_json_meta($modul_raw),
        'persyaratan'         => fc_parse_lines_to_array($persyaratan_raw),
        'persyaratan_raw'     => $persyaratan_raw,
        'fasilitas'           => fc_parse_lines_to_array($fasilitas_raw),
        'fasilitas_raw'       => $fasilitas_raw,
        'training_method'     => fc_parse_lines_to_array($method_raw),
        'training_method_raw' => $method_raw,
        'jadwal_tersedia'     => fc_decode_json_meta($jadwal_raw),
    ];
}

function fc_render_pelatihan_meta_box(WP_Post $post): void {
    wp_nonce_field('fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce');
    $meta = fc_get_pelatihan_meta($post->ID);
    $moduls = !empty($meta['modul_kurikulum']) ? $meta['modul_kurikulum'] : [
        ['judul' => '', 'materi' => []],
    ];
    $jadwals = !empty($meta['jadwal_tersedia']) ? $meta['jadwal_tersedia'] : [
        ['tanggal' => '', 'waktu' => '', 'kota' => ''],
    ];
    ?>
    <style>
        .fc-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-bottom: 16px; }
        .fc-meta-field { margin-bottom: 16px; }
        .fc-meta-field label { display: block; font-weight: 600; margin-bottom: 6px; }
        .fc-meta-field input[type="text"],
        .fc-meta-field input[type="date"],
        .fc-meta-field textarea { width: 100%; }
        .fc-repeater-group { border: 1px solid #dcdcde; border-radius: 4px; padding: 12px; margin-bottom: 12px; background: #f9f9fa; }
        .fc-repeater-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)) auto; gap: 8px; align-items: end; margin-bottom: 8px; }
        .fc-repeater-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 8px; }
    </style>

    <div class="fc-meta-field">
        <label for="fc_subtitle"><?php esc_html_e('Subtitle / Dasar Regulasi', 'fresh-consultant'); ?></label>
        <input type="text" id="fc_subtitle" name="fc_subtitle" value="<?php echo esc_attr($meta['subtitle']); ?>" placeholder="Sesuai Kepdirjen Binwasnaker KEMNAKER RI..." />
    </div>

    <div class="fc-meta-grid">
        <div class="fc-meta-field">
            <label for="fc_tanggal_mulai"><?php esc_html_e('Tanggal Mulai Terdekat', 'fresh-consultant'); ?></label>
            <input type="date" id="fc_tanggal_mulai" name="fc_tanggal_mulai" value="<?php echo esc_attr($meta['tanggal_mulai']); ?>" />
        </div>
        <div class="fc-meta-field">
            <label for="fc_durasi"><?php esc_html_e('Durasi Pelatihan', 'fresh-consultant'); ?></label>
            <input type="text" id="fc_durasi" name="fc_durasi" value="<?php echo esc_attr($meta['durasi']); ?>" placeholder="Contoh: 3 Hari (24 JP)" />
        </div>
    </div>

    <div class="fc-meta-field">
        <label><?php esc_html_e('Modul Kurikulum (Kelompok Modul & Daftar Materi per Baris)', 'fresh-consultant'); ?></label>
        <div id="fc-modul-repeater">
            <?php foreach ($moduls as $index => $modul) : ?>
                <?php
                $modul_judul  = isset($modul['judul']) ? (string) $modul['judul'] : '';
                $modul_materi = isset($modul['materi']) && is_array($modul['materi']) ? implode("\n", $modul['materi']) : '';
                ?>
                <div class="fc-repeater-group fc-modul-item">
                    <div class="fc-repeater-header">
                        <input type="text" name="fc_modul_judul[]" value="<?php echo esc_attr($modul_judul); ?>" placeholder="Judul Kelompok Modul (Contoh: Kelompok Dasar)" />
                        <button type="button" class="button fc-remove-modul"><?php esc_html_e('Hapus', 'fresh-consultant'); ?></button>
                    </div>
                    <textarea name="fc_modul_materi[]" rows="4" placeholder="Satu materi per baris"><?php echo esc_textarea($modul_materi); ?></textarea>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button button-secondary" id="fc-add-modul"><?php esc_html_e('+ Tambah Kelompok Modul', 'fresh-consultant'); ?></button>
    </div>

    <div class="fc-meta-grid">
        <div class="fc-meta-field">
            <label for="fc_persyaratan"><?php esc_html_e('Persyaratan Peserta (1 item per baris)', 'fresh-consultant'); ?></label>
            <textarea id="fc_persyaratan" name="fc_persyaratan" rows="5"><?php echo esc_textarea($meta['persyaratan_raw']); ?></textarea>
        </div>
        <div class="fc-meta-field">
            <label for="fc_fasilitas"><?php esc_html_e('Fasilitas (1 item per baris)', 'fresh-consultant'); ?></label>
            <textarea id="fc_fasilitas" name="fc_fasilitas" rows="5"><?php echo esc_textarea($meta['fasilitas_raw']); ?></textarea>
        </div>
    </div>

    <div class="fc-meta-field">
        <label for="fc_training_method"><?php esc_html_e('Training Method (1 item per baris)', 'fresh-consultant'); ?></label>
        <textarea id="fc_training_method" name="fc_training_method" rows="4"><?php echo esc_textarea($meta['training_method_raw']); ?></textarea>
    </div>

    <div class="fc-meta-field">
        <label><?php esc_html_e('Jadwal Pelatihan Tersedia', 'fresh-consultant'); ?></label>
        <div id="fc-jadwal-repeater">
            <?php foreach ($jadwals as $jadwal) : ?>
                <?php
                $jadwal_tanggal = isset($jadwal['tanggal']) ? (string) $jadwal['tanggal'] : '';
                $jadwal_waktu   = isset($jadwal['waktu']) ? (string) $jadwal['waktu'] : '';
                $jadwal_kota    = isset($jadwal['kota']) ? (string) $jadwal['kota'] : '';
                ?>
                <div class="fc-repeater-row fc-jadwal-item">
                    <div>
                        <label><?php esc_html_e('Tanggal', 'fresh-consultant'); ?></label>
                        <input type="text" name="fc_jadwal_tanggal[]" value="<?php echo esc_attr($jadwal_tanggal); ?>" placeholder="12 - 14 September 2026" />
                    </div>
                    <div>
                        <label><?php esc_html_e('Waktu', 'fresh-consultant'); ?></label>
                        <input type="text" name="fc_jadwal_waktu[]" value="<?php echo esc_attr($jadwal_waktu); ?>" placeholder="08.00 - 16.00 WIB" />
                    </div>
                    <div>
                        <label><?php esc_html_e('Kota', 'fresh-consultant'); ?></label>
                        <input type="text" name="fc_jadwal_kota[]" value="<?php echo esc_attr($jadwal_kota); ?>" placeholder="Yogyakarta" />
                    </div>
                    <button type="button" class="button fc-remove-jadwal"><?php esc_html_e('Hapus', 'fresh-consultant'); ?></button>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button button-secondary" id="fc-add-jadwal"><?php esc_html_e('+ Tambah Jadwal', 'fresh-consultant'); ?></button>
    </div>

    <script>
        (function () {
            var modulContainer = document.getElementById('fc-modul-repeater');
            var addModulBtn = document.getElementById('fc-add-modul');
            var jadwalContainer = document.getElementById('fc-jadwal-repeater');
            var addJadwalBtn = document.getElementById('fc-add-jadwal');

            if (addModulBtn && modulContainer) {
                addModulBtn.addEventListener('click', function () {
                    var wrapper = document.createElement('div');
                    wrapper.className = 'fc-repeater-group fc-modul-item';
                    wrapper.innerHTML = '<div class="fc-repeater-header">'
                        + '<input type="text" name="fc_modul_judul[]" value="" placeholder="Judul Kelompok Modul" />'
                        + '<button type="button" class="button fc-remove-modul">Hapus</button>'
                        + '</div>'
                        + '<textarea name="fc_modul_materi[]" rows="4" placeholder="Satu materi per baris"></textarea>';
                    modulContainer.appendChild(wrapper);
                });

                modulContainer.addEventListener('click', function (event) {
                    if (event.target.classList.contains('fc-remove-modul')) {
                        var items = modulContainer.querySelectorAll('.fc-modul-item');
                        if (items.length > 1) {
                            event.target.closest('.fc-modul-item').remove();
                        }
                    }
                });
            }

            if (addJadwalBtn && jadwalContainer) {
                addJadwalBtn.addEventListener('click', function () {
                    var row = document.createElement('div');
                    row.className = 'fc-repeater-row fc-jadwal-item';
                    row.innerHTML = '<div><label>Tanggal</label><input type="text" name="fc_jadwal_tanggal[]" value="" placeholder="12 - 14 September 2026" /></div>'
                        + '<div><label>Waktu</label><input type="text" name="fc_jadwal_waktu[]" value="" placeholder="08.00 - 16.00 WIB" /></div>'
                        + '<div><label>Kota</label><input type="text" name="fc_jadwal_kota[]" value="" placeholder="Yogyakarta" /></div>'
                        + '<button type="button" class="button fc-remove-jadwal">Hapus</button>';
                    jadwalContainer.appendChild(row);
                });

                jadwalContainer.addEventListener('click', function (event) {
                    if (event.target.classList.contains('fc-remove-jadwal')) {
                        var items = jadwalContainer.querySelectorAll('.fc-jadwal-item');
                        if (items.length > 1) {
                            event.target.closest('.fc-jadwal-item').remove();
                        }
                    }
                });
            }
        })();
    </script>
    <?php
}

function fc_save_pelatihan_meta_box(int $post_id): void {
    if (!isset($_POST['fc_pelatihan_meta_nonce'])) {
        return;
    }

    $nonce = sanitize_text_field(wp_unslash($_POST['fc_pelatihan_meta_nonce']));
    if (!wp_verify_nonce($nonce, 'fc_save_pelatihan_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (get_post_type($post_id) !== 'pelatihan') {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $subtitle      = isset($_POST['fc_subtitle']) ? sanitize_text_field(wp_unslash($_POST['fc_subtitle'])) : '';
    $tanggal_mulai = isset($_POST['fc_tanggal_mulai']) ? sanitize_text_field(wp_unslash($_POST['fc_tanggal_mulai'])) : '';
    $durasi        = isset($_POST['fc_durasi']) ? sanitize_text_field(wp_unslash($_POST['fc_durasi'])) : '';
    $persyaratan   = isset($_POST['fc_persyaratan']) ? sanitize_textarea_field(wp_unslash($_POST['fc_persyaratan'])) : '';
    $fasilitas     = isset($_POST['fc_fasilitas']) ? sanitize_textarea_field(wp_unslash($_POST['fc_fasilitas'])) : '';
    $method        = isset($_POST['fc_training_method']) ? sanitize_textarea_field(wp_unslash($_POST['fc_training_method'])) : '';

    update_post_meta($post_id, 'fc_subtitle', $subtitle);
    update_post_meta($post_id, 'fc_tanggal_mulai', $tanggal_mulai);
    update_post_meta($post_id, 'fc_durasi', $durasi);
    update_post_meta($post_id, 'fc_persyaratan', $persyaratan);
    update_post_meta($post_id, 'fc_fasilitas', $fasilitas);
    update_post_meta($post_id, 'fc_training_method', $method);

    $modul_juduls  = isset($_POST['fc_modul_judul']) && is_array($_POST['fc_modul_judul']) ? wp_unslash($_POST['fc_modul_judul']) : [];
    $modul_materis = isset($_POST['fc_modul_materi']) && is_array($_POST['fc_modul_materi']) ? wp_unslash($_POST['fc_modul_materi']) : [];
    $modul_items   = [];

    foreach ($modul_juduls as $index => $raw_judul) {
        $judul        = sanitize_text_field((string) $raw_judul);
        $materi_text  = isset($modul_materis[$index]) ? sanitize_textarea_field((string) $modul_materis[$index]) : '';
        $materi_lines = fc_parse_lines_to_array($materi_text);

        if ($judul !== '' || !empty($materi_lines)) {
            $modul_items[] = [
                'judul'  => $judul,
                'materi' => $materi_lines,
            ];
        }
    }

    update_post_meta($post_id, 'fc_modul_kurikulum', wp_slash(wp_json_encode($modul_items, JSON_UNESCAPED_UNICODE)));

    $jadwal_tanggals = isset($_POST['fc_jadwal_tanggal']) && is_array($_POST['fc_jadwal_tanggal']) ? wp_unslash($_POST['fc_jadwal_tanggal']) : [];
    $jadwal_waktus   = isset($_POST['fc_jadwal_waktu']) && is_array($_POST['fc_jadwal_waktu']) ? wp_unslash($_POST['fc_jadwal_waktu']) : [];
    $jadwal_kotas    = isset($_POST['fc_jadwal_kota']) && is_array($_POST['fc_jadwal_kota']) ? wp_unslash($_POST['fc_jadwal_kota']) : [];
    $jadwal_items    = [];

    foreach ($jadwal_tanggals as $index => $raw_tanggal) {
        $tanggal = sanitize_text_field((string) $raw_tanggal);
        $waktu   = isset($jadwal_waktus[$index]) ? sanitize_text_field((string) $jadwal_waktus[$index]) : '';
        $kota    = isset($jadwal_kotas[$index]) ? sanitize_text_field((string) $jadwal_kotas[$index]) : '';

        if ($tanggal !== '' || $waktu !== '' || $kota !== '') {
            $jadwal_items[] = [
                'tanggal' => $tanggal,
                'waktu'   => $waktu,
                'kota'    => $kota,
            ];
        }
    }

    update_post_meta($post_id, 'fc_jadwal_tersedia', wp_slash(wp_json_encode($jadwal_items, JSON_UNESCAPED_UNICODE)));
}
add_action('save_post_pelatihan', 'fc_save_pelatihan_meta_box');

function fc_render_admin_pelatihan_toast(): void {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->post_type !== 'pelatihan') {
        return;
    }

    $message_code = isset($_GET['message']) ? absint($_GET['message']) : 0;
    $messages     = [
        1  => ['Pelatihan Diperbarui', 'Perubahan data program pelatihan berhasil disimpan.'],
        6  => ['Pelatihan Diterbitkan', 'Program pelatihan baru kini tampil di website Fresh Consultant.'],
        7  => ['Pelatihan Disimpan', 'Data program pelatihan berhasil disimpan.'],
        9  => ['Pelatihan Dijadwalkan', 'Program pelatihan berhasil dijadwalkan untuk terbit.'],
        10 => ['Draft Pelatihan Disimpan', 'Draft program pelatihan berhasil disimpan.'],
    ];

    if (!isset($messages[$message_code])) {
        return;
    }

    $toast_title   = $messages[$message_code][0];
    $toast_message = $messages[$message_code][1];
    ?>
    <style>
        .fc-admin-toast-root {
            position: fixed;
            top: 48px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 999999;
            width: calc(100% - 32px);
            max-width: 460px;
            pointer-events: none;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .fc-admin-toast {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 15px 16px;
            border-radius: 16px;
            background: #FFFFFF;
            box-shadow: 0 18px 44px rgba(0, 13, 39, 0.16), 0 2px 8px rgba(0, 13, 39, 0.06);
            pointer-events: auto;
            opacity: 0;
            transform: translateY(-16px);
            transition: opacity 0.28s ease, transform 0.28s ease;
        }
        .fc-admin-toast.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .fc-admin-toast-icon {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #DCFCE7;
            color: #16A34A;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .fc-admin-toast-content {
            flex: 1;
        }
        .fc-admin-toast-title {
            margin: 0 0 3px;
            font-size: 15px;
            font-weight: 700;
            color: #0F172A;
        }
        .fc-admin-toast-msg {
            margin: 0;
            font-size: 13.5px;
            color: #475569;
        }
        .fc-admin-toast-close {
            width: 32px;
            height: 32px;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: #64748B;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .fc-admin-toast-close:hover {
            background: #F1F5F9;
            color: #0F172A;
        }
    </style>
    <div class="fc-admin-toast-root" aria-live="polite">
        <div id="fc-admin-toast" class="fc-admin-toast" role="status">
            <span class="fc-admin-toast-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </span>
            <div class="fc-admin-toast-content">
                <p class="fc-admin-toast-title"><?php echo esc_html($toast_title); ?></p>
                <p class="fc-admin-toast-msg"><?php echo esc_html($toast_message); ?></p>
            </div>
            <button type="button" id="fc-admin-toast-close" class="fc-admin-toast-close" aria-label="<?php esc_attr_e('Tutup notifikasi', 'fresh-consultant'); ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
    </div>
    <script>
        (function () {
            var toast = document.getElementById('fc-admin-toast');
            var closeBtn = document.getElementById('fc-admin-toast-close');
            if (!toast) {
                return;
            }
            requestAnimationFrame(function () {
                toast.classList.add('is-visible');
            });
            var hideToast = function () {
                toast.classList.remove('is-visible');
            };
            var timer = setTimeout(hideToast, 5500);
            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    clearTimeout(timer);
                    hideToast();
                });
            }
        })();
    </script>
    <?php
}
add_action('admin_footer', 'fc_render_admin_pelatihan_toast');
