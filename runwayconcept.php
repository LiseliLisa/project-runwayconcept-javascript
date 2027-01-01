<?php
/*
Plugin Name: IVAO Switzerland Runway Concept
Description: Runway concept tool for IVAO Switzerland.
Author: Lisa Fiechter
Version: 1.0.1
*/

if (!defined('ABSPATH')) {
    exit;
}

define('IVAO_RC_PATH', plugin_dir_path(__FILE__));
define('IVAO_RC_URL', plugin_dir_url(__FILE__));
define('IVAO_RC_VERSION', '1.0.1');

require_once IVAO_RC_PATH . 'Includes/rest-api.php';
require_once IVAO_RC_PATH . 'Includes/shortcodes_lszh.php';
require_once IVAO_RC_PATH . 'Includes/shortcodes_lsgg.php';
