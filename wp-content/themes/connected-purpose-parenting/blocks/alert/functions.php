<?php

/**
 * Site Alert: the announcement bar at the top of every page, managed in
 * Site Options → Site Alert.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

/**
 * HTML allowed in the alert message.
 */
const CPP_SITE_ALERT_HTML = [
    'a'      => ['href' => true, 'target' => true, 'rel' => true],
    'strong' => [],
    'em'     => [],
    'br'     => [],
];

add_action('admin_init', static function (): void {
    cpp_site_options_add_tab('alert', 'Site Alert', 10);

    $alert_page = cpp_site_options_page('alert');

    register_setting($alert_page, 'cpp_site_alert', [
        'type'              => 'array',
        'sanitize_callback' => 'cpp_site_alert_sanitize',
        'default'           => [],
    ]);

    add_settings_section('cpp_site_alert', '', static function (): void {
        echo '<p>An announcement shown at the top of every page.</p>';
    }, $alert_page);

    $alert_fields = [
        'enabled'  => ['Status', 'checkbox', 'Show the alert.'],
        'message'  => ['Message', 'textarea', 'One short line. Links are allowed.'],
        'end_date' => ['End date', 'date', 'Optional. The alert turns off after this day.'],
    ];

    foreach ($alert_fields as $alert_key => [$alert_label, $alert_type, $alert_description]) {
        add_settings_field(
            "cpp_site_alert_{$alert_key}",
            $alert_label,
            'cpp_site_options_field',
            $alert_page,
            'cpp_site_alert',
            [
                'option'      => 'cpp_site_alert',
                'key'         => $alert_key,
                'type'        => $alert_type,
                'description' => $alert_description,
                'label_for'   => "cpp_site_alert_{$alert_key}",
            ]
        );
    }
});

function cpp_site_alert_sanitize(mixed $input): array
{
    $alert_input = is_array($input) ? $input : [];
    $alert_date  = sanitize_text_field((string) ($alert_input['end_date'] ?? ''));

    return [
        'enabled'  => !empty($alert_input['enabled']),
        'message'  => trim(wp_kses((string) ($alert_input['message'] ?? ''), CPP_SITE_ALERT_HTML)),
        'end_date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $alert_date) ? $alert_date : '',
    ];
}

/**
 * The alert settings if it should show right now, otherwise null.
 */
function cpp_site_alert_active(): ?array
{
    $alert = get_option('cpp_site_alert', []);

    if (!is_array($alert) || empty($alert['enabled']) || empty($alert['message'])) {
        return null;
    }

    // Site timezone; the alert shows through the end of its end date.
    if (!empty($alert['end_date']) && current_time('Y-m-d') > $alert['end_date']) {
        return null;
    }

    return $alert;
}
