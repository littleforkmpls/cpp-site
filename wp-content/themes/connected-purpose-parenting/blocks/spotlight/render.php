<?php

defined('ABSPATH') || exit;

$cppSpotlightMediaId  = (int) ($attributes['mediaId'] ?? 0);
$cppSpotlightShape    = in_array($attributes['imageShape'] ?? '', ['portrait', 'square', 'landscape'], true) ? $attributes['imageShape'] : 'original';
$cppSpotlightWidth    = in_array($attributes['imageWidth'] ?? '', ['small', 'large'], true) ? $attributes['imageWidth'] : 'medium';
$cppSpotlightPosition = ($attributes['mediaPosition'] ?? '') === 'right' ? 'right' : 'left';
$cppSpotlightFocal    = (array) ($attributes['focalPoint'] ?? []);

$cppSpotlightImageAttrs = [
    'class' => 'cpp-spotlight__img',
    'sizes' => [
        'small'  => '(max-width: 781px) 100vw, (max-width: 1340px) 33vw, 420px',
        'medium' => '(max-width: 781px) 100vw, (max-width: 1340px) 42vw, 530px',
        'large'  => '(max-width: 781px) 100vw, (max-width: 1340px) 50vw, 640px',
    ][$cppSpotlightWidth],
];

// Only cropped shapes use the focal point.
if ($cppSpotlightShape !== 'original') {
    $cppSpotlightImageAttrs['style'] = sprintf(
        'object-position:%s%% %s%%',
        round((float) ($cppSpotlightFocal['x'] ?? 0.5) * 100, 2),
        round((float) ($cppSpotlightFocal['y'] ?? 0.5) * 100, 2)
    );
}

$cppSpotlightImage = $cppSpotlightMediaId
    ? wp_get_attachment_image($cppSpotlightMediaId, 'full', false, $cppSpotlightImageAttrs)
    : '';

$cppSpotlightClasses = $cppSpotlightImage === ''
    ? 'cpp-spotlight--no-media'
    : 'cpp-spotlight--shape-' . $cppSpotlightShape . ' cpp-spotlight--width-' . $cppSpotlightWidth
        . ' cpp-spotlight--media-' . $cppSpotlightPosition;
?>
<div <?php echo get_block_wrapper_attributes(['class' => $cppSpotlightClasses]); ?>>
    <?php if ($cppSpotlightImage !== '') : ?>
        <div class="cpp-spotlight__media"><?php echo $cppSpotlightImage; ?></div>
    <?php endif; ?>
    <div class="cpp-spotlight__content is-layout-flow"><?php echo $content; ?></div>
</div>
