<?php
// File Path: wordpress\wp-content\plugins\wp-base-plugin\includes\scripts_and_styles\_config-frontend.php

// Frontend assets are opt-in. The suite does not ship global presentation or demo behavior.
mnm_define_dynamic_constant(
    $mnm_namespace_function . '_scripts_and_styles',
    array(
        'scripts' => array(),
        'styles'  => array(),
    )
);
