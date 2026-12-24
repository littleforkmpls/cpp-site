<?php

defined('ABSPATH') || exit;

$cppFooterItems = cpp_menu_get_items('cpp-footer');

if (!$cppFooterItems) {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p>Assign a menu to "Footer links" in Appearance → Menus.</p>';
    }
    return;
}

$cppFooterTree    = cpp_menu_tree($cppFooterItems);
$cppFooterColumns = [];
$cppFooterRun     = [];

// Parents with children get their own column. Runs of childless items share one.
foreach ($cppFooterTree[0] ?? [] as $cppFooterItem) {
    if (!empty($cppFooterTree[$cppFooterItem->ID])) {
        if ($cppFooterRun) {
            $cppFooterColumns[] = ['parent' => null, 'links' => $cppFooterRun];
            $cppFooterRun       = [];
        }

        $cppFooterColumns[] = ['parent' => $cppFooterItem, 'links' => $cppFooterTree[$cppFooterItem->ID]];
    } else {
        $cppFooterRun[] = $cppFooterItem;
    }
}

if ($cppFooterRun) {
    $cppFooterColumns[] = ['parent' => null, 'links' => $cppFooterRun];
}

// A "#" or empty URL renders as plain text, so a parent can be a label only.
$cppFooterLink = function ($item, string $class): string {
    $url   = (string) $item->url;
    $title = esc_html(wp_strip_all_tags($item->title));

    if ($url === '' || $url === '#') {
        return '<span class="' . esc_attr($class) . '">' . $title . '</span>';
    }

    $isCurrent = $item->type === 'post_type' && (int) $item->object_id === get_queried_object_id();

    return sprintf(
        '<a class="%s" href="%s"%s%s>%s</a>',
        esc_attr($class),
        esc_url($url),
        $isCurrent ? ' aria-current="page"' : '',
        $item->target === '_blank' ? ' target="_blank" rel="noopener"' : '',
        $title
    );
};
?>
<nav <?php echo get_block_wrapper_attributes(['class' => 'cpp-footer-menu', 'aria-label' => 'Footer']); ?>>
    <?php foreach ($cppFooterColumns as $cppFooterColumn) : ?>
        <div class="cpp-footer-menu__col">
            <?php if ($cppFooterColumn['parent']) : ?>
                <?php echo $cppFooterLink($cppFooterColumn['parent'], 'cpp-footer-menu__heading'); ?>
                <ul class="cpp-footer-menu__list">
                    <?php foreach ($cppFooterColumn['links'] as $cppFooterChild) : ?>
                        <li><?php echo $cppFooterLink($cppFooterChild, 'cpp-footer-menu__link'); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <ul class="cpp-footer-menu__list cpp-footer-menu__list--headings">
                    <?php foreach ($cppFooterColumn['links'] as $cppFooterChild) : ?>
                        <li><?php echo $cppFooterLink($cppFooterChild, 'cpp-footer-menu__heading'); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</nav>
