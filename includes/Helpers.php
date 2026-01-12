<?php
namespace ConsentAI;

if (!defined('ABSPATH')) {
    exit;
}

class Helpers
{

    /**
     * Anonymize IP address (Salted Hash)
     */
    public static function anonymize_ip($ip)
    {
        if (empty($ip)) {
            return '';
        }

        // Use a daily salt to prevent rainbow table attacks, or a static salt if we need to track sessions (user preference to be legal compliance)
        // For strict GDPR, we shouldn't be able to reverse it easily. 
        // Using WP_SALT is good practice.
        return hash_hmac('sha256', $ip, wp_salt('auth'));
    }

    /**
     * Set Default Options
     */
    public static function set_defaults()
    {
        if (false === get_option('consentai_settings')) {
            $defaults = [
                'enable_banner' => true,
                'geo_enabled' => true,
                'law_default' => 'gdpr', // or 'global'
                'block_mode' => 'automatic',
            ];
            add_option('consentai_settings', $defaults);
        }
    }

    /**
     * Get Client IP
     */
    public static function get_client_ip()
    {
        $ip = '';
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }

        // Validate IP
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }
}
