<?php
function mnm_get_features_settings_structure()
{
    return [
        'block_external_connections' => [
            'label' => __('Block External Connections', 'mnm-wp-essentials-suite'),
            'type'  => 'checkbox',
            'description' => __('Enable to block external connections.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'is_active' => [
                    'label' => __('Enable', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
                'whitelist' => [
                    'label' => __('Whitelist (one host per line)', 'mnm-wp-essentials-suite'),
                    'type'  => 'textarea',
                    'description' => __('Hosts that should not be blocked.', 'mnm-wp-essentials-suite'),
                ],
            ],
        ],
        'xml_rpc_deactivate' => [
            'label' => __('Block XML-RPC', 'mnm-wp-essentials-suite'),
            'type'  => 'checkbox',
            'description' => __('Disables the XML-RPC interface.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'is_active' => [
                    'label' => __('Enable', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
            ],
            'additional_html' => '<p>' . esc_html__('Add the following code to .htaccess to block direct XML-RPC access:', 'mnm-wp-essentials-suite') . '</p><code>&lt;Files xmlrpc.php&gt;<br>Order Deny,Allow<br>Deny from all<br>&lt;/Files&gt;</code>'
        ],
        'restrict_rest_api_users' => [
            'label' => __('Restrict REST API Users', 'mnm-wp-essentials-suite'),
            'type'  => 'checkbox',
            'description' => __('Hides WordPress REST user endpoints from unauthenticated visitors to reduce user enumeration.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'is_active' => [
                    'label' => __('Enable', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Return the default REST no-route response for /wp/v2/users requests unless the visitor is logged in.', 'mnm-wp-essentials-suite'),
                ],
            ],
        ],
        'block_wp_embed' => [
            'label' => __('Disable WP Embed Scripts', 'mnm-wp-essentials-suite'),
            'type'  => 'checkbox',
            'description' => __('Disables WP Embed Scripts to improve performance and security.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'is_active' => [
                    'label' => __('Enable', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
            ],
        ],
        'html_compression' => [
            'label' => __('HTML Compression', 'mnm-wp-essentials-suite'),
            'type'  => 'checkbox',
            'description' => __('Enables HTML compression.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'is_active' => [
                    'label' => __('Enable', 'mnm-wp-essentials-suite'),
                    'type' => 'checkbox',
                    'description' => __('Enables compression of the HTML output.', 'mnm-wp-essentials-suite')
                ],
                'keep_whitespaces_between_tags' => [
                    'label' => __('Keep whitespace between tags', 'mnm-wp-essentials-suite'),
                    'type' => 'checkbox',
                    'description' => __('Keeps whitespace between HTML tags.', 'mnm-wp-essentials-suite')
                ],
                'remove_comments' => [
                    'label' => __('Remove comments', 'mnm-wp-essentials-suite'),
                    'type' => 'checkbox',
                    'description' => __('Removes HTML comments.', 'mnm-wp-essentials-suite')
                ],
                'info_comment' => [
                    'label' => __('Add info comment', 'mnm-wp-essentials-suite'),
                    'type' => 'checkbox',
                    'description' => __('Adds compression information at the end of the HTML output.', 'mnm-wp-essentials-suite')
                ]
            ],
        ],
        'remove_emoji' => [
            'label' => __('Remove Emoji Scripts', 'mnm-wp-essentials-suite'),
            'type'  => 'checkbox',
            'description' => __('Removes emoji scripts and styles from the frontend and admin area.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'is_active' => [
                    'label' => __('Enable', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
            ],
        ],
        'remove_inline_comment_style' => [
            'label' => __('Remove Inline Comment Styles', 'mnm-wp-essentials-suite'),
            'type'  => 'checkbox',
            'description' => __('Removes inline styles added by the recent comments widget.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'is_active' => [
                    'label' => __('Enable', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
            ],
        ],
        'remove_wp_responsive_images' => [
            'label' => __('Disable Responsive Images', 'mnm-wp-essentials-suite'),
            'type'  => 'checkbox',
            'description' => __('Disables automatic srcset and sizes attributes for content images.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'is_active' => [
                    'label' => __('Enable', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
            ],
        ],
        'rss_feed_turn_off' => [
            'label' => __('Disable RSS Feeds', 'mnm-wp-essentials-suite'),
            'description' => __('Control the availability of RSS feeds on your website.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'disable_message' => [
                    'label' => __('Disable Message', 'mnm-wp-essentials-suite'),
                    'type'  => 'text',
                    'description' => __('Custom message shown when a disabled feed is requested.', 'mnm-wp-essentials-suite'),
                    'default' => '',
                    'attributes' => [
                        'placeholder' => __('Feed not available. Please visit the homepage.', 'mnm-wp-essentials-suite'),
                    ],
                ],
                'do_feed' => [
                    'label' => __('Standard Feed', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
                'do_feed_rdf' => [
                    'label' => __('RDF Feed', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
                'do_feed_rss' => [
                    'label' => __('RSS Feed', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
                'do_feed_rss2' => [
                    'label' => __('RSS2 Feed', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
                'do_feed_atom' => [
                    'label' => __('Atom Feed', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
                'do_feed_rss2_comments' => [
                    'label' => __('RSS2 Comment Feed', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
                'do_feed_atom_comments' => [
                    'label' => __('Atom Comment Feed', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                ],
            ],
        ],
        'heartbeat_api' => [
            'label' => __('Configure Heartbeat API', 'mnm-wp-essentials-suite'),
            'description' => __('Adjust the settings of the Heartbeat API.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'heartbeat_frequency' => [
                    'label' => __('Heartbeat Frequency', 'mnm-wp-essentials-suite'),
                    'type'  => 'number',
                    'description' => __('Set the Heartbeat API interval in seconds.', 'mnm-wp-essentials-suite'),
                    'default' => 60,
                    'attributes' => ['min' => 0, 'max' => 300, 'step' => 1],
                ],
                'disable_on_pages' => [
                    'label' => __('Disable on specific pages', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Disable the Heartbeat API except while editing posts and pages.', 'mnm-wp-essentials-suite'),
                ],
            ],
        ],
        'tidy_up_wp_head' => [
            'label' => __('Tidy Up WordPress Head', 'mnm-wp-essentials-suite'),
            'description' => __('Select which elements should be removed from the WordPress head section.', 'mnm-wp-essentials-suite'),
            'fields' => [
                'remove_rsd_link' => [
                    'label' => __('Remove RSD Links', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Removes the Really Simple Discovery link.', 'mnm-wp-essentials-suite'),
                ],
                'remove_wp_generator' => [
                    'label' => __('Remove WordPress Version', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Removes the WordPress version meta tag.', 'mnm-wp-essentials-suite'),
                ],
                'remove_index_rel_link' => [
                    'label' => __('Remove Index Relationship Link', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Removes the index relationship link.', 'mnm-wp-essentials-suite'),
                ],
                'remove_wlwmanifest_link' => [
                    'label' => __('Remove WLW Manifest Link', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Removes the Windows Live Writer manifest link.', 'mnm-wp-essentials-suite'),
                ],
                'remove_feed_links' => [
                    'label' => __('Remove Feed Links', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Removes the general feed links.', 'mnm-wp-essentials-suite'),
                ],
                'remove_feed_links_extra' => [
                    'label' => __('Remove Extra Feed Links', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Removes extra feed links for categories, tags, and other archives.', 'mnm-wp-essentials-suite'),
                ],
                'remove_parent_post_rel_link' => [
                    'label' => __('Remove Parent Post Relationship Links', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Removes parent post relationship links.', 'mnm-wp-essentials-suite'),
                ],
                'remove_start_post_rel_link' => [
                    'label' => __('Remove Start Post Relationship Links', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Removes start post relationship links.', 'mnm-wp-essentials-suite'),
                ],
                'remove_adjacent_posts_rel_link_wp_head' => [
                    'label' => __('Remove Previous/Next Post Relationship Links', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Removes links to previous and next posts.', 'mnm-wp-essentials-suite'),
                ],
                'remove_wp_shortlink_wp_head' => [
                    'label' => __('Remove WordPress Shortlink', 'mnm-wp-essentials-suite'),
                    'type'  => 'checkbox',
                    'description' => __('Removes the WordPress shortlink from the head section.', 'mnm-wp-essentials-suite'),
                ],
            ],
        ],

    ];
}
