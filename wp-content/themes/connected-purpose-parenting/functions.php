<?php

/**
 * Connected Purpose Parenting theme. Loads the files in inc/, in order.
 * Blocks register themselves from blocks/ (see inc/theme-blocks.php).
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

(static function (): void {
    $theme_includes = [
        'inc/site-options/site-options.php',
        'inc/site-options/advanced.php',
        'inc/site-options/default-images.php',
        'inc/admin-editor.php',
        'inc/theme-assets.php',
        'inc/theme-blocks.php',
        'inc/theme-block-styles.php',
        'inc/theme-comments-off.php',
        'inc/theme-icons.php',
        'inc/theme-patterns.php',
        'inc/theme-query-mods.php',
        'inc/theme-register-menus.php',
        'inc/theme-security.php',
        'inc/theme-template-helpers.php',
    ];

    foreach ($theme_includes as $theme_include) {
        require_once get_parent_theme_file_path($theme_include);
    }
})();
