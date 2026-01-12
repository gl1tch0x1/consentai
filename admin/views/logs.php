<div class="consentai-wrap">
    <div class="consentai-header">
        <h1 class="consentai-title">
            <span class="dashicons dashicons-list-view"></span>
            <?php _e('Consent Logs', 'consentai'); ?>
        </h1>
        <button class="consentai-btn secondary" disabled><?php _e('Export to CSV', 'consentai'); ?></button>
    </div>

    <div class="consentai-card">
        <?php
        $core = \ConsentAI_Core::get_instance();
        $logs = $core->logger->get_logs(50);
        ?>

        <?php if (empty($logs)): ?>
            <div class="status-indicator">
                <span class="dashicons dashicons-info"></span>
                <span class="status-text"><?php _e('No consent logs found yet.', 'consentai'); ?></span>
            </div>
        <?php else: ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th><?php _e('User Hash', 'consentai'); ?></th>
                        <th width="100"><?php _e('Region', 'consentai'); ?></th>
                        <th width="100"><?php _e('Law', 'consentai'); ?></th>
                        <th><?php _e('Consent Data', 'consentai'); ?></th>
                        <th width="160"><?php _e('Timestamp', 'consentai'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?php echo intval($log->id); ?></td>
                            <td><code><?php echo esc_html(substr($log->user_hash, 0, 16)); ?>...</code></td>
                            <td><?php echo esc_html($log->region); ?></td>
                            <td><span
                                    style="text-transform: uppercase; font-weight: bold; font-size: 11px; background: #eee; padding: 2px 6px; border-radius: 4px;"><?php echo esc_html($log->law); ?></span>
                            </td>
                            <td>
                                <?php
                                $json = json_decode($log->consent_json, true);
                                if (is_array($json)) {
                                    foreach ($json as $k => $v) {
                                        $color = $v ? '#46b450' : '#d63638';
                                        echo "<span style='color:$color; margin-right: 8px;'>$k: " . ($v ? 'YES' : 'NO') . "</span>";
                                    }
                                } else {
                                    echo esc_html($log->consent_json);
                                }
                                ?>
                            </td>
                            <td><?php echo esc_html($log->created_at); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="tablenav bottom">
                <div class="alignleft actions bulkactions">
                    <p class="description"><?php _e('Showing last 50 entries.', 'consentai'); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>