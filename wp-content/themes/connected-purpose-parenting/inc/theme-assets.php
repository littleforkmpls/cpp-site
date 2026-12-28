<?php

/**
 * Stylesheets for the front end and the editor. All CSS lives in
 * assets/css/src and is bundled by the deploy (Lightning CSS) into
 * assets/css/dist/app.css. Blocks don't carry their own CSS.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

const CPP_APP_CSS = 'assets/css/dist/app.css';

/**
 * The editor canvas gets the same CSS, so blocks look the same there.
 */
add_action('after_setup_theme', static function (): void {
    add_editor_style(CPP_APP_CSS);
});

/**
 * The front end. Loads after WordPress's global styles (theme.json), which
 * act as the baseline, so our classes win specificity ties. Versioned by file time.
 */
add_action('wp_enqueue_scripts', static function (): void {
    $enqueue_path = get_parent_theme_file_path(CPP_APP_CSS);

    if (!file_exists($enqueue_path)) {
        return;
    }

    wp_enqueue_style(
        'connected-purpose-parenting-style',
        get_parent_theme_file_uri(CPP_APP_CSS),
        ['global-styles'],
        (string) filemtime($enqueue_path)
    );
});
