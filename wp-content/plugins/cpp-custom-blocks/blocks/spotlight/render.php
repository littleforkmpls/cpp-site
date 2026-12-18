<?php

defined('ABSPATH') || exit;

$cppSpotlightMediaId  = (int) ($attributes['mediaId'] ?? 0);
$cppSpotlightType     = ($attributes['mediaType'] ?? '') === 'cover' ? 'cover' : 'photo';
$cppSpotlightPosition = ($attributes['mediaPosition'] ?? '') === 'right' ? 'right' : 'left';
$cppSpotlightFocal    = (array) ($attributes['focalPoint'] ?? []);

$cppSpotlightImageAttrs = [
    'class' => 'cpp-spotlight__img',
    'sizes' => '(max-width: 781px) 70vw, 360px',
];

// Photos are cropped, so they need the focal point. Book covers never are.
if ($cppSpotlightType === 'photo') {
    $cppSpotlightImageAttrs['sizes'] = '(max-width: 781px) 100vw, (max-width: 1340px) 50vw, 640px';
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
    : 'cpp-spotlight--' . $cppSpotlightType . ' cpp-spotlight--media-' . $cppSpotlightPosition;
?>
<div <?php echo get_block_wrapper_attributes(['class' => $cppSpotlightClasses]); ?>>
    <?php if ($cppSpotlightImage !== '') : ?>
        <div class="cpp-spotlight__media"><?php echo $cppSpotlightImage; ?></div>
    <?php endif; ?>
    <div class="cpp-spotlight__content is-layout-flow"><?php echo $content; ?></div>
</div>
