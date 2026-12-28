<?php

/**
 * Menu locations and the helpers the menu blocks share.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

/**
 * Menu locations. Registering these also brings back Appearance → Menus.
 */
add_action('init', static function (): void {
    register_nav_menus([
        'cpp-primary' => 'Main navigation',
        'cpp-social'  => 'Social links',
        'cpp-footer'  => 'Footer links',
        'cpp-legal'   => 'Legal links',
    ]);
});

/**
 * Menu items for a location, skipping items whose page was deleted.
 */
function cpp_menu_get_items(string $location): array
{
    $menu_locations = get_nav_menu_locations();

    if (empty($menu_locations[$location])) {
        return [];
    }

    $menu_items = wp_get_nav_menu_items($menu_locations[$location]);

    if (!$menu_items) {
        return [];
    }

    return array_values(array_filter($menu_items, static fn (WP_Post $item): bool => empty($item->_invalid)));
}

/**
 * Group items by parent ID.
 */
function cpp_menu_tree(array $items): array
{
    $menu_by_parent = [];

    foreach ($items as $item) {
        $menu_by_parent[(int) $item->menu_item_parent][] = $item;
    }

    return $menu_by_parent;
}

/**
 * Whether a menu item points at the page being viewed.
 */
function cpp_menu_is_current(WP_Post $item): bool
{
    return $item->type === 'post_type' && (int) $item->object_id === get_queried_object_id();
}

/**
 * Icon name for a social URL, matched on the real domain.
 * mailto: links get the email icon; anything unrecognized gets the globe.
 */
function cpp_social_icon(string $url): string
{
    if (stripos($url, 'mailto:') === 0) {
        return 'email';
    }

    $social_domains = [
        'instagram.com'      => 'instagram',
        'facebook.com'       => 'facebook',
        'fb.com'             => 'facebook',
        'linkedin.com'       => 'linkedin',
        'lnkd.in'            => 'linkedin',
        'youtube.com'        => 'youtube',
        'youtu.be'           => 'youtube',
        'tiktok.com'         => 'tiktok',
        'pinterest.com'      => 'pinterest',
        'pin.it'             => 'pinterest',
        'x.com'              => 'x',
        'twitter.com'        => 'x',
        'threads.net'        => 'threads',
        'threads.com'        => 'threads',
        'bsky.app'           => 'bluesky',
        'spotify.com'        => 'spotify',
        'podcasts.apple.com' => 'apple-podcasts',
        'goodreads.com'      => 'goodreads',
        'amazon.com'         => 'amazon',
        'amzn.to'            => 'amazon',
        'substack.com'       => 'substack',
    ];

    $social_host = strtolower((string) wp_parse_url($url, PHP_URL_HOST));

    foreach ($social_domains as $social_domain => $social_icon) {
        // Exact domain or any subdomain of it (www., m., name.substack.com, ...).
        if ($social_host === $social_domain || str_ends_with($social_host, '.' . $social_domain)) {
            return $social_icon;
        }
    }

    return 'website';
}

/**
 * The Social Links list. Used by the Social Links block and the nav drawer;
 * both load the Social Links stylesheet.
 */
function cpp_social_html(array $items): string
{
    if (!$items) {
        return '';
    }

    $social_html = '';

    foreach ($items as $item) {
        $social_html .= sprintf(
            '<li class="socialLinks__item"><a class="socialLinks__link" href="%s" aria-label="%s"%s>%s</a></li>',
            esc_url($item->url, ['http', 'https', 'mailto']),
            esc_attr(wp_strip_all_tags($item->title)),
            $item->target === '_blank' ? ' target="_blank" rel="noopener"' : '',
            cpp_blocks_icon(cpp_social_icon($item->url))
        );
    }

    return '<ul class="socialLinks">' . $social_html . '</ul>';
}
