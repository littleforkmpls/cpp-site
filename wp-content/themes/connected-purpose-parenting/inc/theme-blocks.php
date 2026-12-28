<?php

/**
 * Custom blocks live in blocks/{name}/. Each one with a block.json is
 * registered, and its optional functions.php holds its PHP helpers.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

(static function (): void {
    foreach ((array) glob(get_parent_theme_file_path('blocks/*/functions.php')) as $block_file) {
        require_once $block_file;
    }
})();

add_action('init', static function (): void {
    foreach ((array) glob(get_parent_theme_file_path('blocks/*/block.json')) as $block_json) {
        register_block_type(dirname($block_json));
    }
});

/**
 * Group the custom blocks in their own inserter category.
 */
add_filter('block_categories_all', static function (array $categories): array {
    array_unshift($categories, [
        'slug'  => 'cpp',
        'title' => 'Connected Purpose Parenting',
        'icon'  => null,
    ]);

    return $categories;
});
