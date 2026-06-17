<script setup lang="ts">
import { ref, computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

const page = usePage()
const auth = computed(() => page.props.auth as any)
const user = computed(() => auth.value?.user)
const unread = computed(() => (page.props.unreadNotifications as number) ?? 0)

const mobileOpen = ref(false)
const profileOpen = ref(false)

function logout() {
    router.post(route('logout'))
}
</script>

<template>
    <nav class="navbar">
        <div class="navbar-inner">
            <!-- Logo -->
            <Link :href="route('feed.index')" class="navbar-logo">
                <span class="logo-rust">RUST</span><span class="logo-street">STREET</span>
            </Link>

            <!-- Search bar -->
            <div class="navbar-search">
                <input
                    type="text"
                    placeholder="Search players or clans..."
                    class="search-input"
                    @keyup.enter="(e) => router.get(route('search'), { q: (e.target as HTMLInputElement).value })"
                />
                <span class="search-icon">⌕</span>
            </div>

            <!-- Right side -->
            <div class="navbar-right">
                <template v-if="user">
                    <!-- Notifications -->
                    <Link :href="route('notifications.index')" class="nav-icon-btn">
                        <span class="icon">🔔</span>
                        <span v-if="unread > 0" class="badge">{{ unread }}</span>
                    </Link>

                    <!-- Create Clan -->
                    <Link :href="route('clans.create')" class="nav-btn-outline">
                        + Clan
                    </Link>

                    <!-- Profile dropdown -->
                    <div class="profile-menu" @click.outside="profileOpen = false">
                        <button class="profile-trigger" @click="profileOpen = !profileOpen">
                            <img
                                :src="user.avatar_url ?? '/images/default-avatar.png'"
                                :alt="user.name"
                                class="nav-avatar"
                            />
                            <span class="nav-username">{{ user.name }}</span>
                            <span>▾</span>
                        </button>

                        <div v-if="profileOpen" class="dropdown">
                            <Link :href="route('users.show', { name: user.name })" class="dropdown-item">
                                👤 My Profile
                            </Link>
                            <Link :href="route('profile.edit')" class="dropdown-item">
                                ⚙️ Edit Profile
                            </Link>
                            <Link v-if="user.is_admin" :href="route('admin.dashboard')" class="dropdown-item accent">
                                🛡️ Admin Panel
                            </Link>
                            <hr class="dropdown-divider" />
                            <button class="dropdown-item danger" @click="logout">
                                🚪 Logout
                            </button>
                        </div>
                    </div>
                </template>

                <template v-else>
                    <Link :href="route('login')" class="nav-btn-outline">Login</Link>
                    <Link :href="route('register')" class="nav-btn-primary">Register</Link>
                </template>
            </div>
        </div>
    </nav>
</template>

<style scoped>
.navbar {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    height: 64px;
    background: #1a1714;
    border-bottom: 1px solid #3d3530;
}
.navbar-inner {
    max-width: 1200px;
    margin: 0 auto;
    height: 100%;
    padding: 0 24px;
    display: flex;
    align-items: center;
    gap: 16px;
}
.navbar-logo {
    text-decoration: none;
    font-family: 'Oswald', sans-serif;
    font-size: 22px;
    letter-spacing: 0.05em;
    flex-shrink: 0;
}
.logo-rust   { color: #e8750a; }
.logo-street { color: #f0ebe3; }

.navbar-search {
    flex: 1;
    position: relative;
    max-width: 400px;
}
.search-input {
    width: 100%;
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 6px;
    padding: 8px 36px 8px 14px;
    color: #f0ebe3;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
}
.search-input:focus { border-color: #e8750a; }
.search-input::placeholder { color: #6b6055; }
.search-icon {
    position: absolute;
    right: 12px; top: 50%;
    transform: translateY(-50%);
    color: #6b6055;
    font-size: 18px;
    pointer-events: none;
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-left: auto;
}
.nav-icon-btn {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px; height: 38px;
    border-radius: 6px;
    background: #2a2520;
    border: 1px solid #3d3530;
    text-decoration: none;
    font-size: 18px;
    transition: border-color 0.2s;
}
.nav-icon-btn:hover { border-color: #e8750a; }
.badge {
    position: absolute;
    top: -4px; right: -4px;
    background: #e8750a;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    min-width: 16px; height: 16px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 3px;
}
.nav-btn-outline {
    padding: 7px 14px;
    border-radius: 6px;
    border: 1px solid #e8750a;
    color: #e8750a;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: background 0.2s;
}
.nav-btn-outline:hover { background: #e8750a22; }
.nav-btn-primary {
    padding: 7px 14px;
    border-radius: 6px;
    background: #e8750a;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s;
}
.nav-btn-primary:hover { background: #cf6608; }

/* Profile dropdown */
.profile-menu { position: relative; }
.profile-trigger {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 6px;
    padding: 5px 10px 5px 5px;
    cursor: pointer;
    color: #f0ebe3;
    font-size: 13px;
    transition: border-color 0.2s;
}
.profile-trigger:hover { border-color: #e8750a; }
.nav-avatar {
    width: 28px; height: 28px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e8750a;
}
.nav-username { max-width: 100px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.dropdown {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    min-width: 180px;
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 8px;
    padding: 6px;
    z-index: 200;
    box-shadow: 0 8px 24px #0008;
}
.dropdown-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 12px;
    border-radius: 6px;
    font-size: 13px;
    color: #f0ebe3;
    text-decoration: none;
    cursor: pointer;
    width: 100%;
    background: none;
    border: none;
    text-align: left;
    transition: background 0.15s;
}
.dropdown-item:hover  { background: #3d3530; }
.dropdown-item.accent { color: #e8750a; }
.dropdown-item.danger { color: #e05555; }
.dropdown-divider {
    border: none;
    border-top: 1px solid #3d3530;
    margin: 4px 0;
}
</style>