<?php

defined('ABSPATH') || exit;

/**
 * Custom blocks live in blocks/{name}/. Each one with a block.json is
 * registered, and its optional functions.php holds its PHP helpers.
 */
foreach ((array) glob(get_parent_theme_file_path('blocks/*/functions.php')) as $cppBlockFile) {
    require_once $cppBlockFile;
}

add_action('init', function () {
    foreach ((array) glob(get_parent_theme_file_path('blocks/*/block.json')) as $cppBlockJson) {
        register_block_type(dirname($cppBlockJson));
    }
});

/**
 * Group the custom blocks in their own inserter category.
 */
add_filter('block_categories_all', function (array $categories): array {
    array_unshift($categories, array(
        'slug'  => 'cpp',
        'title' => 'Connected Purpose Parenting',
        'icon'  => null,
    ));

    return $categories;
});
