<?php defined( 'ABSPATH' ) || exit; ?>
<div class="consentai-wrap">
    <div class="consentai-header">
        <h1 class="consentai-title">
            <span class="dashicons dashicons-shield"></span>
            <?php \_e('ConsentAI Dashboard', 'consentai'); ?>
        </h1>
        <a href="https://wordpress.org/plugins/consentai/documentation" target="_blank" class="consentai-btn secondary">
            <?php \_e('Documentation', 'consentai'); ?>
        </a>
    </div>

    <div class="consentai-grid">
        <!-- Status Card -->
        <div class="consentai-card">
            <h2><?php \_e('System Status', 'consentai'); ?></h2>
            <div class="status-indicator active">
                <span class="dashicons dashicons-yes-alt"></span>
                <div>
                    <div class="status-text"><?php \_e('System Active', 'consentai'); ?></div>
                    <small><?php \_e('ConsentAI is protecting your site.', 'consentai'); ?></small>
                </div>
            </div>
            
            <ul class="consentai-stats">
                <li>
                    <span><?php \_e('Detected Scripts', 'consentai'); ?></span>
                    <span class="stat-value"><?php echo \esc_html($data['detected_count']); ?></span>
                </li>
                 <li>
                    <span><?php \_e('Your Region', 'consentai'); ?></span>
                    <span class="stat-value"><?php echo \esc_html($data['region']); ?></span>
                </li>
                <li>
                    <span><?php \_e('Current Law', 'consentai'); ?></span>
                    <span class="stat-value" style="text-transform: uppercase;"><?php echo \esc_html($data['law']); ?></span>
                </li>
            </ul>
        </div>

        <!-- Analytics Card -->
        <div class="consentai-card">
            <h2><?php \_e('Consent Analytics', 'consentai'); ?></h2>
            <div style="text-align: center; padding: 20px;">
                <div style="font-size: 48px; font-weight: 700; color: var(--cai-primary); line-height: 1;">
                    <?php echo \esc_html($data['logs_count']); ?>
                </div>
                <p style="margin-top: 10px; color: var(--cai-text-muted);"><?php \_e('Total Consents Logged', 'consentai'); ?></p>
            </div>
            <div style="margin-top: 10px; text-align: center;">
                 <a href="<?php echo \admin_url('admin.php?page=consentai-logs'); ?>" class="consentai-btn secondary"><?php \_e('View Logs', 'consentai'); ?></a>
            </div>
        </div>

        <!-- Cloud Card -->
        <div class="consentai-card">
            <h2><?php \_e('ConsentAI Cloud', 'consentai'); ?></h2>
            <p><?php \_e('Unlock advanced features with our Cloud plan.', 'consentai'); ?></p>
            <ul class="consentai-stats">
                <li><?php \_e('Real-time Geo-IP Database', 'consentai'); ?> <span class="dashicons dashicons-yes" style="color:var(--cai-success)"></span></li>
                <li><?php \_e('Cross-domain Consent', 'consentai'); ?> <span class="dashicons dashicons-yes" style="color:var(--cai-success)"></span></li>
                <li><?php \_e('Legal Warranty', 'consentai'); ?> <span class="dashicons dashicons-yes" style="color:var(--cai-success)"></span></li>
            </ul>
            <div style="margin-top: 20px;">
                <button class="consentai-btn" disabled><?php \_e('Connect (Coming Soon)', 'consentai'); ?></button>
            </div>
        </div>
    </div>
</div>