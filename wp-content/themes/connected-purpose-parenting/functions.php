<?php

/**
 * Connected Purpose Parenting functions and definitions.
 *
 * Loads every file in inc/.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @since Connected Purpose Parenting 1.0
 */

defined('ABSPATH') || exit;

foreach ((array) glob(__DIR__ . '/inc/*.php') as $cppThemeFile) {
    require_once $cppThemeFile;
}
