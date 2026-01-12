(function() {
    'use strict';
    
    // Config from PHP
    const config = window.consentaiConfig || {};
    
    const Elements = {
        banner: document.getElementById('consentai-banner'),
        modal: document.getElementById('consentai-modal'),
        btnAccept: document.getElementById('consentai-accept'),
        btnReject: document.getElementById('consentai-reject'),
        btnCustomize: document.getElementById('consentai-customize'),
        btnSave: document.getElementById('consentai-save'),
        btnClose: document.getElementById('consentai-close-modal'),
        checkboxes: document.querySelectorAll('.consentai-toggle')
    };

    // State
    let consentState = {
        essential: true,
        analytics: false,
        marketing: false,
        functional: false
    };

    /**
     * Check Cookie
     */
    function getCookie() {
        const name = config.cookieName + "=";
        const decodedCookie = decodeURIComponent(document.cookie);
        const ca = decodedCookie.split(';');
        for(let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) == ' ') {
                c = c.substring(1);
            }
            if (c.indexOf(name) == 0) {
                return JSON.parse(c.substring(name.length, c.length));
            }
        }
        return null;
    }

    function setCookie(value) {
        const d = new Date();
        d.setTime(d.getTime() + (365*24*60*60*1000)); // 1 Year
        let expires = "expires="+ d.toUTCString();
        document.cookie = config.cookieName + "=" + JSON.stringify(value) + ";" + expires + ";path=/";
    }

    /**
     * UI Logic
     */
    function showBanner() {
        if (Elements.banner) Elements.banner.classList.add('visible');
    }

    function hideBanner() {
        if (Elements.banner) Elements.banner.classList.remove('visible');
    }

    function showModal() {
        if (Elements.modal) Elements.modal.classList.add('visible');
    }

    function hideModal() {
        if (Elements.modal) Elements.modal.classList.remove('visible');
    }

    /**
     * Actions
     */
    function acceptAll() {
        consentState = {
            essential: true,
            analytics: true,
            marketing: true,
            functional: true
        };
        saveConsent(consentState);
    }

    function rejectAll() {
        consentState = {
            essential: true,
            analytics: false,
            marketing: false,
            functional: false
        };
        saveConsent(consentState);
    }

    function savePreferences() {
        consentState.analytics = document.getElementById('cat-analytics')?.checked || false;
        consentState.marketing = document.getElementById('cat-marketing')?.checked || false;
        // functional ...
        saveConsent(consentState);
    }

    function saveConsent(state) {
        setCookie(state);
        hideBanner();
        hideModal();
        
        // Log to Backend (Beacon or Ajax)
        // navigator.sendBeacon(config.ajaxUrl + '?action=consentai_log', JSON.stringify(state)); 
        // Or simple fetch
        
        // Reload page to apply changes (simplest for avoiding race conditions with blocked scripts)
        // Or try to unblock dynamically.
        // For "Production stability", reloading is safer initially, but 'Unblocking' is better UX.
        // We will try unblocking.
        unblockScripts(state);
    }

    /**
     * Unblock Scripts Logic
     */
    function unblockScripts(state) {
        // Find all scripts with type="text/plain" and data-consent="..."
        const blockedScripts = document.querySelectorAll('script[type="text/plain"][data-consent]');
        
        blockedScripts.forEach(script => {
            const category = script.getAttribute('data-consent');
            if (state[category]) {
                activateScript(script);
            }
        });
        
        // Also handle data-src iframes
        const blockedIframes = document.querySelectorAll('iframe[data-consent]');
        blockedIframes.forEach(iframe => {
            const category = iframe.getAttribute('data-consent');
            if (state[category]) {
                const src = iframe.getAttribute('data-src');
                if (src) {
                    iframe.src = src;
                    iframe.removeAttribute('data-consent');
                    iframe.removeAttribute('data-src');
                }
            }
        });
    }

    function activateScript(originalScript) {
        const newScript = document.createElement('script');
        newScript.type = 'text/javascript';
        
        if (originalScript.src || originalScript.getAttribute('data-src')) {
            newScript.src = originalScript.src || originalScript.getAttribute('data-src');
            // Async/Defer handling
            newScript.async = originalScript.async;
            newScript.defer = originalScript.defer;
        } else {
            newScript.textContent = originalScript.textContent;
        }

        // Replace
        originalScript.parentNode.insertBefore(newScript, originalScript);
        originalScript.parentNode.removeChild(originalScript);
    }

    /**
     * Init
     */
    function init() {
        const existing = getCookie();
        
        if (!existing) {
            // Check Law
            if (config.requiresOptIn) {
               showBanner();
            } else {
               // CCPA / Opt-out
               // Show banner for informational purposes?
               // Usually YES, with "Do Not Sell" logic.
               showBanner();
            }
        } else {
            // Already consented, maybe run unblock check?
            unblockScripts(existing);
        }

        // Event Listeners
        if (Elements.btnAccept) Elements.btnAccept.addEventListener('click', acceptAll);
        if (Elements.btnReject) Elements.btnReject.addEventListener('click', rejectAll);
        if (Elements.btnCustomize) Elements.btnCustomize.addEventListener('click', () => {
            hideBanner(); // optional
            showModal();
        });
        if (Elements.btnSave) Elements.btnSave.addEventListener('click', savePreferences);
        if (Elements.btnClose) Elements.btnClose.addEventListener('click', () => {
             hideModal();
             if (!getCookie()) showBanner();
        });
    }

    // Run
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();