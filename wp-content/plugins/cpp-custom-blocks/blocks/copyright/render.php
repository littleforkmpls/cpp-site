<?php

defined('ABSPATH') || exit;

$cppCopyrightStart  = (int) ($attributes['startYear'] ?? 0);
$cppCopyrightNow    = (int) wp_date('Y');
$cppCopyrightHolder = (string) ($attributes['holder'] ?? '');

// "2026" in the first year, "2026–2027" after that.
$cppCopyrightYears = $cppCopyrightStart > 0 && $cppCopyrightStart < $cppCopyrightNow
    ? $cppCopyrightStart . '–' . $cppCopyrightNow
    : (string) $cppCopyrightNow;
?>
<p <?php echo get_block_wrapper_attributes(); ?>>© <?php echo esc_html(trim($cppCopyrightYears . ' ' . $cppCopyrightHolder)); ?></p>
