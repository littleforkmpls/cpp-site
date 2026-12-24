<?php

/**
 * CPP Footer Menu: columns from the "Footer links" menu. Top-level items
 * with children become columns with a heading; runs of childless top-level
 * items share one column of headings. A "#" or empty URL renders as plain
 * text, so a heading can be a label only.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$footer_items = cpp_menu_get_items('cpp-footer');

if (!$footer_items) {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p>Assign a menu to "Footer links" in Appearance → Menus.</p>';
    }

    return;
}

$footer_tree    = cpp_menu_tree($footer_items);
$footer_columns = [];
$footer_run     = [];

foreach ($footer_tree[0] ?? [] as $footer_item) {
    if (!empty($footer_tree[$footer_item->ID])) {
        if ($footer_run) {
            $footer_columns[] = ['parent' => null, 'links' => $footer_run];
            $footer_run       = [];
        }

        $footer_columns[] = ['parent' => $footer_item, 'links' => $footer_tree[$footer_item->ID]];
    } else {
        $footer_run[] = $footer_item;
    }
}

if ($footer_run) {
    $footer_columns[] = ['parent' => null, 'links' => $footer_run];
}

$footer_link = static function (WP_Post $item, string $class): string {
    $link_url   = (string) $item->url;
    $link_title = esc_html(wp_strip_all_tags($item->title));

    if ($link_url === '' || $link_url === '#') {
        return '<span class="' . esc_attr($class) . '">' . $link_title . '</span>';
    }

    return sprintf(
        '<a class="%s" href="%s"%s%s>%s</a>',
        esc_attr($class),
        esc_url($link_url),
        cpp_menu_is_current($item) ? ' aria-current="page"' : '',
        $item->target === '_blank' ? ' target="_blank" rel="noopener"' : '',
        $link_title
    );
};
?>
<nav <?php echo get_block_wrapper_attributes(['class' => 'footerNav', 'aria-label' => 'Footer']); ?>>
    <?php foreach ($footer_columns as $footer_column) : ?>
        <div class="footerNav__col">
            <?php if ($footer_column['parent']) : ?>
                <?php echo $footer_link($footer_column['parent'], 'footerNav__heading'); ?>
                <ul class="footerNav__list">
                    <?php foreach ($footer_column['links'] as $footer_child) : ?>
                        <li class="footerNav__item"><?php echo $footer_link($footer_child, 'footerNav__link'); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <ul class="footerNav__list footerNav__list--headings">
                    <?php foreach ($footer_column['links'] as $footer_child) : ?>
                        <li class="footerNav__item"><?php echo $footer_link($footer_child, 'footerNav__heading'); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</nav>
