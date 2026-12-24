<?php

/**
 * CPP Social Links: icons from the "Social links" menu.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$social_list = cpp_social_html(cpp_menu_get_items('cpp-social'));

if ($social_list === '') {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p>Assign a menu to "Social links" in Appearance → Menus.</p>';
    }

    return;
}
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
    <?php echo $social_list; ?>
</div>
