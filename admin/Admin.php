<?php
namespace ConsentAI\Admin;

if (!defined('ABSPATH')) {
    exit;
}

class Admin
{

    public function __construct()
    {
        \add_action('admin_menu', [$this, 'register_menu']);
        \add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
        \add_action('admin_init', [$this, 'process_settings']);
    }

    public function register_menu()
    {
        \add_menu_page(
            \__('ConsentAI', 'consentai'),
            \__('ConsentAI', 'consentai'),
            'manage_options',
            'consentai',
            [$this, 'render_dashboard'],
            'dashicons-shield',
            25
        );

        \add_submenu_page(
            'consentai',
            \__('Dashboard', 'consentai'),
            \__('Dashboard', 'consentai'),
            'manage_options',
            'consentai',
            [$this, 'render_dashboard']
        );

        \add_submenu_page(
            'consentai',
            \__('Scanner', 'consentai'),
            \__('Scanner Results', 'consentai'),
            'manage_options',
            'consentai-scanner',
            [$this, 'render_scanner']
        );

        \add_submenu_page(
            'consentai',
            \__('Consent Logs', 'consentai'),
            \__('Logs', 'consentai'),
            'manage_options',
            'consentai-logs',
            [$this, 'render_logs']
        );

        \add_submenu_page(
            'consentai',
            \__('Settings', 'consentai'),
            \__('Settings', 'consentai'),
            'manage_options',
            'consentai-settings',
            [$this, 'render_settings']
        );
    }

    public function enqueue_assets($hook)
    {
        if (strpos($hook, 'consentai') === false) {
            return;
        }
        \wp_enqueue_style('consentai-admin', CONSENTAI_URL . 'admin/assets/admin.css', [], CONSENTAI_VERSION);
        \wp_enqueue_script('consentai-admin', CONSENTAI_URL . 'admin/assets/admin.js', ['jquery'], CONSENTAI_VERSION, true);
    }

    public function render_dashboard()
    {
        $core = \ConsentAI_Core::get_instance();
        global $wpdb;
        $table = $wpdb->prefix . 'consentai_logs';

        $logs_count = 0;
        // Check table exists safely
        if ($wpdb->get_var("SHOW TABLES LIKE '$table'")) {
            $logs_count = $wpdb->get_var("SELECT COUNT(*) FROM $table");
        }

        $data = [
            'status' => 'active',
            'logs_count' => \intval($logs_count),
            'detected_count' => \count(\get_option('consentai_scanned_scripts', [])),
            'region' => $core->geo->get_country_code(),
            'law' => $core->geo->get_current_law(),
        ];

        include CONSENTAI_PATH . 'admin/views/dashboard.php';
    }

    public function render_scanner()
    {
        $scanned = \get_option('consentai_scanned_scripts', []);
        include CONSENTAI_PATH . 'admin/views/scanner.php';
    }

    public function render_logs()
    {
        $core = \ConsentAI_Core::get_instance();
        $logs = $core->logger->get_logs(50);
        include CONSENTAI_PATH . 'admin/views/logs.php';
    }

    public function render_settings()
    {
        $settings = \get_option('consentai_settings', []);
        include CONSENTAI_PATH . 'admin/views/settings.php';
    }

    public function process_settings()
    {
        if (isset($_POST['consentai_save_settings']) && \check_admin_referer('consentai_save_settings')) {
            if (!\current_user_can('manage_options')) {
                return;
            }

            $settings = [
                'enable_banner' => isset($_POST['enable_banner']),
                'geo_enabled' => isset($_POST['geo_enabled']),
                'law_default' => \sanitize_text_field($_POST['law_default']),
                'block_mode' => \sanitize_text_field($_POST['block_mode']),
            ];

            \update_option('consentai_settings', $settings);
            \add_settings_error('consentai', 'settings_saved', \__('Settings saved.', 'consentai'), 'updated');
        }

        // Handle Scan Action
        if (isset($_POST['consentai_scan_now']) && \check_admin_referer('consentai_scan_now')) {
            $core = \ConsentAI_Core::get_instance();
            $core->scanner->scan_registered_scripts();
            \add_settings_error('consentai', 'scan_complete', \__('Scan completed.', 'consentai'), 'updated');
        }
    }
}
