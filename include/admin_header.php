<!-- Sidebar -->
<aside class="w-64 bg-gradient-to-b from-cyan-50 via-cyan-100 to-teal-100 border-r border-cyan-200 text-slate-800">
    <div class="p-6 border-b border-cyan-200">
        <a href="dashboard.php" class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-teal-500 font-black text-white">
                AN
            </div>
            <div>
                <h2 class="text-lg font-bold text-teal-700" data-t="admin_panel">Admin Panel</h2>
                <p class="text-xs text-slate-500" data-t="alumni_network">Alumni Network</p>
            </div>
        </a>
    </div>
    <nav class="p-4 space-y-1">
        <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-slate-700 hover:bg-white/70 hover:text-teal-700 transition">
            <i class="fa-solid fa-gauge-high w-5 text-center text-teal-600"></i>
            <span data-t="dashboard">Dashboard</span>
        </a>
        <a href="users.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-slate-700 hover:bg-white/70 hover:text-teal-700 transition">
            <i class="fa-solid fa-users w-5 text-center text-teal-600"></i>
            <span data-t="alumni">Alumni</span>
        </a>
        <a href="posts.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-slate-700 hover:bg-white/70 hover:text-teal-700 transition">
            <i class="fa-regular fa-newspaper w-5 text-center text-teal-600"></i>
            <span data-t="posts">Posts</span>
        </a>
        <a href="jobs.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-slate-700 hover:bg-white/70 hover:text-teal-700 transition">
            <i class="fa-solid fa-briefcase w-5 text-center text-teal-600"></i>
            <span data-t="jobs">Jobs</span>
        </a>
        <a href="contacts.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-slate-700 hover:bg-white/70 hover:text-teal-700 transition">
            <i class="fa-regular fa-envelope w-5 text-center text-teal-600"></i>
            <span data-t="contacts">Contacts</span>
        </a>
        <a href="approved_ids.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-slate-700 hover:bg-white/70 hover:text-teal-700 transition">
            <i class="fa-solid fa-id-card w-5 text-center text-teal-600"></i>
            <span data-t="approved_ids">Approved IDs</span>
        </a>
        <a href="report.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-slate-700 hover:bg-white/70 hover:text-teal-700 transition">
            <i class="fa-solid fa-chart-bar w-5 text-center text-teal-600"></i>
            <span data-t="reports">Reports</span>
        </a>

        <div class="pt-4 mt-4 border-t border-cyan-200">
            <!-- <a href="../alumni/profile.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-slate-700 hover:bg-white/70 hover:text-teal-700 transition">
                <i class="fa-regular fa-user w-5 text-center text-teal-600"></i>
                <span data-t="user_panel">User Panel</span>
            </a> -->
            <a href="logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-slate-700 hover:bg-white/70 hover:text-red-600 transition">
                <i class="fa-solid fa-right-from-bracket w-5 text-center text-red-500"></i>
                <span data-t="logout">Logout</span>
            </a>
        </div>
    </nav>
</aside>

<script src="../include/translations.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var lang = localStorage.getItem('site_lang') || 'en';
    if (typeof LANG !== 'undefined' && LANG[lang]) {
        var t = LANG[lang];
        document.querySelectorAll('[data-t]').forEach(function(el) {
            var key = el.getAttribute('data-t');
            if (t[key] !== undefined) {
                el.textContent = t[key];
            }
        });
    }
});
</script>
