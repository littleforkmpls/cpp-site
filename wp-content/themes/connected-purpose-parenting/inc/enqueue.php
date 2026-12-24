<?php

/**
 * Stylesheets for the front end and the editor.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

/**
 * The editor canvas gets the theme CSS, so blocks look the same there.
 */
add_action('after_setup_theme', static function (): void {
    add_editor_style('style.css');
});

/**
 * The front end uses style.min.css when the deploy has built it,
 * otherwise style.css. Versioned by file time.
 */
add_action('wp_enqueue_scripts', static function (): void {
    $enqueue_file = file_exists(get_parent_theme_file_path('style.min.css')) ? 'style.min.css' : 'style.css';
    $enqueue_path = get_parent_theme_file_path($enqueue_file);

    wp_enqueue_style(
        'connected-purpose-parenting-style',
        get_parent_theme_file_uri($enqueue_file),
        [],
        (string) filemtime($enqueue_path)
    );
    wp_style_add_data('connected-purpose-parenting-style', 'path', $enqueue_path);
});
