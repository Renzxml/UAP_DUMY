<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<style>
    /* Fixed Sidebar */
.fixed-sidebar {
  position: fixed;
  top: 0;
  left: 0;
  height: 100vh; /* Full height */
  width: 260px;  /* Match your sidebar width */
  overflow-y: auto; /* Allow scrolling inside sidebar if content overflows */
  background-color: var(--navbar-green); /* Keep your theme */
  z-index: 1000; /* Stay above other elements */
}

/* Main content adjustment */
main {
  margin-left: 250px; /* Equal to sidebar width */
  width: calc(100% - 250px);
}

</style>
<?php $active = $_GET['url'] ?? ''; ?>

<div class="flex flex-col h-screen w-64 bg-[var(--navbar-green)] text-white">

    <!-- ✅ Logo Section -->
    <div class="flex flex-col items-center py-6 border-b border-white/10">
        <img src="<?= BASE_URL ?>/images/logo.png" alt="UCC Logo" class="w-28 h-28 mb-2">
        <h2 class="text-lg font-bold text-center">UCC Alumni Portal</h2>
    </div>

    <!-- ✅ Navigation -->
    <nav class="flex flex-col flex-grow mt-6 space-y-1">
        <a href="<?= BASE_URL ?>/?url=admin/dashboard" 
           class="flex items-center gap-3 px-6 py-2 rounded-md transition 
                  hover:bg-[var(--navbar-orange)] <?= $active === 'admin/dashboard' ? 'bg-[var(--navbar-orange)] font-semibold' : '' ?>">
            <i class="fa-solid fa-gauge"></i>
            Dashboard
        </a>

        <!--<a href="<?= BASE_URL ?>/?url=admin/alumni" -->
        <!--   class="flex items-center gap-3 px-6 py-2 rounded-md transition -->
        <!--          hover:bg-[var(--navbar-orange)] <?= $active === 'admin/alumni' ? 'bg-[var(--navbar-orange)] font-semibold' : '' ?>">-->
        <!--    <i class="fa-solid fa-users"></i>-->
        <!--    Alumni Directory-->
        <!--</a>-->

        <a href="<?= BASE_URL ?>/?url=admin/id_request" 
           class="flex items-center gap-3 px-6 py-2 rounded-md transition 
                  hover:bg-[var(--navbar-orange)] <?= $active === 'admin/id_request' ? 'bg-[var(--navbar-orange)] font-semibold' : '' ?>">
            <i class="fa-solid fa-id-card"></i>
            ID Request
        </a>

        <a href="<?= BASE_URL ?>/?url=admin/community_management" 
           class="flex items-center gap-3 px-6 py-2 rounded-md transition 
                  hover:bg-[var(--navbar-orange)] <?= $active === 'admin/community_management' ? 'bg-[var(--navbar-orange)] font-semibold' : '' ?>">
            <i class="fa-solid fa-people-group"></i>
            Community
        </a>

        <a href="<?= BASE_URL ?>/?url=admin/analytics" 
           class="flex items-center gap-3 px-6 py-2 rounded-md transition 
                  hover:bg-[var(--navbar-orange)] <?= $active === 'admin/analytics' ? 'bg-[var(--navbar-orange)] font-semibold' : '' ?>">
            <i class="fa-solid fa-chart-line"></i>
            Analytics
        </a>

        <a href="<?= BASE_URL ?>/?url=admin/admin_management" 
           class="flex items-center gap-3 px-6 py-2 rounded-md transition 
                  hover:bg-[var(--navbar-orange)] <?= $active === 'admin/admin_management' ? 'bg-[var(--navbar-orange)] font-semibold' : '' ?>">
            <i class="fa-solid fa-user-shield"></i>
            Admin Management
        </a>
                <a href="<?= BASE_URL ?>/?url=admin/admin_about_management" 
           class="flex items-center gap-3 px-6 py-2 rounded-md transition 
                  hover:bg-[var(--navbar-orange)] <?= $active === 'admin/admin_about_management' ? 'bg-[var(--navbar-orange)] font-semibold' : '' ?>">
            <i class="fa-solid fa-user-shield"></i>
            About us Management
        </a>

        <a href="<?= BASE_URL ?>/?url=admin/support_request" 
           class="flex items-center gap-3 px-6 py-2 rounded-md transition 
                  hover:bg-[var(--navbar-orange)] <?= $active === 'admin/support_request' ? 'bg-[var(--navbar-orange)] font-semibold' : '' ?>">
            <i class="fa-solid fa-headset"></i>
            Support Request
        </a>
    </nav>

    <!-- ✅ Profile Dropdown -->
    <div class="mt-auto border-t border-white/10">
        <button id="profile-toggle" 
                class="w-full flex items-center justify-between px-6 py-2 hover:bg-[var(--navbar-orange)] transition">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-user-circle text-lg"></i>
                <span>Admin Profile</span>
            </div>
            <i class="fa-solid fa-caret-down text-sm"></i>
        </button>

        <div id="profile-dropdown" class="hidden flex-col items-center py-4 bg-[var(--navbar-green)] border-t border-white/10">
            <img src="<?= BASE_URL ?>/images/default_avatar.jpg" alt="Admin Profile" class="w-14 h-14 rounded-full mb-2">
            <p class="font-semibold text-sm">Admin Name</p>
            <a href="<?= BASE_URL ?>/?url=admin/logout" 
               class="mt-2 flex items-center gap-2 bg-[var(--navbar-orange)] px-4 py-1.5 rounded-md text-sm hover:bg-orange-600 transition">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </div>
</div>

<!-- ✅ JS Toggle -->
<script>
document.getElementById('profile-toggle').addEventListener('click', () => {
    document.getElementById('profile-dropdown').classList.toggle('hidden');
});
</script>
