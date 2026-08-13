<?php

/**
 * Return the localized custom-template configuration.
 *
 * @return array<string, array<string, string>>
 */
function mnmwpes_get_template_config()
{
    return [
        'template-berater.php' => [
            'path' => MNMWPES_PATH . 'templates/template-example.php',
            'name' => __('MNM Example Template', 'mnm-wp-essentials-suite'),
        ],
    ];
}
