<?php

/**
 * Article archives: the Articles page, and category, tag, and date archives.
 * Page 1 shows a lead article plus a grid of 12; later pages show 12. On
 * Articles, the newest sticky post leads; elsewhere the newest post does.
 * Author archives are off. CPP Articles renders the posts.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

const CPP_ARTICLES_GRID = 12;

/**
 * The sticky post that leads the Articles page, or 0 if there isn't one.
 * Only the newest published sticky post counts.
 */
function cpp_articles_lead_sticky(): int
{
    static $articles_sticky_id = null;

    if ($articles_sticky_id !== null) {
        return $articles_sticky_id;
    }

    $articles_sticky_ids = array_filter(array_map('intval', (array) get_option('sticky_posts', [])));
    $articles_sticky_id  = 0;

    if ($articles_sticky_ids) {
        $articles_sticky = get_posts([
            'post__in'            => $articles_sticky_ids,
            'posts_per_page'      => 1,
            'post_status'         => 'publish',
            'ignore_sticky_posts' => true,
            'fields'              => 'ids',
        ]);

        $articles_sticky_id = (int) ($articles_sticky[0] ?? 0);
    }

    return $articles_sticky_id;
}

/**
 * Sets the counts for article archives.
 * With a sticky lead: the sticky post is left out of the list, and every
 * page shows 12 (page 1 adds the sticky post on top).
 * Without one: page 1 shows 13, and later pages show 12, offset past page 1.
 */
add_action('pre_get_posts', static function (WP_Query $query): void {
    if (is_admin() || !$query->is_main_query() || $query->is_feed()) {
        return;
    }

    if (!$query->is_home() && !$query->is_category() && !$query->is_tag() && !$query->is_date()) {
        return;
    }

    $articles_page = max(1, (int) $query->get('paged'));

    $query->set('cpp_articles', true);
    $query->set('ignore_sticky_posts', true);
    $query->set('posts_per_page', CPP_ARTICLES_GRID);

    if ($query->is_home() && cpp_articles_lead_sticky()) {
        $query->set('post__not_in', [cpp_articles_lead_sticky()]);

        return;
    }

    if ($articles_page === 1) {
        $query->set('posts_per_page', CPP_ARTICLES_GRID + 1);

        return;
    }

    $query->set('offset', CPP_ARTICLES_GRID + 1 + (($articles_page - 2) * CPP_ARTICLES_GRID));
});

/**
 * With page 1 holding one extra post, WordPress's page count is off by
 * one page in some cases. This recounts it.
 */
add_filter('the_posts', static function (array $posts, WP_Query $query): array {
    if (!$query->get('cpp_articles') || $query->get('post__not_in')) {
        return $posts;
    }

    $articles_total = (int) $query->found_posts;

    $query->max_num_pages = $articles_total <= CPP_ARTICLES_GRID + 1
        ? 1
        : 1 + (int) ceil(($articles_total - CPP_ARTICLES_GRID - 1) / CPP_ARTICLES_GRID);

    return $posts;
}, 10, 2);

/**
 * Author archives are off: they redirect to the Articles page, and author
 * links point there too.
 */
function cpp_articles_url(): string
{
    $articles_page_id = (int) get_option('page_for_posts');

    return $articles_page_id ? (string) get_permalink($articles_page_id) : home_url('/');
}

add_action('template_redirect', static function (): void {
    if (is_author()) {
        wp_safe_redirect(cpp_articles_url(), 301);
        exit;
    }
});

add_filter('author_link', static fn (): string => cpp_articles_url());
