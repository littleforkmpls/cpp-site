<?php

/**
 * Block style variations.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

add_action('init', static function (): void {
    register_block_style('core/list', [
        'name'         => 'checkmark-list',
        'label'        => __('Checkmark', 'connected-purpose-parenting'),
        'inline_style' => '
            ul.is-style-checkmark-list {
                list-style-type: "\2713";
            }

            ul.is-style-checkmark-list li {
                padding-inline-start: 1ch;
            }',
    ]);
});
