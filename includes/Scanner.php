<?php
namespace ConsentAI;

if (!defined('ABSPATH')) {
    exit;
}

class Scanner
{

    private $patterns = [];

    public function __construct()
    {
        $this->init_patterns();
        // Run scan on admin init or scheduled event, for now we hook into a custom ajax or manual trigger
        // But to detect "enqueued" scripts we might need to listen to wp_print_scripts or similar in a simulation mode.
        // For the MVP, we provide a method `scan_now()` that can be called.
    }

    private function init_patterns()
    {
        $this->patterns = [
            'analytics' => [
                'google-analytics' => '/(google-analytics\.com|googletagmanager\.com\/gtag\/js)/i',
                'hotjar' => '/(static\.hotjar\.com)/i',
                'matomo' => '/(matomo\.js|piwik\.js)/i',
                'clarity' => '/(c\.bing\.com\/c\.js|clarity\.ms)/i',
            ],
            'marketing' => [
                'facebook' => '/(connect\.facebook\.net|facebook\.com\/tr)/i',
                'tiktok' => '/(analytics\.tiktok\.com)/i',
                'linkedin' => '/(snap\.licdn\.com)/i',
                'adsense' => '/(pagead2\.googlesyndication\.com)/i',
            ],
            'functional' => [
                'google-maps' => '/(maps\.googleapis\.com)/i',
                'youtube' => '/(youtube\.com\/iframe_api|youtube\.com\/embed)/i',
                'vimeo' => '/(player\.vimeo\.com)/i',
                'recaptcha' => '/(google\.com\/recaptcha)/i',
            ],
            // Essentials are usually determined by the user or hardcoded exceptions
        ];
    }

    /**
     * Run a scan of registered scripts
     * NOTE: This only finds scripts registered via wp_enqueue_script
     */
    public function scan_registered_scripts()
    {
        global $wp_scripts;

        if (!($wp_scripts instanceof \WP_Scripts)) {
            return;
        }

        $detected = [];

        foreach ($wp_scripts->registered as $handle => $script) {
            $src = $script->src;

            // If src is empty (inline script), we might skip or analyze 'extra' data
            if (empty($src)) {
                continue;
            }

            $category = $this->classify_url($src);

            if ($category) {
                $detected[$handle] = [
                    'handle' => $handle,
                    'src' => $src,
                    'category' => $category,
                    'type' => 'enqueued'
                ];
            } else {
                // Mark unknown for user review
                $detected[$handle] = [
                    'handle' => $handle,
                    'src' => $src,
                    'category' => 'unknown',
                    'type' => 'enqueued'
                ];
            }
        }

        // Merge with existing scan results
        $existing = \get_option('consentai_scanned_scripts', []);
        $merged = \array_merge($existing, $detected);

        \update_option('consentai_scanned_scripts', $merged);

        return $merged;
    }

    /**
     * Classify content based on src URL
     */
    public function classify_url($url)
    {
        foreach ($this->patterns as $category => $services) {
            foreach ($services as $service => $pattern) {
                if (preg_match($pattern, $url)) {
                    return $category;
                }
            }
        }
        return null; // Unknown
    }

    /**
     * Helper to get patterns for frontend JS or Blocker
     */
    public function get_patterns()
    {
        return $this->patterns;
    }
}
