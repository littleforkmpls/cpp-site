<?php

defined('ABSPATH') || exit;

/**
 * The logo attachment: the given ID, or the logo set in Site Identity.
 */
function cpp_logo_attachment_id(int $mediaId = 0): int
{
    if ($mediaId) {
        return $mediaId;
    }

    return (int) get_option('site_logo') ?: (int) get_theme_mod('custom_logo');
}

/**
 * An SVG attachment as inline markup that inherits currentColor.
 * Returns '' when the attachment is missing or isn't an SVG.
 */
function cpp_logo_svg(int $attachmentId, int $width = 0): string
{
    static $files = [];

    if (!$attachmentId || get_post_mime_type($attachmentId) !== 'image/svg+xml') {
        return '';
    }

    if (!isset($files[$attachmentId])) {
        $path = get_attached_file($attachmentId);
        $svg  = $path && is_readable($path) ? (string) file_get_contents($path) : '';

        // Drop the XML prolog, doctype, and comments before the <svg> tag.
        $start = stripos($svg, '<svg');
        $svg   = $start === false ? '' : substr($svg, $start);

        // Safe SVG sanitizes on upload; this is a second guard.
        if (preg_match('/<script|\son\w+\s*=|javascript:/i', $svg)) {
            $svg = '';
        }

        $files[$attachmentId] = $svg;
    }

    if ($files[$attachmentId] === '') {
        return '';
    }

    $tags = new WP_HTML_Tag_Processor($files[$attachmentId]);

    if (!$tags->next_tag('svg')) {
        return '';
    }

    $tags->remove_attribute('width');
    $tags->remove_attribute('height');
    $tags->add_class('cpp-logo__svg');
    $tags->set_attribute('aria-hidden', 'true');
    $tags->set_attribute('focusable', 'false');

    if ($width > 0) {
        $tags->set_attribute('style', 'width:' . $width . 'px');
    }

    return $tags->get_updated_html();
}
