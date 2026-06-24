(function() {
    var lang = localStorage.getItem('site_lang') || 'en';
    if (!LANG || !LANG[lang]) return;

    var t = LANG[lang];

    document.querySelectorAll('[data-t]').forEach(function(el) {
        var key = el.getAttribute('data-t');
        if (t[key] !== undefined) {
            if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                if (el.hasAttribute('placeholder')) {
                    el.setAttribute('placeholder', t[key]);
                } else {
                    el.value = t[key];
                }
            } else {
                el.textContent = t[key];
            }
        }
    });

    document.querySelectorAll('[data-t-placeholder]').forEach(function(el) {
        var key = el.getAttribute('data-t-placeholder');
        if (t[key] !== undefined) {
            el.setAttribute('placeholder', t[key]);
        }
    });

    document.querySelectorAll('[data-t-html]').forEach(function(el) {
        var key = el.getAttribute('data-t-html');
        if (t[key] !== undefined) {
            el.innerHTML = t[key];
        }
    });
})();
