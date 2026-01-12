<?php
namespace ConsentAI;

if (!defined('ABSPATH')) {
    exit;
}

class Rules
{

    const LAW_GDPR = 'gdpr';
    const LAW_CCPA = 'ccpa';
    const LAW_LGPD = 'lgpd';
    const LAW_GLOBAL = 'global';

    // EU + UK + EEA
    public static $gdpr_countries = [
        'AT',
        'BE',
        'BG',
        'HR',
        'CY',
        'CZ',
        'DK',
        'EE',
        'FI',
        'FR',
        'DE',
        'GR',
        'HU',
        'IE',
        'IT',
        'LV',
        'LT',
        'LU',
        'MT',
        'NL',
        'PL',
        'PT',
        'RO',
        'SK',
        'SI',
        'ES',
        'SE',
        'GB',
        'IS',
        'LI',
        'NO',
        'CH'
    ];

    // USA
    public static $ccpa_countries = [
        'US'
    ];

    // Brazil
    public static $lgpd_countries = [
        'BR'
    ];

    /**
     * Get Law for Country Code
     */
    public static function get_law_for_country($country_code)
    {
        $country_code = strtoupper($country_code);

        if (in_array($country_code, self::$gdpr_countries)) {
            return self::LAW_GDPR;
        }

        if (in_array($country_code, self::$ccpa_countries)) {
            return self::LAW_CCPA;
        }

        if (in_array($country_code, self::$lgpd_countries)) {
            return self::LAW_LGPD; // Treated similarly to GDPR often, or slightly different UI
        }

        return self::LAW_GLOBAL;
    }

    /**
     * Get Default Consent State for Law
     * Returns true if Opt-in is required (Block by default), false if Opt-out (Allow by default)
     */
    public static function requires_opt_in($law)
    {
        switch ($law) {
            case self::LAW_GDPR:
            case self::LAW_LGPD:
                return true; // Strict: Block until consent
            case self::LAW_CCPA:
            case self::LAW_GLOBAL:
                return false; // Opt-out: Allowed until rejected
            default:
                return true; // Safety fallback
        }
    }
}
