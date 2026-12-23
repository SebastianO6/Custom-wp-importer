
<?php
/**
 * Plugin Name: Planet Academe Bulk Course Importer
 * Description: Bulk import LearnPress courses, lessons, notes and quizzes.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Author: Planet Academe
 * Text Domain: planet-academe-importer
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PA_IMPORTER_VERSION', '1.0.0');
define('PA_IMPORTER_PATH', plugin_dir_path(__FILE__));
define('PA_IMPORTER_URL', plugin_dir_url(__FILE__));

// Create a dedicated permission for course importing.
register_activation_hook(__FILE__, 'pa_importer_activate');

function pa_importer_activate() {
    $roles = ['administrator', 'editor'];

    foreach ($roles as $role_name) {
        $role = get_role($role_name);

        if ($role) {
            $role->add_cap('pa_import_courses');
        }
    }
}

// Load plugin classes after WordPress loads.
add_action('plugins_loaded', 'pa_importer_init');

function pa_importer_init() {

    require_once PA_IMPORTER_PATH . 'includes/class-admin.php';

    PA_Importer_Admin::init();
}
