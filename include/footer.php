<!-- Footer -->
<footer class="mt-10 mb-4 px-4">
    <div class="mx-auto max-w-7xl rounded-2xl border border-cyan-100 bg-gradient-to-r from-cyan-50 via-cyan-100 to-teal-100 px-6 py-4 shadow-sm">
        <div class="flex flex-col items-center justify-between gap-3 text-center text-sm text-slate-700 md:flex-row">
            <div class="font-semibold">
                &copy; <?= date('Y') ?> <span data-t="alumni_network">Alumni Network</span>
            </div>
            <div class="font-medium text-teal-700" data-t="footer_tagline">
                Connecting Alumni &bull; Sharing Knowledge &bull; Inspiring Innovation
            </div>
            <div class="flex items-center gap-3">
                <a href="#" class="hover:text-teal-600">Facebook</a>
                <a href="#" class="hover:text-teal-600">Telegram</a>
                <a href="#" class="hover:text-teal-600">LinkedIn</a>
            </div>
        </div>
    </div>
</footer>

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

<script src="../include/apply-lang.js"></script>
