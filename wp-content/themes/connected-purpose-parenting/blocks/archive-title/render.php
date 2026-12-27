<?php

/**
 * CPP Archive Title: the teal title band on article archives. Uses the
 * Hero's text-only markup and CSS, with the archive's title as the H1.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

if (is_home()) {
    $archive_title = get_the_title((int) get_option('page_for_posts')) ?: 'Articles';
} elseif (is_category() || is_tag()) {
    $archive_title = single_term_title('', false);
} elseif (is_year()) {
    $archive_title = get_the_date('Y');
} elseif (is_month()) {
    $archive_title = get_the_date('F Y');
} elseif (is_day()) {
    $archive_title = get_the_date();
} else {
    $archive_title = 'Articles';
}
?>
<section <?php echo get_block_wrapper_attributes(['class' => 'hero hero--noMedia']); ?>>
    <div class="hero__inner">
        <div class="hero__content is-layout-flow">
            <h1 class="wp-block-heading"><?php echo esc_html((string) $archive_title); ?></h1>
        </div>
    </div>
</section>
