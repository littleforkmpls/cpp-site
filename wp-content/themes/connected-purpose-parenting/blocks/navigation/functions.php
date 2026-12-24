<?php

/**
 * Navigation helpers: the menu list (rendered for both the desktop bar and
 * the drawer) and the Clarity Call button.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

/**
 * Recursive list. The menu-button item is skipped here and rendered as the CTA.
 */
function cpp_nav_render_list(array $by_parent, int $parent_id = 0, bool $is_sub = false): string
{
    if (empty($by_parent[$parent_id])) {
        return '';
    }

    $nav_html = '<ul class="' . ($is_sub ? 'siteNav__sub' : 'siteNav__list') . '">';

    foreach ($by_parent[$parent_id] as $nav_item) {
        if (in_array('menu-button', (array) $nav_item->classes, true)) {
            continue;
        }

        $nav_has_children = !empty($by_parent[$nav_item->ID]);
        $nav_title        = wp_strip_all_tags($nav_item->title);

        $nav_html .= $nav_has_children
            ? '<li class="siteNav__item siteNav__item--hasChildren" data-site-nav-parent>'
            : '<li class="siteNav__item">';

        $nav_html .= sprintf(
            '<a class="siteNav__link" href="%s"%s%s><span class="siteNav__label">%s</span></a>',
            esc_url($nav_item->url),
            cpp_menu_is_current($nav_item) ? ' aria-current="page"' : '',
            $nav_item->target ? ' target="' . esc_attr($nav_item->target) . '" rel="noopener"' : '',
            esc_html($nav_title)
        );

        if ($nav_has_children) {
            $nav_sub_id = wp_unique_id('site-nav-sub-');

            $nav_html .= sprintf(
                '<button type="button" class="siteNav__subToggle" aria-expanded="false" aria-controls="%1$s" data-site-nav-toggle>'
                . '<span class="isVisuallyHidden">Show %2$s submenu</span>%3$s</button>',
                esc_attr($nav_sub_id),
                esc_html($nav_title),
                cpp_blocks_icon('chevron') . cpp_blocks_icon('plus')
            );
            $nav_html .= '<div class="siteNav__subWrap" id="' . esc_attr($nav_sub_id) . '">';
            $nav_html .= cpp_nav_render_list($by_parent, (int) $nav_item->ID, true);
            $nav_html .= '</div>';
        }

        $nav_html .= '</li>';
    }

    return $nav_html . '</ul>';
}

/**
 * The top-level item with the CSS class "menu-button".
 */
function cpp_nav_get_cta(array $items): ?WP_Post
{
    foreach ($items as $item) {
        if ((int) $item->menu_item_parent === 0 && in_array('menu-button', (array) $item->classes, true)) {
            return $item;
        }
    }

    return null;
}

/**
 * Rendered as a real core Button so its global styles load on the front end.
 * Honors the menu item's "Open link in a new tab" setting.
 */
function cpp_nav_cta_html(?WP_Post $item): string
{
    if (!$item) {
        return '';
    }

    $cta_button = sprintf(
        '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button -->'
        . '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="%s"%s>%s</a></div>'
        . '<!-- /wp:button --></div><!-- /wp:buttons -->',
        esc_url($item->url),
        $item->target === '_blank' ? ' target="_blank" rel="noopener"' : '',
        esc_html(wp_strip_all_tags($item->title))
    );

    return '<div class="siteNav__cta">' . do_blocks($cta_button) . '</div>';
}
