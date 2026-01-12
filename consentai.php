<?php
/**
 * Plugin Name: ConsentAI – Universal Privacy & Consent Engine
 * Description: AI-powered, zero-config privacy and consent management for WordPress.
 * Version: 1.0.0
 * Author: ConsentAI Team
 * Text Domain: consentai
 * Requires at least: 6.0
 * Requires PHP: 8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define Constants
define( 'CONSENTAI_VERSION', '1.0.0' );
define( 'CONSENTAI_PATH', plugin_dir_path( __FILE__ ) );
define( 'CONSENTAI_URL', plugin_dir_url( __FILE__ ) );
define( 'CONSENTAI_BASENAME', plugin_basename( __FILE__ ) );

// Autoloader for Includes
spl_autoload_register( function ( $class ) {
	$prefix = 'ConsentAI\\';
	$base_dir = CONSENTAI_PATH . 'includes/';

	$len = strlen( $prefix );
	if ( strncmp( $prefix, $class, $len ) !== 0 ) {
		return;
	}

	$relative_class = substr( $class, $len );
	$file = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

	if ( file_exists( $file ) ) {
		require $file;
	}
});

// Admin Autoloader (simpler for now, or just require main admin class)
require_once CONSENTAI_PATH . 'admin/Admin.php';

use ConsentAI\Scanner;
use ConsentAI\Blocker;
use ConsentAI\Consent;
use ConsentAI\Geo;
use ConsentAI\Logger;
use ConsentAI\Helpers;
use ConsentAI\Admin\Admin;

/**
 * Main Plugin Class
 */
class ConsentAI_Core {

	private static $instance = null;

	public $scanner;
	public $blocker;
	public $consent;
	public $geo;
	public $logger;
	public $admin;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		// Initialize Utils first
		$this->logger = new Logger();

		// Hook into WordPress
		add_action( 'plugins_loaded', [ $this, 'init' ] );
		
		// Activation / Deactivation
		register_activation_hook( __FILE__, [ $this, 'activate' ] );
		register_deactivation_hook( __FILE__, [ $this, 'deactivate' ] );
	}

	public function init() {
		// Load Text Domain
		load_plugin_textdomain( 'consentai', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

		// Initialize Components
		$this->scanner = new Scanner(); // Scans scripts
		$this->blocker = new Blocker(); // Output buffering
		$this->consent = new Consent(); // Consent logic
		$this->geo     = new Geo();     // Geo detection
		
		if ( is_admin() ) {
			$this->admin = new Admin();
		}
	}

	public function activate() {
		// Create DB Tables
		Logger::create_table();
		
		// Set default options if needed
		Helpers::set_defaults();
		
		// Schedule events if needed
	}

	public function deactivate() {
		// Clear cron jobs
	}
}

// Start the engine
ConsentAI_Core::get_instance();
