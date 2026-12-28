<?php

/**
 * Pattern categories. "Sections" holds every full-width page section.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

add_action('init', static function (): void {
    register_block_pattern_category('cpp-sections', [
        'label'       => __('Sections', 'connected-purpose-parenting'),
        'description' => __('Full-width sections for building pages.', 'connected-purpose-parenting'),
    ]);
});
