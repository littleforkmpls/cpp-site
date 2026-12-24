<?php

/**
 * CPP Eyebrow: a short uppercase label with a rule underneath. The HTML tag
 * is picked for SEO (h1 when it's the page's main heading); the look stays
 * the same.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$eyebrow_content = wp_kses((string) ($attributes['content'] ?? ''), [
    'a'      => ['href' => true, 'target' => true, 'rel' => true],
    'strong' => [],
    'em'     => [],
    'br'     => [],
]);

if (trim(wp_strip_all_tags($eyebrow_content)) === '') {
    return;
}

$eyebrow_tag   = in_array($attributes['level'] ?? '', ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $attributes['level'] : 'p';
$eyebrow_align = in_array($attributes['textAlign'] ?? '', ['center', 'right'], true) ? $attributes['textAlign'] : '';

$eyebrow_classes = $eyebrow_align !== '' ? 'eyebrow eyebrow--align' . ucfirst($eyebrow_align) : 'eyebrow';
?>
<<?php echo $eyebrow_tag; ?> <?php echo get_block_wrapper_attributes(['class' => $eyebrow_classes]); ?>><?php echo $eyebrow_content; ?></<?php echo $eyebrow_tag; ?>>
