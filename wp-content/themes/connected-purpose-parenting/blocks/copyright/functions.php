<?php

/**
 * Site Options → Footer: the copyright name and first year.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

add_action('admin_init', static function (): void {
    cpp_site_options_add_tab('footer', 'Footer', 20);

    $footer_page = cpp_site_options_page('footer');

    register_setting($footer_page, 'cpp_footer', [
        'type'              => 'array',
        'sanitize_callback' => 'cpp_footer_sanitize',
        'default'           => [],
    ]);

    add_settings_section('cpp_footer', 'Copyright', static function (): void {
        echo '<p>The copyright line at the bottom of every page. The current year updates itself.</p>';
    }, $footer_page);

    $footer_fields = [
        'copyright_name'  => ['Name', 'text', 'The legal name, such as Sovady Huston Coaching L.L.C.'],
        'copyright_start' => ['First year', 'number', 'The year the site or business started. Shows as a range, such as 2024–2026.'],
    ];

    foreach ($footer_fields as $footer_key => [$footer_label, $footer_type, $footer_description]) {
        add_settings_field(
            "cpp_footer_{$footer_key}",
            $footer_label,
            'cpp_site_options_field',
            $footer_page,
            'cpp_footer',
            [
                'option'      => 'cpp_footer',
                'key'         => $footer_key,
                'type'        => $footer_type,
                'description' => $footer_description,
                'label_for'   => "cpp_footer_{$footer_key}",
            ]
        );
    }
});

function cpp_footer_sanitize(mixed $input): array
{
    $footer_input = is_array($input) ? $input : [];
    $footer_start = (int) ($footer_input['copyright_start'] ?? 0);

    return [
        'copyright_name'  => sanitize_text_field((string) ($footer_input['copyright_name'] ?? '')),
        'copyright_start' => $footer_start >= 1900 && $footer_start <= 2100 ? $footer_start : '',
    ];
}
