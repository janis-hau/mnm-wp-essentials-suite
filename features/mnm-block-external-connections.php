<?php
// FILE PATH: wp-content\plugins\mnm-wp-essentials-suite\features\mnm-block-external-connections.php

function mnm_pre_http_request_block($preempt, $parsed_args, $url)
{
    unset($parsed_args);

    if (is_admin()) {
        return $preempt;
    }

    $settings = get_mnm_feature_setting('block_external_connections');
    if (empty($settings['is_active'])) {
        return $preempt;
    }

    $whitelist_setting = $settings['settings']['whitelist'] ?? '';
    $whitelist = preg_split('/\R+/', trim((string) $whitelist_setting)) ?: [];
    $request_host = strtolower((string) wp_parse_url($url, PHP_URL_HOST));

    foreach ($whitelist as $whitelisted_domain) {
        $whitelisted_domain = trim($whitelisted_domain);
        if ($whitelisted_domain === '') {
            continue;
        }

        $candidate_url = strpos($whitelisted_domain, '://') === false
            ? 'https://' . $whitelisted_domain
            : $whitelisted_domain;
        $allowed_host = strtolower((string) wp_parse_url($candidate_url, PHP_URL_HOST));

        if (
            $allowed_host !== ''
            && ($request_host === $allowed_host || substr($request_host, -strlen('.' . $allowed_host)) === '.' . $allowed_host)
        ) {
            return $preempt;
        }
    }

    return new WP_Error('blocked', __('This request was blocked.', 'mnm-wp-essentials-suite'));
}

add_filter('pre_http_request', 'mnm_pre_http_request_block', 10, 3);
