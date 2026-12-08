<?php
/*
Template Name: Artikel
*/

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$fc_paged = max(1, get_query_var('paged'), get_query_var('page'));
$fc_posts_query = new WP_Query([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 9,
    'paged'          => $fc_paged,
]);
$fc_fallback_img = file_exists(FC_THEME_DIR . '/assets/images/pelatihan-card.jpg')
    ? FC_THEME_URI . '/assets/images/pelatihan-card.jpg'
    : FC_THEME_URI . '/assets/images/card-placeholder.svg';
?>
<main id="fc-main-content" class="fc-main fc-inner-main">
    <section class="fc-page-banner">
        <div class="fc-container">
            <p class="fc-page-kicker"><?php esc_html_e('Wawasan & Regulasi', 'fresh-consultant'); ?></p>
            <h1 class="fc-page-title"><?php esc_html_e('Artikel Pelatihan & K3', 'fresh-consultant'); ?></h1>
            <p class="fc-page-lead">
                <?php esc_html_e('Informasi terbaru seputar regulasi keselamatan kerja, sistem manajemen ISO, serta panduan peningkatan kompetensi tenaga kerja.', 'fresh-consultant'); ?>
            </p>
        </div>
    </section>

    <section class="fc-inner-section">
        <div class="fc-container">
            <?php if ($fc_posts_query->have_posts()) : ?>
                <div class="fc-article-grid">
                    <?php while ($fc_posts_query->have_posts()) : $fc_posts_query->the_post(); ?>
                        <?php
                        $fc_thumb = get_the_post_thumbnail_url(get_the_ID(), 'fc-card-thumb');
                        $fc_img   = $fc_thumb ? $fc_thumb : $fc_fallback_img;
                        ?>
                        <article class="fc-article-card">
                            <a class="fc-article-card-link" href="<?php the_permalink(); ?>">
                                <div class="fc-article-media">
                                    <img src="<?php echo esc_url($fc_img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="400" height="240" loading="lazy">
                                </div>
                                <div class="fc-article-body">
                                    <time class="fc-article-date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                                        <?php echo esc_html(fc_format_indonesian_date(get_the_date('Y-m-d'))); ?>
                                    </time>
                                    <h2 class="fc-article-title"><?php the_title(); ?></h2>
                                    <p class="fc-article-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                                    <span class="fc-article-more"><?php esc_html_e('Baca selengkapnya', 'fresh-consultant'); ?></span>
                                </div>
                            </a>
                        </article>
                    <?php endwhile; ?>
                </div>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="fc-empty-state">
                    <p><?php esc_html_e('Belum ada artikel yang dipublikasikan. Anda dapat menambahkan artikel baru melalui WP Admin > Posts.', 'fresh-consultant'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
get_footer();
