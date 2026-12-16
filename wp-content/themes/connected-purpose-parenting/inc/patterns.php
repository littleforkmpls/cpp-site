<?php

defined('ABSPATH') || exit;

/**
 * Only our patterns in the inserter: no core bundled patterns,
 * and nothing pulled from the wordpress.org Pattern Directory.
 */
add_action('after_setup_theme', function () {
    remove_theme_support('core-block-patterns');
});

add_filter('should_load_remote_block_patterns', '__return_false');


/**
 * Unsynced patterns are fully editable (WordPress 7.0 locks them to content-only
 * by default). Blocks that need protecting should lock themselves.
 */
add_filter('block_editor_settings_all', function ($settings) {
    $settings['disableContentOnlyForUnsyncedPatterns'] = true;

    return $settings;
});

/**
 * Pattern categories. "Sections" holds every full-width page section,
 * whether it's a pattern or a pattern that wraps a custom block.
 */
add_action('init', function () {
    register_block_pattern_category('cpp-sections', array(
        'label'       => __('Sections', 'connected-purpose-parenting'),
        'description' => __('Full-width sections for building pages.', 'connected-purpose-parenting'),
    ));
});
