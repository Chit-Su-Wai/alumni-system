<?php
require_once "../config/db.php";

$currentYear = date("Y");

$recentPosts = $conn->query("
    SELECT
        p.id,
        p.content,
        p.image,
        p.created_at,
        u.name,
        u.profile_image
    FROM posts p
    INNER JOIN users u ON p.user_id = u.id
    WHERE u.role = 'user'
    ORDER BY p.created_at DESC
    LIMIT 3
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Network</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen text-slate-800 bg-gradient-to-br from-white via-cyan-50 to-teal-50">

<!-- NAVBAR -->
<header class="sticky top-0 z-50 px-4 py-4">
    <nav class="mx-auto flex max-w-6xl items-center justify-between rounded-full px-5 py-3 shadow-lg backdrop-blur-xl bg-gradient-to-r from-cyan-50 via-cyan-100 to-teal-100 border bg-cyan-100">
        <a href="homepage.php" class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-teal-500 text-white font-black">
                AN
            </div>
            <span class="font-bold text-teal-700" data-t="alumni_network">Alumni Network</span>
        </a>

       

        <div class="hidden items-center gap-2 md:flex">
            <div class="relative" id="langSwitcher">
                <button onclick="document.getElementById('langDropdown').classList.toggle('hidden')"
                    class="flex items-center gap-1 rounded-full border border-cyan-100 px-3 py-2 text-sm font-bold text-teal-700 hover:bg-cyan-50 transition">
                    <i class="fa-solid fa-globe text-xs"></i>
                    <span id="currentLangLabel">EN</span>
                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                </button>
                <div id="langDropdown"
                    class="hidden absolute right-0 mt-2 w-36 rounded-2xl border border-cyan-100 bg-white py-2 shadow-xl z-50">
                    <button onclick="switchLang('en')"
                        class="lang-option block w-full text-left px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-cyan-50 transition" data-lang="en">
                        &#127468;&#127463; EN
                    </button>
                    <button onclick="switchLang('my')"
                        class="lang-option block w-full text-left px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-cyan-50 transition" data-lang="my">
                        &#127478;&#127482; MM
                    </button>
                </div>
            </div>
            <a href="register.php" class="rounded-full bg-gradient-to-r from-cyan-400 to-teal-500 px-4 py-2 text-sm font-bold text-white shadow-md" data-t="register">Register</a>
            <a href="login.php" class="rounded-full bg-gradient-to-r from-cyan-400 to-teal-500 px-4 py-2 text-sm font-bold text-white shadow-md" data-t="login">Login</a>
        </div>

        <button id="menuBtn" class="md:hidden rounded-full bg-cyan-50 px-3 py-2 text-teal-700 font-bold">☰</button>
    </nav>

    <div id="mobileMenu" class="mx-auto mt-3 hidden max-w-6xl rounded-3xl border border-cyan-100 bg-white/95 p-4 shadow-lg md:hidden">
        <div class="grid gap-3 text-sm font-semibold">
            <div class="flex gap-2">
                <button onclick="switchLang('en')" class="flex-1 rounded-xl bg-white border px-3 py-2 text-teal-700 text-sm font-semibold" data-lang="en">&#127468;&#127463; EN</button>
                <button onclick="switchLang('my')" class="flex-1 rounded-xl bg-white border px-3 py-2 text-teal-700 text-sm font-semibold" data-lang="my">&#127478;&#127482; MM</button>
            </div>
            <a href="register.php" class="rounded-xl bg-cyan-50 px-4 py-2 text-teal-700" data-t="register">Register</a>
            <a href="login.php" class="rounded-xl bg-teal-500 px-4 py-2 text-white" data-t="login">Login</a>
        </div>
    </div>
</header>

<main>


<!-- HERO -->
<!-- HERO SMALL HEADER SIZE -->
<section class="mx-auto max-w-6xl px-4">
    <div class="relative h-[280px] overflow-hidden rounded-[2rem] shadow-xl sm:h-[320px]">

        <img
            src="../images/home.jpg"
            alt="Alumni Network"
            class="h-full w-full object-cover object-top"
        >

        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>

        <div class="absolute inset-0 flex items-center px-6 sm:px-10">
            <div class="max-w-xl">

                <span class="rounded-full bg-cyan-500/20 px-3 py-1.5 text-xs font-bold text-cyan-100 backdrop-blur" data-t="verified_alumni_community">
                    Verified Alumni Community
                </span>

                <h1 class="mt-4 text-3xl font-black leading-tight text-white sm:text-5xl" data-t="alumni_network_system">
                    Alumni Network System
                </h1>

                <p class="mt-3 text-sm font-semibold text-cyan-100 sm:text-base" data-t="connecting_alumni">
                    Connecting Alumni, Sharing Knowledge, Building Careers
                </p>

                <p class="mt-3 max-w-lg text-xs leading-6 text-slate-200 sm:text-sm" data-t="hero_desc">
                    A secure platform where verified alumni can connect, share experiences,
                    build professional networks, and communicate with fellow graduates.
                </p>

                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="register.php"
                       class="rounded-full bg-gradient-to-r from-cyan-400 to-teal-500 px-5 py-2 text-sm font-bold text-white shadow-md" data-t="get_started">
                        Get Started
                    </a>

                    <a href="directory.php"
                       class="rounded-full border border-white/40 bg-white/10 px-5 py-2 text-sm font-bold text-white backdrop-blur" data-t="view_directory">
                        View Directory
                    </a>
                </div>

            </div>
        </div>

    </div>
</section>
<!-- TRUST BADGES -->
<section class="mx-auto -mt-8 max-w-5xl px-4 relative z-10">
    <div class="grid gap-4 rounded-3xl border border-cyan-100 bg-white p-5 shadow-xl sm:grid-cols-3">
        <div class="text-center">
            <p class="font-black text-teal-700" data-t="verified_alumni_only">✓ Verified Alumni Only</p>
            <p class="text-xs text-slate-500" data-t="verified_alumni_desc">Approved users can register</p>
        </div>
        <div class="text-center">
            <p class="font-black text-teal-700" data-t="approved_registration">✓ Approved Registration</p>
            <p class="text-xs text-slate-500" data-t="approved_registration_desc">Checked with Approved ID</p>
        </div>
        <div class="text-center">
            <p class="font-black text-teal-700" data-t="secure_community">✓ Secure Community</p>
            <p class="text-xs text-slate-500" data-t="secure_community_desc">Safe alumni networking</p>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="mx-auto max-w-6xl px-4 py-16 bg-gradient-to-r from-cyan-50 via-cyan-100 to-teal-100">
    <div class="text-center">
        <h2 class="text-3xl font-black text-teal-800" data-t="platform_key_features">Platform Key Features</h2>
        <p class="mt-2 text-sm text-slate-500" data-t="features_desc">Main modules included in the Alumni Network System.</p>
    </div>

    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <?php
        $features = [
            ["🔒", "Secure Registration", "Only approved alumni can create accounts using Approved ID."],
            ["👤", "Alumni Profiles", "Create and manage professional alumni profiles."],
            ["📝", "Community Posts", "Share updates, memories, discussions, and alumni activities."],
            ["❤️", "Like and Comment", "Interact with alumni posts through likes and comments."],
            ["💼", "Experience Directory", "Search alumni by company, position, and professional experience."],
            ["💬", "Private Messaging", "Communicate directly with other alumni members."],
        ];

        $featureKeys = [
            ["secure_registration", "secure_registration_desc"],
            ["alumni_profiles", "alumni_profiles_desc"],
            ["community_posts", "community_posts_desc"],
            ["like_and_comment", "like_and_comment_desc"],
            ["experience_directory", "experience_directory_desc"],
            ["private_messaging", "private_messaging_desc"],
        ];

        foreach ($features as $i => $feature):
        ?>
            <div class="rounded-3xl border border-cyan-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-50 text-2xl">
<?= $feature[0] ?>
                </div>
                <h3 class="text-lg font-black text-teal-800" data-t="<?= $featureKeys[$i][0] ?>"><?= $feature[1] ?></h3>
                <p class="mt-2 text-sm leading-6 text-slate-500" data-t="<?= $featureKeys[$i][1] ?>"><?= $feature[2] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- RECENT POSTS -->
<section class="mx-auto max-w-6xl px-4 py-16 bg-gradient-to-r from-cyan-50 via-cyan-100 to-teal-100">
    <div class="mx-auto max-w-6xl px-4">
        <div class="mb-8 flex items-end justify-between">
            <div>
                <h2 class="text-3xl font-black text-teal-800" data-t="recent_alumni_posts">Recent Alumni Posts</h2>
                <p class="mt-2 text-sm text-slate-500" data-t="posts_desc">Latest updates from the alumni community.</p>
            </div>
            <a href="login.php" class="hidden text-sm font-bold text-teal-600 sm:block" data-t="view_all">View All &rarr;</a>
        </div>

        <?php if ($recentPosts && $recentPosts->num_rows > 0): ?>
            <div class="grid gap-6 md:grid-cols-3">
                <?php while ($post = $recentPosts->fetch_assoc()): ?>
                    <article class="overflow-hidden rounded-3xl border border-cyan-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">

                        <?php if (!empty($post['image'])): ?>
                            <img src="<?= htmlspecialchars($post['image']) ?>" alt="Post image" class="h-44 w-full object-cover">
                        <?php else: ?>
                            <div class="h-44 w-full bg-gradient-to-r from-cyan-400 to-teal-500 flex items-center justify-center">
                                <i class="fa-regular fa-newspaper text-4xl text-white/60"></i>
                            </div>
                        <?php endif; ?>

                        <div class="p-5">
                            <div class="mb-3 flex items-center gap-3">
                                <img src="<?= !empty($post['profile_image']) ? htmlspecialchars($post['profile_image']) : '../images/default-avatar.svg' ?>"
                                    class="h-10 w-10 rounded-full object-cover border-2 border-cyan-100">
                                <div>
                                    <h3 class="font-bold text-sm text-slate-800"><?= htmlspecialchars($post['name']) ?></h3>
                                    <p class="text-xs text-slate-400"><?= date("M d, Y", strtotime($post['created_at'])) ?></p>
                                </div>
                            </div>
                            <p class="text-sm leading-6 text-slate-600 line-clamp-3">
                                <?= htmlspecialchars(substr($post['content'], 0, 120)) ?><?= strlen($post['content']) > 120 ? '...' : '' ?>
                            </p>
                            <div class="mt-4">
                                <a href="login.php" class="text-xs font-bold text-teal-600 hover:underline" data-t="read_more">Read More &rarr;</a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-10 bg-white rounded-3xl border border-cyan-100">
                <i class="fa-regular fa-newspaper text-4xl text-slate-300"></i>
                <p class="mt-3 text-slate-400 text-sm" data-t="no_posts_yet">No posts yet. Be the first to share!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="mx-auto max-w-6xl px-4 py-16 bg-gradient-to-r from-cyan-50 via-cyan-100 to-teal-100">
    <div class="text-center">
        <h2 class="text-3xl font-black text-teal-800" data-t="how_it_works">How It Works</h2>
        <p class="mt-2 text-sm text-slate-500" data-t="how_it_works_desc">Simple approved registration and alumni connection flow.</p>
    </div>

    <div class="mt-10 grid gap-4 md:grid-cols-6">
        <?php
        $steps = ["admin_adds", "register", "verify", "profile", "posts", "messages"];
        foreach ($steps as $index => $step):
        ?>
            <div class="rounded-3xl border border-cyan-100 bg-white p-5 text-center shadow-sm">
                <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-teal-500 font-black text-white">
                    <?= $index + 1 ?>
                </div>
                <h3 class="font-black text-teal-800" data-t="<?= $step ?>"><?= ucfirst(str_replace('_', ' ', $step)) ?></h3>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- WHY JOIN -->
<!-- <section class="py-16 text-white">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 md:grid-cols-2 md:items-center">
        <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/10 p-3">
            <img
                src="https://images.unsplash.com/photo-1543269865-cbf427effbad?q=80&w=1200&auto=format&fit=crop"
                alt="Alumni meeting"
                class="h-80 rounded-2xl object-cover"
            >
        </div>

        <div>
            <h2 class="text-3xl font-black">Why Join Our Alumni Network?</h2>
            <div class="mt-6 space-y-5">
                <div>
                    <h3 class="font-black text-cyan-300">Build Professional Connections</h3>
<p class="text-sm text-slate-300">Connect with alumni from different career paths.</p>
                </div>
                <div>
                    <h3 class="font-black text-cyan-300">Share Career Experiences</h3>
                    <p class="text-sm text-slate-300">Share your journey and learn from other graduates.</p>
                </div>
                <div>
                    <h3 class="font-black text-cyan-300">Stay Connected</h3>
                    <p class="text-sm text-slate-300">Keep in touch with university graduates and friends.</p>
                </div>
            </div>
        </div>
    </div>
</section> -->
<section class="mx-auto max-w-6xl px-4 py-8 bg-gradient-to-r from-cyan-50 via-cyan-100 to-teal-100">
    <div class="grid items-center gap-6 rounded-3xl
                bg-gradient-to-r from-cyan-50 via-cyan-100 to-teal-100
                p-5 md:grid-cols-2">

        <!-- Image -->
        <div>
            <img
                src="images/alumni.jpg"
                alt="Alumni"
                class="h-48 w-full rounded-2xl object-cover"
            >
        </div>

        <!-- Content -->
        <div class="bg-gradient-to-r from-cyan-50 via-cyan-100 to-teal-100">
            <h2 class="text-xl font-black text-teal-800" data-t="why_join">
                Why Join Our Alumni Network?
            </h2>

            <p class="mt-2 text-sm text-slate-600" data-t="why_join_desc">
                Connect with alumni, share experiences,
                and build professional relationships.
            </p>

            <div class="mt-4 grid gap-2 text-sm">
                <div data-t="professional_connections">✓ Professional Connections</div>
                <div data-t="share_experiences">✓ Share Experiences</div>
                <div data-t="alumni_community">✓ Alumni Community</div>
                <div data-t="career_growth">✓ Career Growth</div>
            </div>
        </div>

    </div>
</section>
<!-- CTA -->
<section class="mx-auto max-w-6xl px-4 py-16 bg-gradient-to-r from-cyan-50 via-cyan-100 to-teal-100">
    <div class="rounded-[2rem] bg-gradient-to-r from-cyan-400 to-teal-600 p-10 text-center text-white shadow-xl">
        <h2 class="text-3xl font-black" data-t="ready_to_join">Ready to Join the Alumni Community?</h2>
        <p class="mx-auto mt-3 max-w-2xl text-sm text-cyan-50" data-t="ready_desc">
            Connect with fellow graduates, share experiences, and grow your professional network.
        </p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="register.php" class="rounded-full bg-white px-6 py-3 font-bold text-teal-700" data-t="create_account">Create Account</a>
            <a href="login.php" class="rounded-full border border-white/50 px-6 py-3 font-bold text-white" data-t="login">Login</a>
        </div>
    </div>
</section>

</main>

<!-- FOOTER -->
 <footer class="mx-auto mt-10 mb-4 max-w-6xl px-4">
    <div
        class="rounded-2xl border border-cyan-100
               bg-gradient-to-r from-cyan-50 via-cyan-100 to-teal-100
               px-6 py-4 shadow-sm">

        <div class="flex flex-col items-center justify-between gap-3 text-center text-sm text-slate-700 md:flex-row">

            <div class="font-semibold">
                © 2026 Alumni Network
            </div>

            <div class="font-medium text-teal-700">
                Connecting Alumni • Sharing Knowledge • Inspiring Innovation
            </div>

            <div class="flex items-center gap-3">
                <a href="#" class="hover:text-teal-600">Facebook</a>
                <a href="#" class="hover:text-teal-600">Telegram</a>
                <a href="#" class="hover:text-teal-600">LinkedIn</a>
            </div>

        </div>
    </div>
</footer>

<script>
    const menuBtn = document.getElementById("menuBtn");
    const mobileMenu = document.getElementById("mobileMenu");

    menuBtn.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden");
    });

    var savedLang = localStorage.getItem('site_lang') || 'en';
    updateLangUI(savedLang);

    document.addEventListener('click', function(e) {
        var switcher = document.getElementById('langSwitcher');
        var dropdown = document.getElementById('langDropdown');
        if (switcher && dropdown && !switcher.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    function switchLang(lang) {
        localStorage.setItem('site_lang', lang);
        updateLangUI(lang);
        var dropdown = document.getElementById('langDropdown');
        if (dropdown) dropdown.classList.add('hidden');
        if (lang === 'my') {
            translateToMyanmar();
        } else {
            restoreEnglish();
        }
    }

    function updateLangUI(lang) {
        var label = document.getElementById('currentLangLabel');
        if (label) label.textContent = lang === 'my' ? 'MM' : 'EN';
        document.querySelectorAll('.lang-option').forEach(function(btn) {
            if (btn.getAttribute('data-lang') === lang) {
                btn.classList.add('bg-cyan-50', 'text-teal-700');
            } else {
                btn.classList.remove('bg-cyan-50', 'text-teal-700');
            }
        });
    }

    function translateToMyanmar() {
        var attempts = 0;
        function tryTranslate() {
            var combo = document.querySelector('.goog-te-combo');
            if (combo) { combo.value = 'my'; combo.dispatchEvent(new Event('change', {bubbles: true})); return; }
            attempts++;
            if (attempts < 60) setTimeout(tryTranslate, 200);
        }
        tryTranslate();
    }

    function restoreEnglish() {
        var combo = document.querySelector('.goog-te-combo');
        if (combo) { combo.value = 'en'; combo.dispatchEvent(new Event('change', {bubbles: true})); }
        document.body.style.top = '0px';
    }

    window.addEventListener('load', function() {
        var saved = localStorage.getItem('site_lang');
        if (saved === 'my') setTimeout(function() { translateToMyanmar(); }, 3000);
    });
</script>

<!-- Google Translate -->
<div id="google_translate_element" style="position:absolute;width:1px;height:1px;overflow:hidden;opacity:0;"></div>
<script>
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en', includedLanguages: 'en,my', autoDisplay: false
    }, 'google_translate_element');
}
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<style>
body { top: 0 !important; position: static !important; }
.goog-te-banner-frame, div.goog-te-banner-frame, .goog-te-spinner-pos,
.skiptranslate, .goog-te-gadget, .goog-logo-link,
.goog-te-gadget span, .goog-te-gadget-simple { display: none !important; height: 0 !important; overflow: hidden !important; }
#google_translate_element { position: absolute !important; width: 0 !important; height: 0 !important; overflow: hidden !important; opacity: 0 !important; pointer-events: none !important; }
</style>

<script src="../include/translations.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var lang = localStorage.getItem('site_lang') || 'en';
    if (typeof LANG !== 'undefined' && LANG[lang]) {
        var t = LANG[lang];
        document.querySelectorAll('[data-t]').forEach(function(el) {
            var key = el.getAttribute('data-t');
            if (t[key] !== undefined) {
                if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                    el.placeholder = t[key];
                } else {
                    el.textContent = t[key];
                }
            }
        });
    }
});
</script>

</body>
</html>