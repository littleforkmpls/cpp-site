<?php

/**
 * Editor restrictions. Sovady is a basic CMS user, so the editor offers as
 * few choices as possible. Everything that limits the editor lives here.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

/**
 * Only our patterns in the inserter: no core bundled patterns, and nothing
 * pulled from the wordpress.org Pattern Directory.
 */
add_action('after_setup_theme', static function (): void {
    remove_theme_support('core-block-patterns');
});

add_filter('should_load_remote_block_patterns', '__return_false');

/**
 * Unsynced patterns are fully editable once inserted (WordPress 7.0 locks
 * them to content-only by default). Blocks that need protecting restrict
 * themselves.
 */
add_filter('block_editor_settings_all', static function (array $settings): array {
    $settings['disableContentOnlyForUnsyncedPatterns'] = true;

    return $settings;
});

/**
 * Blocks that only belong in the header or footer. They're left out of the
 * inserter when editing posts and pages, and stay available in the Site
 * Editor. Ones already placed keep working.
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

add_filter('allowed_block_types_all', static function (bool|array $allowed, WP_Block_Editor_Context $context): bool|array {
    if ($context->name !== 'core/edit-post' || $allowed === false) {
        return $allowed;
    }

    if ($allowed === true) {
        $allowed = array_keys(WP_Block_Type_Registry::get_instance()->get_all_registered());
    }

    return array_values(array_diff($allowed, CPP_SITE_ONLY_BLOCKS));
}, 10, 2);
