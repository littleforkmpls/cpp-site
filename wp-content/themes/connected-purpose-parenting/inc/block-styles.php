<?php

/**
 * Block style variations. Their CSS lives in style.css unless noted.
 *
 * @package WordPress
 * @since Connected Purpose Parenting 1.0
 */

defined('ABSPATH') || exit;

if (!function_exists('connected_purpose_parenting_block_styles')) :
    /**
     * Registers custom block styles.
     *
     * @since Connected Purpose Parenting 1.0
     *
     * @return void
     */
    function connected_purpose_parenting_block_styles()
    {
        register_block_style(
            'core/list',
            array(
                'name'         => 'checkmark-list',
                'label'        => __('Checkmark', 'connected-purpose-parenting'),
                'inline_style' => '
                ul.is-style-checkmark-list {
                    list-style-type: "\2713";
                }

                ul.is-style-checkmark-list li {
                    padding-inline-start: 1ch;
                }',
            )
        );

        register_block_style(
            array('core/paragraph', 'core/heading'),
            array(
                'name'  => 'eyebrow',
                'label' => __('Eyebrow', 'connected-purpose-parenting'),
            )
        );
    }
endif;
add_action('init', 'connected_purpose_parenting_block_styles');
