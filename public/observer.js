(function () {
    // We need to run ASAP.
    // Config must be present in window.consentaiPatterns

    if (!window.consentaiPatterns) return;

    const patterns = window.consentaiPatterns;

    // Helper to check URL against patterns
    function classifyUrl(url) {
        for (const [category, regexes] of Object.entries(patterns)) {
            // regexes is object or array? php output array of strings probably
            // In Scanner, we defined regex strings.
            // We should pass them as strings and new RegExp() here.
            for (const regexStr of regexes) {
                // Remove slashes if PHP json_encode kept them, or adjust regex format
                // PHP regex sent as string: "/(google...)/i"
                // JS needs new RegExp("(google...)", "i")

                // Simplified parser for common JS implementation of PHP regex
                const match = regexStr.match(new RegExp('^/(.*?)/([gimy]*)$'));
                if (match) {
                    const regex = new RegExp(match[1], match[2]);
                    if (regex.test(url)) return category;
                } else {
                    // Fallback for simple string match
                    if (url.includes(regexStr)) return category;
                }
            }
        }
        return null;
    }

    function checkConsent(category) {
        // Read cookie directly as consent state might update
        const cookieName = 'consentai_privacy';
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${cookieName}=`);
        if (parts.length === 2) {
            try {
                const state = JSON.parse(parts.pop().split(';').shift());
                return !!state[category];
            } catch (e) { }
        }
        // If no cookie, strict? Or use window.consentaiConfig.requiresOptIn
        if (window.consentaiConfig && window.consentaiConfig.requiresOptIn) {
            return false;
        }
        return false; // Default safe
    }

    // Monkey Patch createElement
    // const originalCreateElement = document.createElement;
    // document.createElement = function(tagName) {
    //    const el = originalCreateElement.call(document, tagName);
    //    if (tagName.toLowerCase() === 'script') {
    //        // Observe src changes?
    //        // ...
    //    }
    //    return el;
    // };

    // Better: Monkey patch appendChild / insertBefore on Element.prototype
    // This catches when the script is added to DOM.

    const originalAppendChild = Element.prototype.appendChild;
    Element.prototype.appendChild = function (child) {
        if (child.tagName === 'SCRIPT') {
            const src = child.src;
            if (src) {
                const category = classifyUrl(src);
                if (category && !checkConsent(category)) {
                    console.log('ConsentAI blocked dynamic script:', src);
                    child.type = 'text/plain'; // Disable
                    child.setAttribute('data-consent', category);
                    child.setAttribute('data-src', src);
                    child.src = '';
                    // We might not trigger execution if we change type here.
                    // But if it was created with src, browser might have started fetch.
                    // Setting src='' might abort.
                }
            }
        }
        return originalAppendChild.call(this, child);
    };

    const originalInsertBefore = Element.prototype.insertBefore;
    Element.prototype.insertBefore = function (newNode, referenceNode) {
        if (newNode.tagName === 'SCRIPT') {
            const src = newNode.src;
            if (src) {
                const category = classifyUrl(src);
                if (category && !checkConsent(category)) {
                    console.log('ConsentAI blocked dynamic script (insertBefore):', src);
                    newNode.type = 'text/plain';
                    newNode.setAttribute('data-consent', category);
                    newNode.setAttribute('data-src', src);
                    newNode.src = '';
                }
            }
        }
        return originalInsertBefore.call(this, newNode, referenceNode);
    };

})();
