<?php

class BodyBusterActivator
{
        public function wporg_options_page_html()
        {
                // check user capabilities
                if (! current_user_can('manage_options')) {
                        return;
                }
                require(__DIR__ . '/../view/admin-menu.php');
        }
        public   function activate()
        {
                /**
                 * 1. Register an admin page
                 * 2. Create a custom post for saving the slides, images, description, id , name of the event
                 */
                error_log("activating the body busters plugin");
                add_action('admin_post_nopriv_create_event_slider', array($this,  'handle_form_post'));
                add_action('admin_post_create_event_slider', array($this, 'handle_form_post'));
                do_action('wp_enqueue_styles', array($this, 'enqueue_styles'));
                add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
                add_action('admin_menu', array($this, 'wporg_options_page'));
                require_once(__DIR__ . '/../model/body-busters-events-tables.php');
                $tableCreator = new BodyBustersTableCreator();
                $tableCreator->create_events_tables();
        }

        public function handle_form_post()
        {

                require_once(__DIR__ . '/../view/admin-form-handler.php');
        }

        public   function wporg_options_page()
        {
                error_log("adding submenu");
                add_menu_page(
                        'WPOrg',
                        'WPOrg Options',
                        'manage_options',
                        'wporg',
                        array($this, 'wporg_options_page_html'),
                        '',
                        20
                );
        }

        public function enqueue_styles()
        {

                wp_register_style(
                        'body-busters-bootstrap-css', // Unique handle
                        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css', // Path to CSS file
                        array(), // Dependencies (e.g., 'wp-admin' if needed)
                        '1.0.0', // Version number
                        'all' // Media type
                );
                wp_enqueue_style('body-busters-bootstrap-css');
        }

        public function enqueue_scripts()
        {

                wp_register_script(
                        'myplugin-admin-script', // Unique handle
                        plugin_dir_url(__FILE__) . '../assets/js/admin-form.js', // Path to JS file
                        array('jquery'), // Dependencies
                        '1.0.0', // Version number
                        true // Load in footer
                );
                wp_enqueue_script('myplugin-admin-script');
                wp_register_script(
                        'body-busters-bootstrap-js', // Unique handle
                        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js ', // Path to JS file
                        array('jquery', 'wp-element'), // Dependencies
                        '1.0.0', // Version number
                        true // Load in footer
                );
                wp_enqueue_script('body-busters-bootstrap-js');
                /* wp_enqueue_script('body-buster-admin-scripts', plugin_dir_url(__FILE__) . '../assets/js/admin-form.js'); */
        }
}

// Hook into admin_enqueue_scripts

function myplugin_enqueue_admin_assets($hook)
{
        // Optional: Load assets only on your plugin's admin page
        // Example: Check if we're on your plugin's settings page (e.g., 'toplevel_page_myplugin-settings')
        if ('toplevel_page_myplugin-settings' !== $hook) {
                return; // Exit if not on your plugin's page
        }

        // Register and enqueue admin CSS

        // Register and enqueue admin JavaScript

        // Localize script to pass data to JavaScript (e.g., AJAX URL)
        wp_localize_script(
                'myplugin-admin-script',
                'mypluginAjax', // Object name in JS
                array(
                        'ajaxurl' => admin_url('admin-ajax.php'), // WordPress AJAX URL
                        'nonce'   => wp_create_nonce('myplugin-ajax-nonce'), // Security nonce
                )
        );
}
