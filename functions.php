<?php
/**
 * VeerPath Master Theme Functions
 *
 * @package VeerPath_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'VEERPATH_VERSION', '1.0.0' );
define( 'VEERPATH_DIR', get_template_directory() );
define( 'VEERPATH_URI', get_template_directory_uri() );

require_once VEERPATH_DIR . '/inc/setup.php';
require_once VEERPATH_DIR . '/inc/enqueue.php';
