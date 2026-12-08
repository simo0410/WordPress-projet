<?php
/**
 * Plugin Name: Artist Manager
 * Description: Extension de gestion des artistes dans le back-office WordPress.
 * Version: 1.0.0
 * Author: Artist Manager
 * Text Domain: artist-manager
 */

if (!defined('ABSPATH')) {
    exit;
}

// Constantes du plugin
define('AM_VERSION', '1.0.0');
define('AM_PATH', plugin_dir_path(__FILE__));
define('AM_URL', plugin_dir_url(__FILE__));

// Chargement des classes
require_once AM_PATH . 'includes/class-am-artists.php';
require_once AM_PATH . 'includes/class-am-dashboard.php';

// Initialisation
function am_init_plugin() {
    new AM_Artists();
    new AM_Dashboard();
}

add_action('plugins_loaded', 'am_init_plugin');