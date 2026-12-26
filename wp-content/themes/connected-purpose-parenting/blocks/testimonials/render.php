<?php

/**
 * CPP Testimonials: a slider of CPP Testimonial blocks, one at a time.
 * Arrows sit at the sides from 782px and below the quote under that.
 * With one testimonial, the arrows are left out. view.js finds each
 * slider by data-testimonials and its parts by data-testimonials-*.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$testimonials_id    = wp_unique_id('testimonials-');
$testimonials_count = count($block->inner_blocks);
$testimonials_arrow = cpp_blocks_icon('chevron');
?>
<div <?php echo get_block_wrapper_attributes([
    'class'                => 'testimonials',
    'id'                   => $testimonials_id,
    'role'                 => 'region',
    'aria-roledescription' => 'carousel',
    'aria-label'           => 'Testimonials',
    'data-testimonials'    => '',
]); ?>>
    <div class="testimonials__viewport">
        <div class="testimonials__track" id="<?php echo esc_attr($testimonials_id); ?>-track" data-testimonials-track>
            <?php echo $content; ?>
        </div>
    </div>

    <?php if ($testimonials_count > 1) : ?>
        <button class="testimonials__arrow testimonials__arrow--prev" type="button" aria-controls="<?php echo esc_attr($testimonials_id); ?>-track" data-testimonials-prev>
            <span class="isVisuallyHidden">Previous testimonial</span>
            <?php echo $testimonials_arrow; ?>
        </button>
        <button class="testimonials__arrow testimonials__arrow--next" type="button" aria-controls="<?php echo esc_attr($testimonials_id); ?>-track" data-testimonials-next>
            <span class="isVisuallyHidden">Next testimonial</span>
            <?php echo $testimonials_arrow; ?>
        </button>
    <?php endif; ?>
</div>
