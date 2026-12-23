
<?php

if (!defined('ABSPATH')) {
    exit;
}

class PA_Importer_Admin {

    public static function init() {
        add_action('admin_menu', [__CLASS__, 'register_menu']);
    }

    public static function register_menu() {

        add_menu_page(
            'Planet Academe Importer',
            'Course Importer',
            'manage_options',
            'pa-course-importer',
            [__CLASS__, 'render_dashboard'],
            'dashicons-welcome-learn-more',
            25
        );
    }

    public static function render_dashboard() {

        if (!current_user_can('manage_options')) {
            wp_die('You do not have permission to access this page.');
        }

        ?>
        <div class="wrap">

            <h1>Planet Academe Bulk Course Importer</h1>

            <p>
                Welcome! Manage and import your LearnPress
                courses, lessons, notes and quizzes from one place.
            </p>

            <?php if (!class_exists('LearnPress')) : ?>

                <div class="notice notice-warning">
                    <p>
                        LearnPress may not be active.
                        Please check your installed plugins.
                    </p>
                </div>

            <?php else : ?>

                <div class="notice notice-success">
                    <p>LearnPress is active and ready for integration.</p>
                </div>

            <?php endif; ?>

            <div style="display:flex; gap:20px; margin-top:25px;">

                <div class="card" style="max-width:300px;">
                    <h2>Course Importer</h2>
                    <p>Import multiple courses using CSV files.</p>
                    <button class="button button-primary" disabled>
                        Coming soon
                    </button>
                </div>

                <div class="card" style="max-width:300px;">
                    <h2>Lesson Importer</h2>
                    <p>Add lessons and written notes to courses.</p>
                    <button class="button button-primary" disabled>
                        Coming soon
                    </button>
                </div>

                <div class="card" style="max-width:300px;">
                    <h2>Quiz Importer</h2>
                    <p>Import AI-generated quiz questions.</p>
                    <button class="button button-primary" disabled>
                        Coming soon
                    </button>
                </div>

            </div>

        </div>
        <?php
    }
}
