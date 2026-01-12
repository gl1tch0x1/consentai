<div class="consentai-wrap">
    <div class="consentai-header">
        <h1 class="consentai-title">
            <span class="dashicons dashicons-search"></span>
            <?php _e('Scanner Results', 'consentai'); ?>
        </h1>

        <form method="post">
            <?php wp_nonce_field('consentai_scan_now'); ?>
            <button type="submit" name="consentai_scan_now" class="consentai-btn">
                <span class="dashicons dashicons-update" style="margin-right: 5px; color: #fff;"></span>
                <?php _e('Run Scan Now', 'consentai'); ?>
            </button>
        </form>
    </div>

    <div class="consentai-card">
        <?php
        $scanned = get_option('consentai_scanned_scripts', []);
        if (empty($scanned)) {
            echo '<div class="status-indicator"><span class="dashicons dashicons-info"></span> <span class="status-text">' . __('No scripts detected yet. Click "Run Scan Now" to categorize your site scripts.', 'consentai') . '</span></div>';
        } else {
            echo '<table class="wp-list-table widefat fixed striped table-view-list">';
            echo '<thead><tr>';
            echo '<th class="manage-column column-primary">' . __('Handle', 'consentai') . '</th>';
            echo '<th class="manage-column">' . __('Source', 'consentai') . '</th>';
            echo '<th class="manage-column">' . __('Category', 'consentai') . '</th>';
            echo '<th class="manage-column">' . __('Type', 'consentai') . '</th>';
            echo '</tr></thead>';
            echo '<tbody>';
            foreach ($scanned as $script) {
                $category_class = 'status-indicator'; // simplify for color later
                echo '<tr>';
                echo '<td class="column-primary" data-colname="Handle"><strong>' . esc_html($script['handle']) . '</strong><button type="button" class="toggle-row"><span class="screen-reader-text">Show more details</span></button></td>';
                echo '<td data-colname="Source" style="word-break: break-all;"><small>' . esc_html($script['src']) . '</small></td>';
                echo '<td data-colname="Category"><span class="consentai-badge ' . esc_attr($script['category']) . '">' . esc_html(ucfirst($script['category'])) . '</span></td>';
                echo '<td data-colname="Type">' . esc_html($script['type']) . '</td>';
                echo '</tr>';
            }
            echo '</tbody></table>';
            echo '<p class="description" style="margin-top: 10px;">' . __('Note: This list is generated from registered scripts. Inline scripts are detected dynamically on the frontend.', 'consentai') . '</p>';
        }
        ?>
    </div>
</div>