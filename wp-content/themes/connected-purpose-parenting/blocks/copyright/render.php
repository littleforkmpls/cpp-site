<?php

/**
 * CPP Copyright: "© 2024–2026 Name". The name and first year come from
 * Site Options → Footer; the current year updates itself. In the first
 * year, or with no first year set, it shows just the current year.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$copyright_name  = (string) cpp_site_option('cpp_footer', 'copyright_name') ?: get_bloginfo('name');
$copyright_start = (int) cpp_site_option('cpp_footer', 'copyright_start');
$copyright_now   = (int) wp_date('Y');

$copyright_years = $copyright_start > 0 && $copyright_start < $copyright_now
    ? $copyright_start . '–' . $copyright_now
    : (string) $copyright_now;
?>
<p <?php echo get_block_wrapper_attributes(['class' => 'copyright']); ?>>© <?php echo esc_html(trim($copyright_years . ' ' . $copyright_name)); ?></p>
