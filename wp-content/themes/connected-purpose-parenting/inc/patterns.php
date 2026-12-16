<?php

defined('ABSPATH') || exit;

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
