
<?php
/**
 * Plugin Name: Planet Academe Bulk Course Importer
 * Description: Import LearnPress courses, lessons, notes and quizzes in bulk.
 * Version: 1.0.0
 * Author: Planet Academe
 * Text Domain: planet-academe-importer
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PA_IMPORTER_VERSION', '1.0.0');
define('PA_IMPORTER_PATH', plugin_dir_path(__FILE__));
define('PA_IMPORTER_URL', plugin_dir_url(__FILE__));

// Load plugin classes.
require_once PA_IMPORTER_PATH . 'includes/class-admin.php';

// Initialize the plugin.
function pa_importer_init() {
    PA_Importer_Admin::init();
}

add_action('plugins_loaded', 'pa_importer_init');
