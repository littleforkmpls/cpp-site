<?php

/**
 * Logo helpers, shared by the Logo block and the Navigation drawer.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

/**
 * The logo attachment: the given ID, or the logo set in Site Identity.
 */
function cpp_logo_attachment_id(int $media_id = 0): int
{
    if ($media_id) {
        return $media_id;
    }

    return (int) get_option('site_logo') ?: (int) get_theme_mod('custom_logo');
}

/**
 * An SVG attachment as inline markup that inherits currentColor.
 * Returns '' when the attachment is missing or isn't an SVG.
 */
function cpp_logo_svg(int $attachment_id, int $width = 0): string
{
    static $logo_files = [];

    if (!$attachment_id || get_post_mime_type($attachment_id) !== 'image/svg+xml') {
        return '';
    }

    if (!isset($logo_files[$attachment_id])) {
        $logo_path = get_attached_file($attachment_id);
        $logo_svg  = $logo_path && is_readable($logo_path) ? (string) file_get_contents($logo_path) : '';

        // Drop the XML prolog, doctype, and comments before the <svg> tag.
        $logo_start = stripos($logo_svg, '<svg');
        $logo_svg   = $logo_start === false ? '' : substr($logo_svg, $logo_start);

        // Safe SVG sanitizes on upload; this is a second guard.
        if (preg_match('/<script|\son\w+\s*=|javascript:/i', $logo_svg)) {
            $logo_svg = '';
        }

        $logo_files[$attachment_id] = $logo_svg;
    }

    if ($logo_files[$attachment_id] === '') {
        return '';
    }

    $logo_tags = new WP_HTML_Tag_Processor($logo_files[$attachment_id]);

    if (!$logo_tags->next_tag('svg')) {
        return '';
    }

    $logo_tags->remove_attribute('width');
    $logo_tags->remove_attribute('height');
    $logo_tags->add_class('siteLogo__svg');
    $logo_tags->set_attribute('aria-hidden', 'true');
    $logo_tags->set_attribute('focusable', 'false');

    if ($width > 0) {
        $logo_tags->set_attribute('style', 'width:' . $width . 'px');
    }

    return $logo_tags->get_updated_html();
}
