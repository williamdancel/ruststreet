<script setup lang="ts">
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import SideBar from '@/Components/SideBar.vue'
import FlashMessage from '@/Components/FlashMessage.vue'
import MusicPlayer from '@/Components/MusicPlayer.vue'

const page = usePage()
const auth = computed(() => (page.props.auth as any)?.user)
const musicUrl = computed(() => auth.value?.background_music ?? null)
</script>

<template>
    <div class="app-shell">
        <SideBar />

        <div class="app-body">
            <!-- Top bar -->
            <header class="top-bar">
                <div class="top-bar-search">
                    <span class="search-icon">⌕</span>
                    <input
                        type="text"
                        placeholder="Search players, clans, posts..."
                        class="search-input"
                        @keyup.enter="(e) => $inertia.get('/search', { q: (e.target as HTMLInputElement).value })"
                    />
                    <kbd class="search-kbd">/</kbd>
                </div>

                <div class="top-bar-right">
                    <slot name="topbar" />
                </div>
            </header>

            <!-- Page content -->
            <main class="app-main">
                <FlashMessage />
                <slot />
            </main>
        </div>

        <MusicPlayer v-if="musicUrl" :url="musicUrl" />
    </div>
</template>

<style scoped>
.app-shell {
    display: flex;
    min-height: 100vh;
    background: #1a1714;
    color: #f0ebe3;
}
.app-body {
    flex: 1;
    margin-left: 240px; /* sidebar width */
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}
.top-bar {
    position: sticky;
    top: 0;
    z-index: 50;
    height: 56px;
    background: #1a1714cc;
    backdrop-filter: blur(8px);
    border-bottom: 1px solid #3d3530;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
    gap: 16px;
}
.top-bar-search {
    position: relative;
    display: flex;
    align-items: center;
    flex: 1;
    max-width: 480px;
}
.search-icon {
    position: absolute;
    left: 12px;
    color: #6b6055;
    font-size: 18px;
    pointer-events: none;
}
.search-input {
    width: 100%;
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 8px;
    padding: 8px 40px 8px 36px;
    color: #f0ebe3;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
    font-family: 'Inter', sans-serif;
}
.search-input:focus { border-color: #e8750a; }
.search-input::placeholder { color: #6b6055; }
.search-kbd {
    position: absolute;
    right: 12px;
    background: #3d3530;
    border-radius: 4px;
    padding: 1px 6px;
    font-size: 11px;
    color: #6b6055;
    font-family: 'JetBrains Mono', monospace;
}
.top-bar-right {
    display: flex;
    align-items: center;
    gap: 12px;
}
.app-main {
    flex: 1;
    padding: 24px;
}
</style>