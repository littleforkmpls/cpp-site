<?php

/**
 * CPP Testimonial: one quote with a name and an optional detail line.
 * The type size follows the quote's length, so the slides even out.
 * Medium is the base size; short quotes get sizeLarge, long ones sizeSmall.
 * It sits in a testimonials__slide wrapper (the slider's flex item), so the
 * quote itself never knows it's in a slider.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

// Character cutoffs for the type size. Tune these once real quotes are in.
$testimonial_large_max = 100;
$testimonial_small_min = 250;

$testimonial_allowed = [
    'a'      => ['href' => true],
    'strong' => [],
    'em'     => [],
    'br'     => [],
];

$testimonial_quote  = wp_kses($attributes['quote'] ?? '', $testimonial_allowed);
$testimonial_name   = wp_kses($attributes['name'] ?? '', $testimonial_allowed);
$testimonial_detail = wp_kses($attributes['detail'] ?? '', $testimonial_allowed);

if ($testimonial_quote === '') {
    return;
}

$testimonial_length  = mb_strlen(wp_strip_all_tags($testimonial_quote));
$testimonial_classes = ['testimonial'];

if ($testimonial_length <= $testimonial_large_max) {
    $testimonial_classes[] = 'testimonial--sizeLarge';
} elseif ($testimonial_length > $testimonial_small_min) {
    $testimonial_classes[] = 'testimonial--sizeSmall';
}
?>
<div <?php echo get_block_wrapper_attributes([
    'class'                   => 'testimonials__slide',
    'role'                    => 'group',
    'aria-roledescription'    => 'slide',
    'data-testimonials-slide' => '',
]); ?>>
    <figure class="<?php echo esc_attr(implode(' ', $testimonial_classes)); ?>">
        <blockquote class="testimonial__quote">
            <p><?php echo $testimonial_quote; ?></p>
        </blockquote>

        <?php if ($testimonial_name !== '' || $testimonial_detail !== '') : ?>
            <figcaption class="testimonial__cite">
                <?php if ($testimonial_name !== '') : ?>
                    <span class="testimonial__name"><?php echo $testimonial_name; ?></span>
                <?php endif; ?>
                <?php if ($testimonial_detail !== '') : ?>
                    <span class="testimonial__detail"><?php echo $testimonial_detail; ?></span>
                <?php endif; ?>
            </figcaption>
        <?php endif; ?>
    </figure>
</div>
