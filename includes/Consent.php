<?php
namespace ConsentAI;

if (!defined('ABSPATH')) {
    exit;
}

class Consent
{

    const COOKIE_NAME = 'consentai_privacy';

    public function __construct()
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_footer', [$this, 'render_banner']);
        add_action('wp_head', [$this, 'print_head_scripts'], 0); // Priority 0 to run ASAP
    }

    public function print_head_scripts()
    {
        // Output Patterns and Config
        $core = \ConsentAI_Core::get_instance();
        $patterns = $core->scanner->get_patterns();
        $geo = $core->geo;
        $law = $geo->get_current_law();

        // Flatten patterns for JS
        // Scanner patterns are ['category' => ['service' => 'regex']]
        // We want ['category' => ['regex', 'regex']]
        $js_patterns = [];
        foreach ($patterns as $cat => $services) {
            $js_patterns[$cat] = array_values($services);
        }

        echo '<script>';
        echo 'window.consentaiPatterns = ' . json_encode($js_patterns) . ';';
        echo 'window.consentaiConfig = ' . json_encode([
            'requiresOptIn' => Rules::requires_opt_in($law),
            'cookieName' => self::COOKIE_NAME,
        ]) . ';';

        // Inline Observer
        echo file_get_contents(CONSENTAI_PATH . 'public/observer.js');
        echo '</script>';
    }

    public function enqueue_assets()
    {
        wp_enqueue_style('consentai-banner', CONSENTAI_URL . 'public/banner.css', [], CONSENTAI_VERSION);
        wp_enqueue_script('consentai-js', CONSENTAI_URL . 'public/consent.js', [], CONSENTAI_VERSION, true);

        // Localize Script
        $core = \ConsentAI_Core::get_instance();
        $geo = $core->geo;
        $law = $geo->get_current_law();

        wp_localize_script('consentai-js', 'consentaiConfig', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('consentai_action'),
            'law' => $law,
            'requiresOptIn' => Rules::requires_opt_in($law),
            'cookieName' => self::COOKIE_NAME,
            'region' => $geo->get_country_code(),
        ]);
    }

    public function render_banner()
    {
        // Only show if no cookie or user wants to re-open (handled by JS usually, but HTML must be present)
        // We always output HTML, JS handles visibility.
        include CONSENTAI_PATH . 'public/banner_template.php';
    }

    /**
     * Get current consent state from cookie
     * returns array ['analytics' => true/false, ...]
     */
    public function get_consent()
    {
        if (!isset($_COOKIE[self::COOKIE_NAME])) {
            return $this->get_defaults();
        }

        $json = stripslashes($_COOKIE[self::COOKIE_NAME]);
        $data = json_decode($json, true);

        if (!is_array($data)) { // Fixed Typo Is_array -> is_array
            return $this->get_defaults();
        }

        return $data;
    }

    /**
     * Check if a specific category is allowed
     */
    public function is_allowed($category)
    {
        // Essentials always allowed
        if ('essential' === $category || 'unknown' === $category) {
            // NOTE: 'unknown' behavior depends on settings. Safe Default = Block.
            // But for now, if it's strictly essential, allow.
            if ('essential' === $category)
                return true;
        }

        $consent = $this->get_consent();

        // If cookie is not set, checking default law behavior
        // But in SERVER side, we usually default to BLOCK if no consent cookie for strict regions.
        // However, we rely on the cookie presence. output blocking happens if NO cookie or explicitly rejected.

        if (!isset($_COOKIE[self::COOKIE_NAME])) {
            // No choice made yet.
            // If Region is GDPR -> Block.
            // If Region is CCPA -> Allow (Opt-out).
            // This creates a dependency on Geo.
            // For Phase 4, we will assume Strict Mode (Block unless consented) for safety or read option.
            $settings = get_option('consentai_settings');
            $default_mode = $settings['law_default'] ?? 'gdpr';

            if ('ccpa' === $default_mode) {
                return true; // Opt-out model allows by default
            }
            return false; // Opt-in model (GDPR) blocks by default
        }

        return !empty($consent[$category]);
    }

    private function get_defaults()
    {
        return [
            'essential' => true,
            'analytics' => false,
            'marketing' => false,
            'functional' => false,
        ];
    }
}
