<?php

/**
 * Connected Purpose Parenting theme. Loads every file in inc/.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

(static function (): void {
    foreach ((array) glob(get_parent_theme_file_path('inc/*.php')) as $inc_file) {
        require_once $inc_file;
    }
})();
