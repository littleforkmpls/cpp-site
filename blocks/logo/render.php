<?php

defined('ABSPATH') || exit;

$cppSvg = cpp_logo_svg(
    cpp_logo_attachment_id((int) ($attributes['mediaId'] ?? 0)),
    (int) ($attributes['width'] ?? 200)
);

if ($cppSvg === '') {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p>Set an SVG logo in Site Identity, or pick one in the block settings.</p>';
    }
    return;
}

$cppLabel = get_bloginfo('name');
?>
<div <?php echo get_block_wrapper_attributes(['class' => 'cpp-logo']); ?>>
    <?php if (!empty($attributes['isLink'])) : ?>
        <a class="cpp-logo__link" href="<?php echo esc_url(home_url('/')); ?>" rel="home" aria-label="<?php echo esc_attr($cppLabel); ?>">
            <?php echo $cppSvg; ?>
        </a>
    <?php else : ?>
        <span class="cpp-logo__link" role="img" aria-label="<?php echo esc_attr($cppLabel); ?>">
            <?php echo $cppSvg; ?>
        </span>
    <?php endif; ?>
</div>
