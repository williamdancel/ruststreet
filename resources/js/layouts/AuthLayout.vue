<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { Radiation } from '@lucide/vue';

defineProps<{ title: string; subtitle?: string }>()
</script>

<template>
    <div class="auth-shell">
        <!-- Background -->
        <div class="auth-bg">
            <div class="auth-bg-overlay" />
        </div>

        <!-- Panel -->
        <div class="auth-panel">
            <!-- Logo -->
            <Link href="/"  class="flex items-center gap-2.5 no-underline">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-[#ff9438] to-[#e8650a] shadow-lg shadow-[#ff7b1a44]">
                    <Radiation class="h-4.5 w-4.5 text-white" :size="18" />
                </span>
                <span class="font-display text-lg tracking-wide font-semibold">
                    <span class="text-gradient-fire">RUST</span><span class="text-[#f5f0e8]">STREET</span>
                </span>
            </Link>

            <div class="auth-header">
                <h1 class="auth-title">{{ title }}</h1>
                <p v-if="subtitle" class="auth-subtitle">{{ subtitle }}</p>
            </div>

            <slot />
        </div>

        <!-- Side content -->
        <div class="auth-side">
            <div class="auth-side-inner">
                <h2 class="side-headline">
                    The Ultimate<br />
                    <span class="side-accent">Rust Community</span><br />
                    Hub
                </h2>
                <p class="side-desc">
                    Connect with Rust players worldwide. Build your profile,
                    join clans, share your experiences, and dominate the server.
                </p>
                <!-- <div class="side-stats">
                    <div class="side-stat">
                        <span class="side-stat-val">10K+</span>
                        <span class="side-stat-label">Players</span>
                    </div>
                    <div class="side-stat">
                        <span class="side-stat-val">2K+</span>
                        <span class="side-stat-label">Clans</span>
                    </div>
                    <div class="side-stat">
                        <span class="side-stat-val">50K+</span>
                        <span class="side-stat-label">Posts</span>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</template>

<style scoped>
.auth-shell {
    min-height: 100vh;
    display: flex;
    background: #1a1714;
    color: #f0ebe3;
    font-family: 'Inter', sans-serif;
}

/* Left panel */
.auth-panel {
    width: 100%;
    max-width: 480px;
    min-height: 100vh;
    background: #141210;
    border-right: 1px solid #3d3530;
    display: flex;
    flex-direction: column;
    padding: 40px;
    position: relative;
    z-index: 1;
}

/* Logo */
.auth-logo {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    margin-bottom: 48px;
}
.logo-icon   { font-size: 22px; color: #e8750a; }
.logo-rust   { font-family: 'Oswald', sans-serif; font-size: 20px; color: #e8750a; letter-spacing: 0.05em; }
.logo-street { font-family: 'Oswald', sans-serif; font-size: 20px; color: #f0ebe3; letter-spacing: 0.05em; }

.auth-header { margin-bottom: 32px; }
.auth-title    { font-family: 'Oswald', sans-serif; font-size: 28px; font-weight: 600; color: #f0ebe3; margin-bottom: 6px; }
.auth-subtitle { font-size: 14px; color: #6b6055; line-height: 1.5; }

/* Right side */
.auth-side {
    flex: 1;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.auth-bg {
    position: absolute;
    inset: 0;
    background: url('/images/auth-bg.jpg') center/cover no-repeat;
}
.auth-bg-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #1a1714ee 0%, #1a171466 100%);
}
.auth-side-inner {
    position: relative;
    z-index: 1;
    padding: 48px;
    max-width: 480px;
}
.side-headline {
    font-family: 'Oswald', sans-serif;
    font-size: 48px;
    font-weight: 700;
    line-height: 1.15;
    color: #f0ebe3;
    margin-bottom: 20px;
}
.side-accent { color: #e8750a; }
.side-desc {
    font-size: 16px;
    color: #c4a882;
    line-height: 1.7;
    margin-bottom: 40px;
}
.side-stats { display: flex; gap: 40px; }
.side-stat { }
.side-stat-val {
    display: block;
    font-family: 'JetBrains Mono', monospace;
    font-size: 28px;
    font-weight: 700;
    color: #e8750a;
}
.side-stat-label {
    display: block;
    font-size: 12px;
    color: #6b6055;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-top: 4px;
}

@media (max-width: 768px) {
    .auth-side { display: none; }
    .auth-panel { max-width: 100%; border-right: none; }
}
</style>