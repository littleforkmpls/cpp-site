<?php

/**
 * CPP Hero: a full-width band with a photo that fades into the background,
 * beside the eyebrow, headline, text, and buttons. Without a photo it's a
 * text-only header band.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$hero_media_id = (int) ($attributes['mediaId'] ?? 0);
$hero_focal    = (array) ($attributes['focalPoint'] ?? []);
$hero_right    = ($attributes['mediaPosition'] ?? '') === 'right';

$hero_image = $hero_media_id ? wp_get_attachment_image($hero_media_id, 'full', false, [
    'class'         => 'hero__img',
    'style'         => sprintf(
        'object-position:%s%% %s%%',
        round((float) ($hero_focal['x'] ?? 0.5) * 100, 2),
        round((float) ($hero_focal['y'] ?? 0.25) * 100, 2)
    ),
    'sizes'         => '(min-width: 782px) 50vw, 100vw',
    'loading'       => 'eager',
    'fetchpriority' => 'high',
]) : '';

$hero_classes = ['hero'];

if ($hero_image === '') {
    $hero_classes[] = 'hero--noMedia';
} elseif ($hero_right) {
    $hero_classes[] = 'hero--mediaRight';
}
?>
<section <?php echo get_block_wrapper_attributes(['class' => implode(' ', $hero_classes)]); ?>>
    <div class="hero__inner">
        <?php if ($hero_image !== '') : ?>
            <div class="hero__media"><?php echo $hero_image; ?></div>
        <?php endif; ?>
        <div class="hero__content is-layout-flow"><?php echo $content; ?></div>
    </div>
</section>
