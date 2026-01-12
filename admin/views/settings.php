<div class="consentai-wrap">
    <div class="consentai-header">
        <h1 class="consentai-title">
            <span class="dashicons dashicons-admin-settings"></span>
            <?php _e('Settings', 'consentai'); ?>
        </h1>
    </div>

    <div class="consentai-grid">
        <div class="consentai-card" style="grid-column: span 2;">
            <?php settings_errors('consentai'); ?>

            <form method="post">
                <?php wp_nonce_field('consentai_save_settings'); ?>
                <?php $settings = get_option('consentai_settings', []); ?>

                <table class="form-table">
                    <!-- Banner Section -->
                    <tr>
                        <th scope="row">
                            <label for="enable_banner"><?php _e('Consent Banner', 'consentai'); ?></label>
                        </th>
                        <td>
                            <label class="consentai-switch">
                                <input type="checkbox" name="enable_banner" id="enable_banner" <?php checked(!empty($settings['enable_banner'])); ?>>
                                <span
                                    class="description"><?php _e('Enable the cookie consent banner on the frontend.', 'consentai'); ?></span>
                            </label>
                        </td>
                    </tr>

                    <!-- Geolocation Section -->
                    <tr>
                        <th scope="row">
                            <label for="geo_enabled"><?php _e('Geolocation', 'consentai'); ?></label>
                        </th>
                        <td>
                            <label>
                                <input type="checkbox" name="geo_enabled" id="geo_enabled" <?php checked(!empty($settings['geo_enabled'])); ?>>
                                <span
                                    class="description"><?php _e('Automatically detect visitor region to apply local laws (GDPR vs CCPA).', 'consentai'); ?></span>
                            </label>
                        </td>
                    </tr>

                    <!-- Law Default -->
                    <tr>
                        <th scope="row">
                            <label for="law_default"><?php _e('Default Law / Strictness', 'consentai'); ?></label>
                        </th>
                        <td>
                            <select name="law_default" id="law_default" class="regular-text">
                                <option value="gdpr" <?php selected(($settings['law_default'] ?? '') === 'gdpr'); ?>>GDPR
                                    (Strict - Opt-in)</option>
                                <option value="ccpa" <?php selected(($settings['law_default'] ?? '') === 'ccpa'); ?>>CCPA
                                    (California - Opt-out)</option>
                                <option value="global" <?php selected(($settings['law_default'] ?? '') === 'global'); ?>>
                                    Global (Informational Only)</option>
                            </select>
                            <p class="description">
                                <?php _e('Fallback law for visitors when geolocation fails or is disabled.', 'consentai'); ?>
                            </p>
                        </td>
                    </tr>

                    <!-- Blocking Mode -->
                    <tr>
                        <th scope="row">
                            <label for="block_mode"><?php _e('Script Blocking Mode', 'consentai'); ?></label>
                        </th>
                        <td>
                            <select name="block_mode" id="block_mode" class="regular-text">
                                <option value="automatic" <?php selected(($settings['block_mode'] ?? '') === 'automatic'); ?>>Automatic (Smart Regex & Observer)</option>
                                <option value="manual" <?php selected(($settings['block_mode'] ?? '') === 'manual'); ?>>
                                    Manual (Developer API Only)</option>
                            </select>
                            <p class="description">
                                <?php _e('Automatic mode intercepts scripts. Manual mode requires you to use helper functions in your theme.', 'consentai'); ?>
                            </p>
                        </td>
                    </tr>
                </table>

                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                    <?php submit_button('Save Changes', 'consentai-btn', 'consentai_save_settings', false); ?>
                </div>
            </form>
        </div>

        <div class="consentai-card">
            <h2><?php _e('Reset Data', 'consentai'); ?></h2>
            <p><?php _e('Need to clear all logs and settings?', 'consentai'); ?></p>
            <p style="color: var(--cai-error); font-size: 13px;">
                <?php _e('Warning: This cannot be undone.', 'consentai'); ?></p>
            <button class="button" style="color: #d63638; border-color: #d63638;"
                disabled><?php _e('Reset All Data', 'consentai'); ?></button>
        </div>
    </div>
</div>