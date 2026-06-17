<script setup lang="ts">
import { computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

const page = usePage()
const auth = computed(() => (page.props.auth as any)?.user)
const unread = computed(() => (page.props.unreadNotifications as number) ?? 0)
const currentUrl = computed(() => page.url)

function isActive(routeName: string) {
    try { return currentUrl.value.startsWith(new URL(route(routeName)).pathname) }
    catch { return false }
}

function logout() {
    router.post(route('logout'))
}
</script>

<template>
    <aside class="sidebar">
        <!-- Logo -->
        <Link :href="route('feed.index')" class="sidebar-logo">
            <span class="logo-icon">☢</span>
            <span class="logo-rust">RUST</span><span class="logo-street">STREET</span>
        </Link>

        <nav class="sidebar-nav">
            <!-- MAIN -->
            <p class="nav-section-label">Main</p>

            <Link :href="route('feed.index')" class="nav-item" :class="{ active: isActive('feed.index') }">
                <span class="nav-icon">⊞</span> Feed
            </Link>

            <Link :href="route('search')" class="nav-item" :class="{ active: isActive('search') }">
                <span class="nav-icon">⌕</span> Explore
            </Link>

            <!-- SOCIAL -->
            <p class="nav-section-label">Social</p>

            <Link :href="route('users.show', { name: auth?.name })" class="nav-item">
                <span class="nav-icon">👤</span> My Profile
            </Link>

            <Link :href="route('notifications.index')" class="nav-item" :class="{ active: isActive('notifications.index') }">
                <span class="nav-icon">🔔</span>
                Notifications
                <span v-if="unread > 0" class="nav-badge">{{ unread }}</span>
            </Link>

            <!-- CLAN -->
            <p class="nav-section-label">Clan</p>

            <template v-if="auth">
                <Link
                    v-for="clan in (auth.active_clans ?? [])"
                    :key="clan.id"
                    :href="route('clans.show', { clan: clan.slug })"
                    class="nav-item nav-clan-item"
                >
                    <img
                        :src="clan.avatar_url ?? '/images/default-clan-avatar.png'"
                        :alt="clan.name"
                        class="nav-clan-avatar"
                    />
                    <span class="nav-clan-name">{{ clan.name }}</span>
                </Link>
            </template>

            <Link :href="route('clans.create')" class="nav-item">
                <span class="nav-icon">＋</span> Create Clan
            </Link>

            <!-- ADMIN -->
            <template v-if="auth?.is_admin">
                <p class="nav-section-label">Admin</p>
                <Link :href="route('admin.dashboard')" class="nav-item accent">
                    <span class="nav-icon">🛡</span> Admin Panel
                </Link>
            </template>
        </nav>

        <!-- Bottom: user card -->
        <div v-if="auth" class="sidebar-user">
            <img
                :src="auth.avatar_url ?? '/images/default-avatar.png'"
                :alt="auth.name"
                class="sidebar-avatar"
            />
            <div class="sidebar-user-info">
                <p class="sidebar-username">{{ auth.name }}</p>
                <Link :href="route('profile.edit')" class="sidebar-edit">Edit Profile</Link>
            </div>
            <button @click="logout" class="sidebar-logout" title="Logout">⏻</button>
        </div>
    </aside>
</template>

<style scoped>
.sidebar {
    position: fixed;
    top: 0; left: 0; bottom: 0;
    width: 240px;
    background: #141210;
    border-right: 1px solid #3d3530;
    display: flex;
    flex-direction: column;
    z-index: 100;
    overflow-y: auto;
}

/* Logo */
.sidebar-logo {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 20px 20px 16px;
    text-decoration: none;
    border-bottom: 1px solid #3d3530;
    flex-shrink: 0;
}
.logo-icon { font-size: 20px; color: #e8750a; }
.logo-rust  { font-family: 'Oswald', sans-serif; font-size: 18px; color: #e8750a; letter-spacing: 0.05em; }
.logo-street{ font-family: 'Oswald', sans-serif; font-size: 18px; color: #f0ebe3; letter-spacing: 0.05em; }

/* Nav */
.sidebar-nav {
    flex: 1;
    padding: 12px 10px;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.nav-section-label {
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #6b6055;
    padding: 12px 10px 4px;
}
.nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    border-radius: 7px;
    font-size: 13px;
    color: #c4a882;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
    position: relative;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
}
.nav-item:hover { background: #2a2520; color: #f0ebe3; }
.nav-item.active {
    background: #e8750a22;
    color: #e8750a;
    font-weight: 500;
}
.nav-item.accent { color: #e8750a; }
.nav-icon { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }
.nav-badge {
    margin-left: auto;
    background: #e8750a;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    min-width: 18px;
    height: 18px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px;
}

/* Clan items */
.nav-clan-item { gap: 8px; }
.nav-clan-avatar {
    width: 24px; height: 24px;
    border-radius: 4px;
    object-fit: cover;
    border: 1px solid #3d3530;
    flex-shrink: 0;
}
.nav-clan-name {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Bottom user card */
.sidebar-user {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px;
    border-top: 1px solid #3d3530;
    flex-shrink: 0;
}
.sidebar-avatar {
    width: 34px; height: 34px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e8750a;
    flex-shrink: 0;
}
.sidebar-user-info { flex: 1; min-width: 0; }
.sidebar-username {
    font-size: 13px;
    font-weight: 500;
    color: #f0ebe3;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.sidebar-edit {
    font-size: 11px;
    color: #6b6055;
    text-decoration: none;
    transition: color 0.15s;
}
.sidebar-edit:hover { color: #e8750a; }
.sidebar-logout {
    background: none;
    border: none;
    color: #6b6055;
    cursor: pointer;
    font-size: 16px;
    padding: 4px;
    border-radius: 4px;
    transition: color 0.15s;
    flex-shrink: 0;
}
.sidebar-logout:hover { color: #e05555; }
</style>