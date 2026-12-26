<?php

/**
 * CPP Accordion Item: a native <details>. The title is the <summary>; the
 * inner blocks (paragraphs and lists) are the content. Opens and closes
 * with no JS; the +/− icon follows the [open] attribute in CSS.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

// No links in the title: the whole <summary> is already the toggle.
$accordion_item_title = wp_kses($attributes['title'] ?? '', [
    'strong' => [],
    'em'     => [],
]);

if ($accordion_item_title === '') {
    return;
}
?>
<details <?php echo get_block_wrapper_attributes(['class' => 'accordionItem']); ?>>
    <summary class="accordionItem__title">
        <span class="accordionItem__label"><?php echo $accordion_item_title; ?></span>
        <?php echo cpp_blocks_icon('plus'); ?>
    </summary>
    <div class="accordionItem__content is-layout-flow">
        <?php echo $content; ?>
    </div>
</details>
