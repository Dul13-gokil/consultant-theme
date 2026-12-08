<?php

if (!defined('ABSPATH')) {
    exit;
}

function fc_send_security_headers(array $headers): array {
    $headers['X-Content-Type-Options'] = 'nosniff';
    $headers['X-Frame-Options']        = 'SAMEORIGIN';
    $headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
    $headers['Permissions-Policy']     = 'camera=(), microphone=(), geolocation=()';
    return $headers;
}
add_filter('wp_headers', 'fc_send_security_headers');

function fc_remove_wp_version_output(): string {
    return '';
}
add_filter('the_generator', 'fc_remove_wp_version_output');
remove_action('wp_head', 'wp_generator');

add_filter('xmlrpc_enabled', '__return_false');

function fc_restrict_rest_user_endpoints(array $endpoints): array {
    if (!is_user_logged_in()) {
        unset($endpoints['/wp/v2/users']);
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
}
add_filter('rest_endpoints', 'fc_restrict_rest_user_endpoints');

function fc_generic_login_error_message(): string {
    return __('Kombinasi username atau password tidak sesuai.', 'fresh-consultant');
}
add_filter('login_errors', 'fc_generic_login_error_message');

function fc_get_client_ip(): string {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) wp_unslash($_SERVER['REMOTE_ADDR']) : '0.0.0.0';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function fc_check_registration_rate_limit(int $max_attempts = 5, int $window_seconds = 600): bool {
    $key      = 'fc_reg_rl_' . md5(fc_get_client_ip());
    $attempts = (int) get_transient($key);

    if ($attempts >= $max_attempts) {
        return false;
    }

    set_transient($key, $attempts + 1, $window_seconds);
    return true;
}
