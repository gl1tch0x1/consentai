<?php
namespace ConsentAI;

if (!defined('ABSPATH')) {
    exit;
}

class Logger
{

    private $table_name;

    public function __construct()
    {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'consentai_logs';
    }

    /**
     * Create the logs table
     */
    public static function create_table()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'consentai_logs';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			user_hash varchar(64) NOT NULL,
			consent_json text NOT NULL,
			region varchar(10) NOT NULL,
			law varchar(10) NOT NULL,
			created_at datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
			PRIMARY KEY  (id),
			KEY user_hash (user_hash),
			KEY created_at (created_at)
		) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    /**
     * Log consent action
     */
    public function log($consent_data, $region, $law)
    {
        global $wpdb;

        $ip = Helpers::get_client_ip();
        $hash = Helpers::anonymize_ip($ip); // Anonymize immediately

        $wpdb->insert(
            $this->table_name,
            [
                'user_hash' => $hash,
                'consent_json' => \json_encode($consent_data), // sanitize? usually strict JSON
                'region' => \sanitize_text_field($region),
                'law' => \sanitize_text_field($law),
                'created_at' => \current_time('mysql'),
            ],
            ['%s', '%s', '%s', '%s', '%s']
        );
    }

    /**
     * Get recent logs for Admin
     */
    public function get_logs($limit = 50, $offset = 0)
    {
        global $wpdb;
        return $wpdb->get_results(
            $wpdb->prepare("SELECT * FROM {$this->table_name} ORDER BY created_at DESC LIMIT %d OFFSET %d", $limit, $offset)
        );
    }
}
