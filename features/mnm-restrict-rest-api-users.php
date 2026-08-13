<?php
// FILE PATH: wp-content\plugins\mnm-wp-essentials-suite\features\mnm-restrict-rest-api-users.php

function mnm_restrict_rest_api_users_is_active(): bool
{
    $feature_settings = get_mnm_feature_setting('restrict_rest_api_users');

    return !empty($feature_settings['is_active']);
}

function mnm_restrict_rest_api_user_endpoints(array $endpoints): array
{
    if (is_user_logged_in() || !mnm_restrict_rest_api_users_is_active()) {
        return $endpoints;
    }

    foreach (array_keys($endpoints) as $route) {
        if (preg_match('#^/wp/v2/users(?:/|$)#', (string) $route) === 1) {
            unset($endpoints[$route]);
        }
    }

    return $endpoints;
}

add_filter('rest_endpoints', 'mnm_restrict_rest_api_user_endpoints', 100);
