<?php

function mnm_configure_feed_settings()
{
    $feature_settings = get_mnm_feature_setting('rss_feed_turn_off');
    if (empty($feature_settings['settings']) || !is_array($feature_settings['settings'])) {
        return;
    }

    $settings = $feature_settings['settings'];
    $disable_message = !empty($settings['disable_message'])
        ? $settings['disable_message']
        : __('Feed not available. Please visit the homepage.', 'mnm-wp-essentials-suite');

    $feeds = [
        'do_feed',
        'do_feed_rdf',
        'do_feed_rss',
        'do_feed_rss2',
        'do_feed_atom',
        'do_feed_rss2_comments',
        'do_feed_atom_comments',
    ];

    foreach ($feeds as $feed) {
        if (!empty($settings[$feed])) {
            add_action($feed, function () use ($disable_message) {
                wp_die($disable_message);
            }, 1);
        }
    }
}

add_action('init', 'mnm_configure_feed_settings', 20);
