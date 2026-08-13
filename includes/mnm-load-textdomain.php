<?php
// File Path: wordpress/wp-content/plugins/mnm-wp-essentials-suite/includes/mnm-load-textdomain.php

/**
 * Load the plugin's textdomain for internationalization.
 *
 * This function is responsible for loading the textdomain that allows the plugin
 * to support localization and internationalization. It checks if 'mnm_load_textdomain'
 * is not already defined to avoid function redeclaration.
 */
if (!function_exists('mnmwpes_load_textdomain')) {
    function mnmwpes_load_textdomain()
    {
        load_plugin_textdomain(
            'mnm-wp-essentials-suite',
            false,
            dirname(plugin_basename(MNMWPES_PATH . 'mnm-wp-essentials-suite.php')) . '/languages'
        );
    }

    add_action('init', 'mnmwpes_load_textdomain');
}
