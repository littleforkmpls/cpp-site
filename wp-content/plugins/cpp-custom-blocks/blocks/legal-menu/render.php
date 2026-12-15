<?php

defined('ABSPATH') || exit;

$cppLegalItems = cpp_menu_get_items('cpp-legal');

if (!$cppLegalItems) {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p>Assign a menu to "Legal links" in Appearance → Menus.</p>';
    }
    return;
}
?>
<nav <?php echo get_block_wrapper_attributes(['class' => 'cpp-legal-menu', 'aria-label' => 'Legal']); ?>>
    <ul class="cpp-legal-menu__list">
        <?php foreach ($cppLegalItems as $cppLegalItem) : ?>
            <?php
            $cppLegalCurrent = $cppLegalItem->type === 'post_type'
                && (int) $cppLegalItem->object_id === get_queried_object_id();
            ?>
            <li><a href="<?php echo esc_url($cppLegalItem->url); ?>"<?php echo $cppLegalCurrent ? ' aria-current="page"' : ''; ?><?php echo $cppLegalItem->target === '_blank' ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html(wp_strip_all_tags($cppLegalItem->title)); ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>
