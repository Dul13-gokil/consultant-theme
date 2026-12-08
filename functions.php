<?php

if (!defined('ABSPATH')) {
    exit;
}

define('FC_THEME_VERSION', '1.0.0');
define('FC_THEME_DIR', get_template_directory());
define('FC_THEME_URI', get_template_directory_uri());

$fc_inc_files = [
    'inc/security.php',
    'inc/theme-setup.php',
    'inc/enqueue.php',
    'inc/post-types.php',
    'inc/meta-boxes.php',
    'inc/database.php',
    'inc/ajax-handlers.php',
    'inc/seeder.php',
];

foreach ($fc_inc_files as $fc_inc_file) {
    $fc_file_path = FC_THEME_DIR . '/' . $fc_inc_file;
    if (file_exists($fc_file_path)) {
        require_once $fc_file_path;
    }
}
