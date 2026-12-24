<?php

defined('ABSPATH') || exit;

/**
 * Blocks that only belong in the header or footer. They're left out of the
 * inserter when editing posts and pages, and stay available in the Site Editor.
 * Ones already placed keep working.
 */
const CPP_SITE_ONLY_BLOCKS = [
    'cpp/alert',
    'cpp/navigation',
    'cpp/logo',
    'cpp/footer-menu',
    'cpp/social-links',
    'cpp/legal-menu',
    'cpp/copyright',
];

add_filter('allowed_block_types_all', function ($allowed, WP_Block_Editor_Context $context) {
    if ($context->name !== 'core/edit-post' || $allowed === false) {
        return $allowed;
    }

    if ($allowed === true) {
        $allowed = array_keys(WP_Block_Type_Registry::get_instance()->get_all_registered());
    }

    return array_values(array_diff((array) $allowed, CPP_SITE_ONLY_BLOCKS));
}, 10, 2);
