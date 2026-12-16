<?php

defined('ABSPATH') || exit;

$cppSectionTheme = in_array($attributes['theme'] ?? '', ['light', 'sand', 'teal', 'ink'], true) ? $attributes['theme'] : 'light';
$cppSectionWidth = ($attributes['width'] ?? '') === 'wide' ? 'wide' : 'narrow';
$cppSectionAlign = ($attributes['textAlign'] ?? '') === 'center' ? 'center' : 'left';

$cppSectionClasses = implode(' ', array_filter([
    'cpp-section--theme-' . $cppSectionTheme,
    in_array($cppSectionTheme, ['teal', 'ink'], true) ? 'cpp-section--dark' : '',
    'cpp-section--width-' . $cppSectionWidth,
    'cpp-section--align-' . $cppSectionAlign,
]));
?>
<section <?php echo get_block_wrapper_attributes(['class' => $cppSectionClasses]); ?>>
    <div class="cpp-section__inner is-layout-flow"><?php echo $content; ?></div>
</section>
