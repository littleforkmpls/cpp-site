<?php

/**
 * CPP Legal Menu: a single row of links from the "Legal links" menu.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$legal_items = cpp_menu_get_items('cpp-legal');

if (!$legal_items) {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p>Assign a menu to "Legal links" in Appearance → Menus.</p>';
    }

    return;
}
?>
<nav <?php echo get_block_wrapper_attributes(['class' => 'legalNav', 'aria-label' => 'Legal']); ?>>
    <ul class="legalNav__list">
        <?php foreach ($legal_items as $legal_item) : ?>
            <li class="legalNav__item">
                <a
                    class="legalNav__link"
                    href="<?php echo esc_url($legal_item->url); ?>"
                    <?php echo cpp_menu_is_current($legal_item) ? 'aria-current="page"' : ''; ?>
                    <?php echo $legal_item->target === '_blank' ? 'target="_blank" rel="noopener"' : ''; ?>
                ><?php echo esc_html(wp_strip_all_tags($legal_item->title)); ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
