<?php

/**
 * Site Options → Default Images: images used when content doesn't have its
 * own. Read one with cpp_default_image('article_image').
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

add_action('admin_init', static function (): void {
    cpp_site_options_add_tab('default-images', 'Default Images', 30);

    $images_page = cpp_site_options_page('default-images');

    register_setting($images_page, 'cpp_default_images', [
        'type'              => 'array',
        'sanitize_callback' => 'cpp_default_images_sanitize',
        'default'           => [],
    ]);

    add_settings_section('cpp_default_images', 'Default Images', static function (): void {
        echo '<p>Images used when content doesn\'t have its own.</p>';
    }, $images_page);

    $images_fields = [
        'article_image' => ['Article image', 'Shown on articles without a featured image.'],
    ];

    foreach ($images_fields as $images_key => [$images_label, $images_description]) {
        add_settings_field(
            "cpp_default_images_{$images_key}",
            $images_label,
            'cpp_site_options_field',
            $images_page,
            'cpp_default_images',
            [
                'option'      => 'cpp_default_images',
                'key'         => $images_key,
                'type'        => 'image',
                'description' => $images_description,
                'label_for'   => "cpp_default_images_{$images_key}",
            ]
        );
    }
});

function cpp_default_images_sanitize(mixed $input): array
{
    $images_input = is_array($input) ? $input : [];
    $images_id    = absint($images_input['article_image'] ?? 0);

    return [
        'article_image' => $images_id && wp_attachment_is_image($images_id) ? $images_id : '',
    ];
}

/**
 * A default image's attachment ID, or 0 if none is set.
 */
function cpp_default_image(string $key): int
{
    $images_id = (int) cpp_site_option('cpp_default_images', $key, 0);

    return $images_id && wp_attachment_is_image($images_id) ? $images_id : 0;
}
