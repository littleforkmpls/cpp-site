<?php

/**
 * CPP Articles: the posts on an article archive, in a Light, Wide Section.
 * Page 1 opens with a horizontal lead card (the sticky post on Articles,
 * when there is one), then a collection of 12 cards. Later pages are a
 * collection of 12. Counts and the sticky post are set in inc/theme-query-mods.php.
 * Uses the shared .card, .collection, and .pager objects, each in its own slot.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$articles_query = $GLOBALS['wp_query'];
$articles_page  = max(1, (int) get_query_var('paged'));
$articles_max   = (int) $articles_query->max_num_pages;
$articles_posts = $articles_query->posts;
$articles_lead  = $articles_page === 1;

// The sticky post was left out of the query; it leads page 1 of Articles.
if ($articles_lead && is_home() && cpp_articles_lead_sticky()) {
    array_unshift($articles_posts, get_post(cpp_articles_lead_sticky()));
}

$articles_fallback = cpp_default_image('article_image');
$articles_items    = [];

foreach ($articles_posts as $articles_index => $articles_post) {
    $articles_is_lead  = $articles_lead && $articles_index === 0;
    $articles_image_id = (int) get_post_thumbnail_id($articles_post) ?: $articles_fallback;

    // The title follows in the same link, so the image is decorative.
    $articles_items[] = [
        'url'      => get_permalink($articles_post),
        'title'    => get_the_title($articles_post),
        'meta'     => get_the_date('', $articles_post),
        'datetime' => get_the_date('c', $articles_post),
        'layout'   => $articles_is_lead ? 'horizontal' : '',
        'image'    => $articles_image_id ? wp_get_attachment_image($articles_image_id, 'large', false, [
            'class'   => 'card__img',
            'alt'     => '',
            'sizes'   => $articles_is_lead
                ? '(min-width: 782px) 58vw, 100vw'
                : '(min-width: 1101px) 33vw, (min-width: 782px) 50vw, 100vw',
            'loading' => $articles_is_lead ? 'eager' : 'lazy',
        ]) : '',
    ];
}

$articles_lead_item = $articles_lead && $articles_items ? array_shift($articles_items) : null;
$articles_newer     = $articles_page > 1 ? get_previous_posts_page_link() : '';
$articles_older     = $articles_page < $articles_max ? get_next_posts_page_link($articles_max) : '';
?>
<section <?php echo get_block_wrapper_attributes(['class' => 'section section--themeLight section--widthWide']); ?>>
    <div class="section__inner">
        <div class="articles">
            <?php if (!$articles_lead_item && !$articles_items) : ?>
                <div class="articles__bd">
                    <p>No articles yet.</p>
                </div>
            <?php endif; ?>

            <?php if ($articles_lead_item) : ?>
                <div class="articles__lead">
                    <?php cpp_card($articles_lead_item); ?>
                </div>
            <?php endif; ?>

            <?php if ($articles_items) : ?>
                <div class="articles__bd">
                    <div class="collection">
                        <?php foreach ($articles_items as $articles_item) : ?>
                            <div class="collection__item">
                                <?php cpp_card($articles_item); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($articles_newer || $articles_older) : ?>
                <div class="articles__ft">
                    <nav class="pager" aria-label="More articles">
                        <?php if ($articles_newer) : ?>
                            <a class="pager__link pager__link--newer" href="<?php echo esc_url($articles_newer); ?>"><span aria-hidden="true">←</span> Newer</a>
                        <?php endif; ?>
                        <?php if ($articles_older) : ?>
                            <a class="pager__link pager__link--older" href="<?php echo esc_url($articles_older); ?>">Older <span aria-hidden="true">→</span></a>
                        <?php endif; ?>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
