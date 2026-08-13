<?php

/**
 * Return the localized admin-page configuration.
 *
 * The function is evaluated from admin_menu, after the translation domain has
 * been registered on init.
 *
 * @return array<int, array<string, string>>
 */
function mnmwpes_get_pages_config()
{
    return [
        [
            'title' => __('MNM WP Essentials Suite', 'mnm-wp-essentials-suite'),
            'menu_title' => __('MNM WP Essentials Suite', 'mnm-wp-essentials-suite'),
            'capability' => 'manage_options',
            'slug' => 'settings',
            'function' => 'mnm_page_settings',
        ],
    ];
}
