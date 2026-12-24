<?php

/**
 * CPP Spotlight: an image beside a heading, text, and buttons, inside a
 * CPP Section. Without an image, the text fills one centered column.
 * Defaults (Original shape, Medium width, image left) add no modifier.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$spotlight_media_id = (int) ($attributes['mediaId'] ?? 0);
$spotlight_shape    = in_array($attributes['imageShape'] ?? '', ['portrait', 'square', 'landscape'], true) ? $attributes['imageShape'] : 'original';
$spotlight_width    = in_array($attributes['imageWidth'] ?? '', ['small', 'large'], true) ? $attributes['imageWidth'] : 'medium';
$spotlight_right    = ($attributes['mediaPosition'] ?? '') === 'right';
$spotlight_focal    = (array) ($attributes['focalPoint'] ?? []);

$spotlight_image_attrs = [
    'class' => 'spotlight__img',
    'sizes' => [
        'small'  => '(min-width: 1340px) 420px, (min-width: 782px) 33vw, 100vw',
        'medium' => '(min-width: 1340px) 530px, (min-width: 782px) 42vw, 100vw',
        'large'  => '(min-width: 1340px) 640px, (min-width: 782px) 50vw, 100vw',
    ][$spotlight_width],
];

// Only cropped shapes use the focal point.
if ($spotlight_shape !== 'original') {
    $spotlight_image_attrs['style'] = sprintf(
        'object-position:%s%% %s%%',
        round((float) ($spotlight_focal['x'] ?? 0.5) * 100, 2),
        round((float) ($spotlight_focal['y'] ?? 0.5) * 100, 2)
    );
}

$spotlight_image = $spotlight_media_id
    ? wp_get_attachment_image($spotlight_media_id, 'full', false, $spotlight_image_attrs)
    : '';

$spotlight_classes = ['spotlight'];

if ($spotlight_image === '') {
    $spotlight_classes[] = 'spotlight--noMedia';
} else {
    if ($spotlight_shape !== 'original') {
        $spotlight_classes[] = 'spotlight--shape' . ucfirst($spotlight_shape);
    }

    if ($spotlight_width !== 'medium') {
        $spotlight_classes[] = 'spotlight--width' . ucfirst($spotlight_width);
    }

    if ($spotlight_right) {
        $spotlight_classes[] = 'spotlight--mediaRight';
    }
}
?>
<div <?php echo get_block_wrapper_attributes(['class' => implode(' ', $spotlight_classes)]); ?>>
    <?php if ($spotlight_image !== '') : ?>
        <div class="spotlight__media"><?php echo $spotlight_image; ?></div>
    <?php endif; ?>
    <div class="spotlight__content is-layout-flow"><?php echo $content; ?></div>
</div>
