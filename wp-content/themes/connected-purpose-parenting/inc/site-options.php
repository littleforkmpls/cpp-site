<?php

/**
 * Appearance → Site Options: a tabbed Settings API page for sitewide content.
 *
 * Each feature registers its own tab on admin_init with cpp_site_options_add_tab(),
 * then its settings and sections on cpp_site_options_page($tab).
 * One option per feature, stored as an array.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

const CPP_SITE_OPTIONS_PAGE = 'cpp-site-options';

add_action('admin_menu', static function (): void {
    add_theme_page(
        'Site Options',
        'Site Options',
        'manage_options',
        CPP_SITE_OPTIONS_PAGE,
        'cpp_site_options_render'
    );
});

/**
 * Register a tab. Lower order shows first.
 */
function cpp_site_options_add_tab(string $slug, string $label, int $order = 10): void
{
    $GLOBALS['cpp_site_options_tabs'][$slug] = [
        'label' => $label,
        'order' => $order,
    ];
}

function cpp_site_options_tabs(): array
{
    $tabs = $GLOBALS['cpp_site_options_tabs'] ?? [];

    uasort($tabs, static fn (array $a, array $b): int => $a['order'] <=> $b['order']);

    return $tabs;
}

/**
 * Settings page and group ID for a tab.
 */
function cpp_site_options_page(string $tab): string
{
    return CPP_SITE_OPTIONS_PAGE . '-' . $tab;
}

function cpp_site_options_render(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $options_tabs = cpp_site_options_tabs();

    if (!$options_tabs) {
        return;
    }

    $options_current = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : '';

    if (!isset($options_tabs[$options_current])) {
        $options_current = array_key_first($options_tabs);
    }

    $options_base_url = admin_url('themes.php?page=' . CPP_SITE_OPTIONS_PAGE);
    $options_page     = cpp_site_options_page($options_current);
    ?>
    <div class="wrap">
        <h1>Site Options</h1>

        <nav class="nav-tab-wrapper">
            <?php foreach ($options_tabs as $options_slug => $options_tab) : ?>
                <a
                    href="<?php echo esc_url(add_query_arg('tab', $options_slug, $options_base_url)); ?>"
                    class="nav-tab<?php echo $options_slug === $options_current ? ' nav-tab-active' : ''; ?>"
                    <?php echo $options_slug === $options_current ? 'aria-current="page"' : ''; ?>
                ><?php echo esc_html($options_tab['label']); ?></a>
            <?php endforeach; ?>
        </nav>

        <?php settings_errors(); ?>

        <form action="options.php" method="post">
            <?php
            settings_fields($options_page);
            do_settings_sections($options_page);
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

/**
 * Shared field renderer.
 * Args: option, key, type (text|url|date|checkbox|textarea|code|image), description, label_for.
 * An image field stores the attachment ID; assets/js/site-options.js opens the media picker.
 */
function cpp_site_options_field(array $args): void
{
    $field_option = $args['option'];
    $field_key    = $args['key'];
    $field_type   = $args['type'] ?? 'text';
    $field_desc   = $args['description'] ?? '';
    $field_id     = $args['label_for'];
    $field_name   = sprintf('%s[%s]', $field_option, $field_key);
    $field_value  = cpp_site_option($field_option, $field_key);

    switch ($field_type) {
        case 'checkbox':
            printf(
                '<label><input type="checkbox" id="%s" name="%s" value="1"%s> %s</label>',
                esc_attr($field_id),
                esc_attr($field_name),
                checked(!empty($field_value), true, false),
                esc_html($field_desc)
            );
            return;

        case 'textarea':
        case 'code':
            printf(
                '<textarea id="%s" name="%s" rows="%d" class="large-text%s">%s</textarea>',
                esc_attr($field_id),
                esc_attr($field_name),
                $field_type === 'code' ? 6 : 3,
                $field_type === 'code' ? ' code' : '',
                esc_textarea((string) $field_value)
            );
            break;

        case 'image':
            $field_image_id = (int) $field_value;

            printf(
                '<div data-cpp-image-field><input type="hidden" id="%s" name="%s" value="%s">',
                esc_attr($field_id),
                esc_attr($field_name),
                esc_attr($field_image_id ? (string) $field_image_id : '')
            );
            printf(
                '<div data-cpp-image-preview>%s</div>',
                $field_image_id ? wp_get_attachment_image($field_image_id, 'medium', false, ['style' => 'display: block; max-width: 300px; height: auto; margin-bottom: 8px;']) : ''
            );
            printf(
                '<button type="button" class="button" data-cpp-image-select>%s</button> <button type="button" class="button-link button-link-delete" data-cpp-image-remove%s>Remove</button></div>',
                $field_image_id ? 'Replace image' : 'Select image',
                $field_image_id ? '' : ' hidden'
            );
            break;

        default:
            printf(
                '<input type="%s" id="%s" name="%s" value="%s" class="%s">',
                esc_attr($field_type),
                esc_attr($field_id),
                esc_attr($field_name),
                esc_attr((string) $field_value),
                $field_type === 'date' ? '' : 'regular-text'
            );
    }

    if ($field_desc !== '') {
        printf('<p class="description">%s</p>', esc_html($field_desc));
    }
}

/**
 * Read one key from a Site Options section.
 */
function cpp_site_option(string $option, string $key, mixed $default = ''): mixed
{
    $option_values = get_option($option, []);

    return is_array($option_values) && array_key_exists($key, $option_values) ? $option_values[$key] : $default;
}

/**
 * Saving any cpp_ option purges WP Engine's page cache,
 * so changes show on the live site right away.
 */
function cpp_site_options_purge_cache(string $option): void
{
    if (!str_starts_with($option, 'cpp_') || !class_exists('WpeCommon')) {
        return;
    }

    foreach (['purge_memcached', 'purge_varnish_cache'] as $purge_method) {
        if (method_exists('WpeCommon', $purge_method)) {
            WpeCommon::$purge_method();
        }
    }
}

add_action('added_option', 'cpp_site_options_purge_cache');
add_action('updated_option', 'cpp_site_options_purge_cache');

/**
 * The media picker for image fields, on the Site Options page only.
 */
add_action('admin_enqueue_scripts', static function (string $hook_suffix): void {
    if ($hook_suffix !== 'appearance_page_' . CPP_SITE_OPTIONS_PAGE) {
        return;
    }

    $options_script = 'assets/js/site-options.js';

    wp_enqueue_media();
    wp_enqueue_script(
        'cpp-site-options',
        get_theme_file_uri($options_script),
        [],
        (string) filemtime(get_theme_file_path($options_script)),
        true
    );
});
