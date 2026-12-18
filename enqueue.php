<?php
/**
 * Enqueue Theme Assets
 *
 * @package VeerPath_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function veerpath_enqueue_assets() {

    wp_enqueue_style(
        'veerpath-base',
        VEERPATH_URI . '/assets/css/base.css',
        array(),
        VEERPATH_VERSION
    );

    wp_enqueue_script(
        'veerpath-navigation',
        VEERPATH_URI . '/assets/js/navigation.js',
        array(),
        VEERPATH_VERSION,
        true
    );
}

add_action( 'wp_enqueue_scripts', 'veerpath_enqueue_assets' );
