<?php

/**
 * CPP Logo: the site logo as an inline SVG, so it takes the text color.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$logo_svg = cpp_logo_svg(
    cpp_logo_attachment_id((int) ($attributes['mediaId'] ?? 0)),
    (int) ($attributes['width'] ?? 200)
);

if ($logo_svg === '') {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p>Set an SVG logo in Site Identity, or pick one in the block settings.</p>';
    }

    return;
}

$logo_label = get_bloginfo('name');
?>
<div <?php echo get_block_wrapper_attributes(['class' => 'siteLogo']); ?>>
    <?php if (!empty($attributes['isLink'])) : ?>
        <a
            class="siteLogo__link"
            href="<?php echo esc_url(home_url('/')); ?>"
            rel="home"
            aria-label="<?php echo esc_attr($logo_label); ?>"
        ><?php echo $logo_svg; ?></a>
    <?php else : ?>
        <span
            class="siteLogo__link"
            role="img"
            aria-label="<?php echo esc_attr($logo_label); ?>"
        ><?php echo $logo_svg; ?></span>
    <?php endif; ?>
</div>
