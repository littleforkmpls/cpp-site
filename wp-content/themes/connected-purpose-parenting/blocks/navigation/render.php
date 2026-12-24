<?php

/**
 * CPP Navigation: the header menu. A desktop bar above 1100px, and a
 * slide-in drawer (logo, menu, Clarity Call, social links) at 1100px and
 * below. view.js finds its parts by the ID and data-site-nav-* attributes.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$nav_items = cpp_menu_get_items('cpp-primary');

if (!$nav_items) {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p>Assign a menu to "Main navigation" in Appearance → Menus.</p>';
    }

    return;
}

$nav_tree   = cpp_menu_tree($nav_items);
$nav_cta    = cpp_nav_cta_html(cpp_nav_get_cta($nav_items));
$nav_social = cpp_social_html(cpp_menu_get_items('cpp-social'));

// The drawer's logo is a real Logo block, so it brings its own markup and CSS.
$nav_logo = render_block([
    'blockName'    => 'cpp/logo',
    'attrs'        => ['width' => 150, 'textColor' => 'contrast'],
    'innerBlocks'  => [],
    'innerHTML'    => '',
    'innerContent' => [],
]);
?>
<div <?php echo get_block_wrapper_attributes(['class' => 'siteNav', 'id' => 'site-nav']); ?>>

    <nav class="siteNav__desktop" aria-label="Main" data-site-nav-bar>
        <?php echo cpp_nav_render_list($nav_tree); ?>
    </nav>

    <?php echo $nav_cta; ?>

    <button
        type="button"
        class="siteNav__open"
        aria-expanded="false"
        aria-controls="site-nav-drawer"
        data-site-nav-open
    >
        <span class="isVisuallyHidden">Menu</span>
        <?php echo cpp_blocks_icon('menu'); ?>
    </button>

    <div class="siteNav__backdrop" data-site-nav-close></div>

    <div
        class="siteNav__drawer"
        id="site-nav-drawer"
        role="dialog"
        aria-modal="true"
        aria-label="Menu"
        tabindex="-1"
        data-site-nav-drawer
    >
        <div class="siteNav__drawer__head">
            <div class="siteNav__logo"><?php echo $nav_logo; ?></div>
            <button type="button" class="siteNav__close" data-site-nav-close>
                <span class="isVisuallyHidden">Close menu</span>
                <?php echo cpp_blocks_icon('close'); ?>
            </button>
        </div>

        <nav class="siteNav__drawer__body" aria-label="Main" data-site-nav-menu>
            <?php echo cpp_nav_render_list($nav_tree); ?>
        </nav>

        <?php if ($nav_cta !== '' || $nav_social !== '') : ?>
            <div class="siteNav__drawer__foot">
                <?php echo $nav_cta; ?>
                <?php echo $nav_social; ?>
            </div>
        <?php endif; ?>
    </div>

</div>
