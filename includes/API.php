<?php
namespace ConsentAI;

if (!defined('ABSPATH')) {
    exit;
}

class API
{

    public function __construct()
    {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    public function register_routes()
    {
        register_rest_route('consentai/v1', '/status', [
            'methods' => 'GET',
            'callback' => [$this, 'get_status'],
            'permission_callback' => [$this, 'check_permission'],
        ]);
    }

    public function check_permission()
    {
        return current_user_can('manage_options');
    }

    public function get_status()
    {
        $core = \ConsentAI_Core::get_instance();
        return rest_ensure_response([
            'status' => 'active',
            'version' => CONSENTAI_VERSION,
            'logs' => $core->logger->get_logs(5),
        ]);
    }
}
