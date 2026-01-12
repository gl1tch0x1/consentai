<?php
namespace ConsentAI;

if (!defined('ABSPATH')) {
    exit;
}

class Blocker
{

    private $scanner;
    private $consent;

    public function __construct()
    {
        // Initialize dependencies
        // Access Core instance if needed, but depend on classes being loaded
        \add_action('template_redirect', [$this, 'start_buffering'], 1);
    }

    public function start_buffering()
    {
        // Don't block in Admin, XML-RPC, CLI, etc.
        if (\is_admin() || \defined('XMLRPC_REQUEST') || \defined('WP_CLI')) {
            return;
        }

        // Don't block if user is logged in? (Optional setting, maybe useful for debugging)
        // if ( is_user_logged_in() ) return; 

        \ob_start([$this, 'process_buffer']);
    }

    public function process_buffer($html)
    {
        if (empty($html))
            return $html;

        // Get instance of Scanner and Consent
        $core = \ConsentAI_Core::get_instance();
        $this->scanner = $core->scanner;
        $this->consent = $core->consent;

        // Process Scripts
        $html = $this->modify_scripts($html);

        // Process Iframes (Youtube, Maps)
        $html = $this->modify_iframes($html);

        return $html;
    }

    private function modify_scripts($html)
    {
        // Regex to match <script> tags. 
        // Handles attributes order, newlines, etc.
        // Captures: 1=Starting tag content, 2=Content inside script (if inline), 3=Closing tag
        $pattern = '/<script\s+([^>]*)>(.*?)<\/script>/is';

        return \preg_replace_callback($pattern, function ($matches) {
            $attrs_str = $matches[1];
            $content = $matches[2];
            $full_match = $matches[0];

            // 1. Check if already handled or specific type
            if (\stripos($attrs_str, 'data-consent') !== false || \stripos($attrs_str, 'type="text/plain"') !== false) {
                return $full_match;
            }

            if (\stripos($attrs_str, 'type="application/json"') !== false || \stripos($attrs_str, 'type="application/ld+json"') !== false) {
                return $full_match; // Skip JSON-LD
            }

            // 2. Parse attributes to find src
            $src = '';
            if (\preg_match('/src=["\']([^"\']+)["\']/i', $attrs_str, $src_match)) {
                $src = $src_match[1];
            }

            // 3. Classify
            $category = null;
            if ($src) {
                $category = $this->scanner->classify_url($src);
            } else {
                // Inline script logic
                // Scan content for patterns
                $category = $this->scanner->classify_url($content);
            }

            // 4. Default Unknown logic
            // If unknown, we might block or allow depending on strictness.
            // For requirements "Prevent leaks before consent", we should block unknown external scripts if strict.
            // But we must be careful not to break functional inline WP scripts.
            if (!$category) {
                // Heuristic: If it has src and is external, treat as potential tracker (Marketing/Analytics fallback)
                // If it is inline, it's risky to block (often core functionality).
                // Strategy: Only block matched patterns for now to avoid breaking site totally.
                // The requirements say "Identify known trackers". 
                // "Identify unknown scripts" -> "Categorize".
                // If we can't categorize, we default to 'essential' or 'unknown' (Allowed).
                // Blocking ALL unknown scripts is too aggressive for "Zero-config" without breakage.
                return $full_match;
            }

            // 5. Check Consent
            if ($this->consent->is_allowed($category)) {
                return $full_match;
            }

            // 6. BLOCK IT
            // Change type to text/plain
            // Add data-consent="category"
            // If src, move src to data-src

            $new_attrs = $attrs_str;

            // Replace type or add it
            if (\stripos($new_attrs, 'type=') !== false) {
                $new_attrs = \preg_replace('/type=["\'][^"\']*["\']/i', 'type="text/plain"', $new_attrs);
            } else {
                $new_attrs .= ' type="text/plain"';
            }

            // Move src to data-src
            if ($src) {
                $new_attrs = \preg_replace('/src=["\']([^"\']+)["\']/i', 'data-src="$1" src=""', $new_attrs);
            }

            // Add data-consent attribute
            $new_attrs .= ' data-consent="' . \esc_attr($category) . '"';

            // Reconstruct
            // Note: src="" ensures browser doesn't load it, but we keep the structure.
            // Some browsers/parsers might dislike empty src, removing it is better if data-src is there.
            // Let's just remove src attribute entirely and use data-src.
            if ($src) {
                $new_attrs = \preg_replace('/src=["\'][^"\']*["\']/i', '', $new_attrs); // remove src
                $new_attrs .= ' data-src="' . \esc_attr($src) . '"';
            }

            return "<script $new_attrs>$content</script>";

        }, $html);
    }

    private function modify_iframes($html)
    {
        // Similar logic for iframes (YouTube, Maps, Vimeo)
        $pattern = '/<iframe\s+([^>]*)>(.*?)<\/iframe>/is';

        return \preg_replace_callback($pattern, function ($matches) {
            $attrs_str = $matches[1];
            $content = $matches[2];
            $full_match = $matches[0];

            $src = '';
            if (\preg_match('/src=["\']([^"\']+)["\']/i', $attrs_str, $src_match)) {
                $src = $src_match[1];
            }

            if (!$src)
                return $full_match;

            $category = $this->scanner->classify_url($src);

            if (!$category)
                return $full_match;

            if ($this->consent->is_allowed($category))
                return $full_match;

            // Block Iframe
            // Replace src with data-src
            $new_attrs = \preg_replace('/src=["\'][^"\']*["\']/i', 'data-src="' . \esc_attr($src) . '" src="about:blank"', $attrs_str);
            $new_attrs .= ' data-consent="' . \esc_attr($category) . '"';

            // Add a placeholder div or style (optional, handled by CSS/JS usually)
            return "<iframe $new_attrs>$content</iframe>";

        }, $html);
    }
}
