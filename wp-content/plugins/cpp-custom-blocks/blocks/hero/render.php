<?php

defined('ABSPATH') || exit;

$cppMediaId  = (int) ($attributes['mediaId'] ?? 0);
$cppFocal    = (array) ($attributes['focalPoint'] ?? []);
$cppPosition = ($attributes['mediaPosition'] ?? 'left') === 'right' ? 'right' : 'left';

$cppObjectPosition = sprintf(
    '%s%% %s%%',
    round((float) ($cppFocal['x'] ?? 0.5) * 100, 2),
    round((float) ($cppFocal['y'] ?? 0.25) * 100, 2)
);

$cppImage = $cppMediaId ? wp_get_attachment_image($cppMediaId, 'full', false, [
    'class'         => 'cpp-hero__img',
    'style'         => 'object-position:' . $cppObjectPosition,
    'sizes'         => '(max-width: 781px) 100vw, 50vw',
    'loading'       => 'eager',
    'fetchpriority' => 'high',
]) : '';

$cppClasses = 'cpp-hero--media-' . $cppPosition . ($cppImage === '' ? ' cpp-hero--no-media' : '');
?>
<section <?php echo get_block_wrapper_attributes(['class' => $cppClasses]); ?>>
    <div class="cpp-hero__inner">
        <?php if ($cppImage !== '') : ?>
            <div class="cpp-hero__media"><?php echo $cppImage; ?></div>
        <?php endif; ?>
        <div class="cpp-hero__content is-layout-flow"><?php echo $content; ?></div>
    </div>
</section>
