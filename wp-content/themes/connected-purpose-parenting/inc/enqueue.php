<?php

/**
 * Stylesheets for the front end and the editor.
 *
 * @package WordPress
 * @since Connected Purpose Parenting 1.0
 */

defined('ABSPATH') || exit;

if (!function_exists('connected_purpose_parenting_editor_style')) :
    /**
     * Enqueues editor-style.css in the editors.
     *
     * @since Connected Purpose Parenting 1.0
     *
     * @return void
     */
    function connected_purpose_parenting_editor_style()
    {
        add_editor_style(['assets/css/editor-style.css', 'style.css']);
    }
endif;
add_action('after_setup_theme', 'connected_purpose_parenting_editor_style');

if (!function_exists('connected_purpose_parenting_enqueue_styles')) :
    /**
     * Enqueues the theme stylesheet on the front.
     * Uses style.min.css when the deploy has built it, otherwise style.css.
     *
     * @since Connected Purpose Parenting 1.0
     *
     * @return void
     */
    function connected_purpose_parenting_enqueue_styles()
    {
        $src = file_exists(get_parent_theme_file_path('style.min.css')) ? 'style.min.css' : 'style.css';

        wp_enqueue_style(
            'connected-purpose-parenting-style',
            get_parent_theme_file_uri($src),
            array(),
            filemtime(get_parent_theme_file_path($src))
        );
        wp_style_add_data(
            'connected-purpose-parenting-style',
            'path',
            get_parent_theme_file_path($src)
        );
    }
endif;
add_action('wp_enqueue_scripts', 'connected_purpose_parenting_enqueue_styles');
