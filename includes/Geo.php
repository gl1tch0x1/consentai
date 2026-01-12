<?php
namespace ConsentAI;

if (!defined('ABSPATH')) {
    exit;
}

require_once 'Rules.php';

class Geo
{

    private $detect_method = 'auto'; // auto, header, service
    private $cached_region = null;

    public function __construct()
    {
        // Init logic if needed
    }

    /**
     * Detect Visitor Country
     */
    public function get_country_code()
    {
        if ($this->cached_region) {
            return $this->cached_region;
        }

        // 1. Debug / Override
        if (isset($_GET['consentai_geo_debug']) && \current_user_can('manage_options')) {
            return \sanitize_text_field($_GET['consentai_geo_debug']);
        }

        // 2. Cloudflare
        if (!empty($_SERVER['HTTP_CF_IPCOUNTRY'])) {
            $this->cached_region = \strtoupper(\sanitize_text_field($_SERVER['HTTP_CF_IPCOUNTRY']));
            return $this->cached_region;
        }

        // 3. Mod_GeoIP / Standard Headers
        $headers = ['HTTP_X_COUNTRY_CODE', 'HTTP_X_GEOIP_COUNTRY', 'GEOIP_COUNTRY_CODE'];
        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $this->cached_region = \strtoupper(\sanitize_text_field($_SERVER[$header]));
                return $this->cached_region;
            }
        }

        // 4. Default Fallback
        // If we can't detect, we assume Global or Strict depending on admin preference.
        // For safety, we return 'UNKNOWN'.
        // The Rules engine will map UNKNOWN -> GLOBAL.
        return 'UNKNOWN';
    }

    /**
     * Get Law
     */
    public function get_current_law()
    {
        $country = $this->get_country_code();
        return Rules::get_law_for_country($country);
    }
}
