<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete Options
delete_option('consentai_settings');
delete_option('consentai_version');

// Delete Custom Table
global $wpdb;
$table_name = $wpdb->prefix . 'consentai_logs';
$wpdb->query("DROP TABLE IF EXISTS $table_name");
