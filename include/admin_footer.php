<!-- Google Translate Widget (hidden) -->
<div id="google_translate_element" style="position:absolute;width:1px;height:1px;overflow:hidden;opacity:0;"></div>

<script>
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'en,my',
        autoDisplay: false
    }, 'google_translate_element');
}

function translateToMyanmar() {
    var attempts = 0;
    function tryTranslate() {
        var combo = document.querySelector('.goog-te-combo');
        if (combo) {
            combo.value = 'my';
            combo.dispatchEvent(new Event('change', {bubbles: true}));
            return;
        }
        attempts++;
        if (attempts < 60) {
            setTimeout(tryTranslate, 200);
        }
    }
    tryTranslate();
}

function restoreEnglish() {
    var combo = document.querySelector('.goog-te-combo');
    if (combo) {
        combo.value = 'en';
        combo.dispatchEvent(new Event('change', {bubbles: true}));
    }
    document.body.style.top = '0px';
    document.body.style.position = '';
}

window.addEventListener('load', function() {
    var saved = localStorage.getItem('site_lang');
    if (saved === 'my') {
        setTimeout(function() { translateToMyanmar(); }, 3000);
    }
});
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<style>
body { top: 0 !important; position: static !important; }
.goog-te-banner-frame,
div.goog-te-banner-frame,
.goog-te-spinner-pos,
.skiptranslate,
.goog-te-gadget,
.goog-te-gadget .goog-te-gadget-simple,
.goog-logo-link,
.goog-te-gadget span { display: none !important; height: 0 !important; overflow: hidden !important; }
.goog-te-banner-frame + body { position: static !important; }
#google_translate_element { position: absolute !important; width: 0 !important; height: 0 !important; overflow: hidden !important; opacity: 0 !important; pointer-events: none !important; }
</style>
