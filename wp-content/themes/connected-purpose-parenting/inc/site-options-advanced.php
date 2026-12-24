<?php

/**
 * Site Options → Advanced: code printed on every front-end page
 * (tag managers, verification tags, pixels).
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

add_action('admin_init', static function (): void {
    cpp_site_options_add_tab('advanced', 'Advanced', 90);

    $advanced_page = cpp_site_options_page('advanced');

    register_setting($advanced_page, 'cpp_advanced', [
        'type'              => 'array',
        'sanitize_callback' => 'cpp_advanced_sanitize',
        'default'           => [],
    ]);

    add_settings_section('cpp_advanced', '', static function (): void {
        echo '<p>Third-party code printed on every page, such as Google Tag Manager. Only paste code from a trusted source.</p>';
    }, $advanced_page);

    $advanced_fields = [
        'head'       => ['Head', 'Inserted at the beginning of the <head> tag.'],
        'body_open'  => ['Body start', 'Inserted just after the opening <body> tag.'],
        'body_close' => ['Body end', 'Inserted just before the closing </body> tag.'],
    ];

    foreach ($advanced_fields as $advanced_key => [$advanced_label, $advanced_description]) {
        add_settings_field(
            "cpp_advanced_{$advanced_key}",
            $advanced_label,
            'cpp_site_options_field',
            $advanced_page,
            'cpp_advanced',
            [
                'option'      => 'cpp_advanced',
                'key'         => $advanced_key,
                'type'        => 'code',
                'description' => $advanced_description,
                'label_for'   => "cpp_advanced_{$advanced_key}",
            ]
        );
    }
});

function cpp_advanced_sanitize(mixed $input): array
{
    $advanced_input = is_array($input) ? $input : [];
    $advanced_clean = [];

    foreach (['head', 'body_open', 'body_close'] as $advanced_key) {
        $advanced_value = (string) ($advanced_input[$advanced_key] ?? '');

        // Raw scripts are only kept for users allowed to post unfiltered HTML.
        $advanced_clean[$advanced_key] = current_user_can('unfiltered_html') ? $advanced_value : wp_kses_post($advanced_value);
    }

    return $advanced_clean;
}

function cpp_advanced_print(string $key): void
{
    $advanced_code = (string) cpp_site_option('cpp_advanced', $key);

    if (trim($advanced_code) !== '') {
        echo "\n" . $advanced_code . "\n"; // Intentionally unescaped: trusted admin code.
    }
}

add_action('wp_head', static function (): void {
    cpp_advanced_print('head');
}, 1);

add_action('wp_body_open', static function (): void {
    cpp_advanced_print('body_open');
}, 1);

add_action('wp_footer', static function (): void {
    cpp_advanced_print('body_close');
}, 99);
