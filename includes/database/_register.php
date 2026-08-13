<?php
// File path: wordpress\wp-content\plugins\wp-base-plugin\includes\database\create_update_tables.php

if (!function_exists('mnm_create_update_database_tables')) {
    function mnm_create_update_database_tables()
    {
        global $wpdb;

        if (!function_exists('dbDelta')) {
            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        }

        $table_name = $wpdb->prefix . 'mnmwpes_feature_settings';
        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE {$table_name} (
            id int(11) NOT NULL AUTO_INCREMENT,
            feature_name varchar(255) NOT NULL,
            is_active tinyint(1) NOT NULL DEFAULT 1,
            settings text NULL,
            PRIMARY KEY  (id)
        ) {$charset_collate};";

        dbDelta($sql);
    }
}
