<?php
// FILE PATH: wp-content\plugins\mnm-wp-essentials-suite\features\mnm-stop-heartbeat.php

// ********************************************************************************
// * #hearbeat api disable exclude articles
// */
function mnm_configure_heartbeat_api()
{
    $feature_settings = get_mnm_feature_setting('heartbeat_api');
    if (empty($feature_settings['settings']) || !is_array($feature_settings['settings'])) {
        return;
    }

    $settings = $feature_settings['settings'];

    // Direktes Anwenden der Einstellungen ohne "modify_heartbeat"
    if (!empty($settings['disable_on_pages'])) {
        add_action('init', 'mnm_disable_heartbeat_except_for_post_edit_pages');
    }
    $frequency = (int) ($settings['heartbeat_frequency'] ?? 60);
    if ($frequency > 0 && $frequency !== 60) {
        add_filter('heartbeat_settings', 'mnm_custom_heartbeat_frequency');
    }
    
}

function mnm_disable_heartbeat_except_for_post_edit_pages()
{
    global $pagenow;
    if ($pagenow != 'post.php' && $pagenow != 'post-new.php') {
        wp_deregister_script('heartbeat');
    }
}

function mnm_custom_heartbeat_frequency($settings)
{
    $feature_settings = get_mnm_feature_setting('heartbeat_api');
    $settings['interval'] = (int) ($feature_settings['settings']['heartbeat_frequency'] ?? 60);
    return $settings;
}

add_action('after_setup_theme', 'mnm_configure_heartbeat_api');
