<div id="consentai-banner" role="dialog" aria-modal="true" aria-label="Cookie Consent">
    <div class="consentai-content">
        <div class="consentai-text">
            <h3>
                <?php _e('We value your privacy', 'consentai'); ?>
            </h3>
            <p>
                <?php _e('We use cookies to enhance your browsing experience, serve personalized ads or content, and analyze our traffic. By clicking "Accept All", you consent to our use of cookies.', 'consentai'); ?>
            </p>
        </div>
        <div class="consentai-buttons">
            <button id="consentai-customize" class="consentai-btn">
                <?php _e('Customize', 'consentai'); ?>
            </button>
            <button id="consentai-reject" class="consentai-btn">
                <?php _e('Reject All', 'consentai'); ?>
            </button>
            <button id="consentai-accept" class="consentai-btn primary">
                <?php _e('Accept All', 'consentai'); ?>
            </button>
        </div>
    </div>
</div>

<div id="consentai-modal">
    <div class="consentai-modal-content">
        <h2>
            <?php _e('Cookie Preferences', 'consentai'); ?>
        </h2>
        <p>
            <?php _e('Manage your consent preferences below.', 'consentai'); ?>
        </p>

        <form id="consentai-preferences-form">
            <div class="consentai-category-row">
                <div class="info">
                    <strong>
                        <?php _e('Essential', 'consentai'); ?>
                    </strong>
                    <p>
                        <?php _e('Necessary for the website to function.', 'consentai'); ?>
                    </p>
                </div>
                <div class="consentai-switch">
                    <input type="checkbox" checked disabled class="consentai-toggle">
                </div>
            </div>

            <div class="consentai-category-row">
                <div class="info">
                    <strong>
                        <?php _e('Analytics', 'consentai'); ?>
                    </strong>
                    <p>
                        <?php _e('Help us understand how you use the site.', 'consentai'); ?>
                    </p>
                </div>
                <div class="consentai-switch">
                    <input type="checkbox" name="analytics" id="cat-analytics" class="consentai-toggle">
                </div>
            </div>

            <div class="consentai-category-row">
                <div class="info">
                    <strong>
                        <?php _e('Marketing', 'consentai'); ?>
                    </strong>
                    <p>
                        <?php _e('Used to deliver relevant ads.', 'consentai'); ?>
                    </p>
                </div>
                <div class="consentai-switch">
                    <input type="checkbox" name="marketing" id="cat-marketing" class="consentai-toggle">
                </div>
            </div>

            <div class="consentai-actions">
                <button type="button" id="consentai-save" class="consentai-btn primary">
                    <?php _e('Save Preferences', 'consentai'); ?>
                </button>
                <button type="button" id="consentai-close-modal" class="consentai-btn">
                    <?php _e('Close', 'consentai'); ?>
                </button>
            </div>
        </form>
    </div>
</div>