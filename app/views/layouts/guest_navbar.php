<div 
    x-data="{ tab: localStorage.getItem('mobileTab') || 'home' }"
    x-init="$watch('tab', value => localStorage.setItem('mobileTab', value))"
    class="navbar-wrapper"
>
    <!-- Desktop Navbar -->
    <div class="navbar-desktop">
        <nav class="navbar-desktop-inner navbar-green">
            <!-- Logo + Title -->
            <div class="navbar-logo">
                <img src="<?= BASE_URL ?>/images/logo.png" alt="Logo">
                <span>UCC Alumni Portal</span>
            </div>

            <!-- Menu Links -->
            <ul class="navbar-links">
                <li><a href="<?= BASE_URL ?>/?url=guest/welcome">Home</a></li>
                <li><a href="<?= BASE_URL ?>/?url=guest/careers">Careers</a></li>

                <!-- About Dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" href="#">About</a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= BASE_URL ?>/?url=guest/about">History</a></li>
                        <li><a href="<?= BASE_URL ?>/?url=guest/aboutus_heads">Heads</a></li>
                        <li><a href="<?= BASE_URL ?>/?url=guest/contactus">Contact Us</a></li>
                    </ul>
                </li>

                                <!-- community Dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" href="#">Community</a>
                    <ul class="dropdown-menu">
                    <li><a href="<?= BASE_URL ?>/?url=guest/events">Events</a></li>
                    <li><a href="<?= BASE_URL ?>/?url=guest/announcements">Announcements</a></li>
                    </ul>
                </li>
                <li><a href="<?= BASE_URL ?>/?url=guest/login">Login</a></li>
            </ul>
        </nav>
    </div>

    <!-- Mobile View -->
    <div class="navbar-mobile">
        <nav class="navbar-mobile-top navbar-green">
            <!-- Home -->
            <template x-if="tab === 'home'">
                <ul class="mobile-links">
                    <li><a href="<?= BASE_URL ?>/?url=guest/welcome">Overview</a></li>
                    <li><a href="<?= BASE_URL ?>/?url=guest/news">News</a></li>
                    <li><a href="<?= BASE_URL ?>/?url=guest/events">Events</a></li>
                </ul>
            </template>

            <!-- Profile -->
            <template x-if="tab === 'profile'">
                <ul class="mobile-links">
                    <li><a href="<?= BASE_URL ?>/?url=guest/profile">My Info</a></li>
                    <li><a href="<?= BASE_URL ?>/?url=guest/friends">Connections</a></li>
                    <li><a href="<?= BASE_URL ?>/?url=guest/photos">Photos</a></li>
                </ul>
            </template>

            <!-- Settings -->
            <template x-if="tab === 'settings'">
                <ul class="mobile-links">
                    <li><a href="<?= BASE_URL ?>/?url=guest/settings">Preferences</a></li>
                    <li><a href="<?= BASE_URL ?>/?url=guest/security">Security</a></li>
                    <li><a href="<?= BASE_URL ?>/?url=guest/help">Help</a></li>
                </ul>
            </template>
        </nav>

        <!-- Bottom Tab Bar -->
        <nav class="navbar-mobile-bottom navbar-orange navbar-border">
            <ul class="bottom-tabs">
                <li>
                    <button type="button" @click="tab = 'home'" :class="tab === 'home' ? 'active' : ''">
                        <span>🏠</span>
                        <span>Home</span>
                    </button>
                </li>
                <li>
                    <button type="button" @click="tab = 'profile'" :class="tab === 'profile' ? 'active' : ''">
                        <span>👤</span>
                        <span>Profile</span>
                    </button>
                </li>
                <li>
                    <button type="button" @click="tab = 'settings'" :class="tab === 'settings' ? 'active' : ''">
                        <span>⚙️</span>
                        <span>Settings</span>
                    </button>
                </li>
            </ul>
        </nav>
    </div>
</div>
