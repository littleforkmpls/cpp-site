<?php

/**
 * Comments are off for good on this site. This removes them everywhere:
 * post type support, front end, REST, feeds, pingbacks, admin, and the editor.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

/**
 * Comment blocks to remove from the editor. Add any new comment blocks a
 * WordPress release introduces.
 */
const CPP_COMMENT_BLOCKS = [
    'core/comments',
    'core/comment-template',
    'core/comment-author-name',
    'core/comment-content',
    'core/comment-date',
    'core/comment-edit-link',
    'core/comment-reply-link',
    'core/comments-title',
    'core/comments-pagination',
    'core/comments-pagination-next',
    'core/comments-pagination-numbers',
    'core/comments-pagination-previous',
    'core/latest-comments',
    'core/post-comments',
    'core/post-comments-count',
    'core/post-comments-form',
    'core/post-comments-link',
];

/**
 * No post type supports comments or trackbacks.
 */
add_action('init', static function (): void {
    foreach (get_post_types() as $comments_post_type) {
        remove_post_type_support($comments_post_type, 'comments');
        remove_post_type_support($comments_post_type, 'trackbacks');
    }
}, 100);

/**
 * Closed everywhere, and existing comments never show.
 */
add_filter('comments_open', '__return_false', 20);
add_filter('pings_open', '__return_false', 20);
add_filter('comments_array', '__return_empty_array', 20);
add_filter('get_comments_number', '__return_zero', 20);

/**
 * No comments REST endpoints.
 */
add_filter('rest_endpoints', static function (array $endpoints): array {
    foreach (array_keys($endpoints) as $comments_route) {
        if (str_starts_with($comments_route, '/wp/v2/comments')) {
            unset($endpoints[$comments_route]);
        }
    }

    return $endpoints;
});

/**
 * No comment feeds: drop the head link, and send the feed URLs home.
 */
add_filter('feed_links_show_comments_feed', '__return_false');

add_action('template_redirect', static function (): void {
    if (is_comment_feed()) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
});

/**
 * No pingbacks: no header, no XML-RPC methods, and no outgoing pings.
 */
add_filter('wp_headers', static function (array $headers): array {
    unset($headers['X-Pingback']);

    return $headers;
});

add_filter('xmlrpc_methods', static function (array $methods): array {
    unset($methods['pingback.ping'], $methods['pingback.extensions.getPingbacks']);

    return $methods;
});

add_action('pre_ping', static function (array &$links): void {
    $links = [];
});

/**
 * Admin: no Comments menu or Discussion settings, and those screens redirect
 * to the dashboard.
 */
add_action('admin_menu', static function (): void {
    remove_menu_page('edit-comments.php');
    remove_submenu_page('options-general.php', 'options-discussion.php');
});

add_action('admin_init', static function (): void {
    global $pagenow;

    if (in_array($pagenow, ['edit-comments.php', 'comment.php', 'options-discussion.php'], true)) {
        wp_safe_redirect(admin_url());
        exit;
    }
});

/**
 * No comments bubble in the admin bar.
 */
add_action('admin_bar_menu', static function (WP_Admin_Bar $admin_bar): void {
    $admin_bar->remove_node('comments');
}, 100);

/**
 * Remove the comment blocks from the editor and Site Editor.
 */
add_action('enqueue_block_editor_assets', static function (): void {
    wp_register_script('cpp-disable-comments', '', ['wp-blocks', 'wp-dom-ready'], false, true);
    wp_enqueue_script('cpp-disable-comments');
    wp_add_inline_script(
        'cpp-disable-comments',
        sprintf(
            'wp.domReady(function () { %s.forEach(function (name) { if (wp.blocks.getBlockType(name)) { wp.blocks.unregisterBlockType(name); } }); });',
            wp_json_encode(CPP_COMMENT_BLOCKS)
        )
    );
});
