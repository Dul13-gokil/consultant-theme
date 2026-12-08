<?php

if (!defined('ABSPATH')) {
    exit;
}

$fc_post_id = isset($args['post_id']) ? absint($args['post_id']) : get_the_ID();
if ($fc_post_id <= 0) {
    return;
}

$fc_title       = get_the_title($fc_post_id);
$fc_permalink   = get_permalink($fc_post_id);
$fc_meta        = fc_get_pelatihan_meta($fc_post_id);
$fc_metode_list = get_the_terms($fc_post_id, 'metode_pelatihan');
$fc_kat_list    = get_the_terms($fc_post_id, 'kategori_pelatihan');
$fc_lokasi_list = get_the_terms($fc_post_id, 'lokasi_pelatihan');

$fc_metode_name = (is_array($fc_metode_list) && !empty($fc_metode_list)) ? $fc_metode_list[0]->name : '';
$fc_kat_name    = (is_array($fc_kat_list) && !empty($fc_kat_list)) ? $fc_kat_list[0]->name : '';
$fc_lokasi_name = (is_array($fc_lokasi_list) && !empty($fc_lokasi_list)) ? $fc_lokasi_list[0]->name : '';
$fc_tanggal     = fc_format_indonesian_date($fc_meta['tanggal_mulai']);
$fc_thumb_url   = get_the_post_thumbnail_url($fc_post_id, 'fc-card-thumb');
$fc_local_photo = file_exists(FC_THEME_DIR . '/assets/images/pelatihan-card.jpg')
    ? FC_THEME_URI . '/assets/images/pelatihan-card.jpg'
    : FC_THEME_URI . '/assets/images/card-placeholder.svg';
$fc_image_src   = $fc_thumb_url ? $fc_thumb_url : $fc_local_photo;
$fc_meta_line   = trim($fc_kat_name . ($fc_kat_name !== '' && $fc_lokasi_name !== '' ? ' | ' : '') . $fc_lokasi_name);
?>
<article class="fc-card">
    <a class="fc-card-link" href="<?php echo esc_url((string) $fc_permalink); ?>">
        <div class="fc-card-media">
            <?php if ($fc_metode_name !== '') : ?>
                <span class="fc-card-badge"><?php echo esc_html($fc_metode_name); ?></span>
            <?php endif; ?>
            <img
                class="fc-card-thumb"
                src="<?php echo esc_url($fc_image_src); ?>"
                alt="<?php echo esc_attr($fc_title); ?>"
                width="112"
                height="88"
                loading="lazy"
            >
        </div>
        <div class="fc-card-body">
            <h3 class="fc-card-title"><?php echo esc_html($fc_title); ?></h3>
            <?php if ($fc_meta_line !== '') : ?>
                <p class="fc-card-meta"><?php echo esc_html($fc_meta_line); ?></p>
            <?php endif; ?>
            <?php if ($fc_tanggal !== '') : ?>
                <p class="fc-card-date">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <time datetime="<?php echo esc_attr($fc_meta['tanggal_mulai']); ?>"><?php echo esc_html($fc_tanggal); ?></time>
                </p>
            <?php endif; ?>
        </div>
    </a>
</article>
