<?php

/**
 * CPP Section: a full-width band with a theme, width, and alignment.
 * Defaults (Light, Narrow, Left) add no modifier.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$section_theme  = in_array($attributes['theme'] ?? '', ['sand', 'teal', 'ink'], true) ? $attributes['theme'] : 'light';
$section_wide   = ($attributes['width'] ?? '') === 'wide';
$section_center = ($attributes['textAlign'] ?? '') === 'center';

$section_classes = ['section'];

if ($section_theme !== 'light') {
    $section_classes[] = 'section--theme' . ucfirst($section_theme);
}

if (in_array($section_theme, ['teal', 'ink'], true)) {
    $section_classes[] = 'section--dark';
}

if ($section_wide) {
    $section_classes[] = 'section--widthWide';
}

if ($section_center) {
    $section_classes[] = 'section--alignCenter';
}
?>
<section <?php echo get_block_wrapper_attributes(['class' => implode(' ', $section_classes)]); ?>>
    <div class="section__inner is-layout-flow"><?php echo $content; ?></div>
</section>
