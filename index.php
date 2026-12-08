<?php

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main id="fc-main-content" class="fc-main">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <div class="fc-entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p><?php esc_html_e('Belum ada konten tersedia.', 'fresh-consultant'); ?></p>
    <?php endif; ?>
</main>
<?php
get_footer();
