<?php

/**
 * CPP Site Alert: the announcement bar. Renders nothing when the alert is
 * off or past its end date; the editor shows a note instead.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$alert = cpp_site_alert_active();

if (!$alert) {
    if (defined('REST_REQUEST') && REST_REQUEST) {
        echo '<p class="siteAlert__placeholder">Site Alert is off. Manage it in Appearance → Site Options.</p>';
    }

    return;
}

// Links opening in a new tab get rel="noopener".
$alert_message = preg_replace(
    '/<a\s(?![^>]*\brel=)([^>]*\btarget="_blank")/i',
    '<a rel="noopener" $1',
    $alert['message']
);
?>
<div <?php echo get_block_wrapper_attributes(['class' => 'siteAlert']); ?>>
    <p class="siteAlert__message"><?php echo wp_kses($alert_message, CPP_SITE_ALERT_HTML); ?></p>
</div>
