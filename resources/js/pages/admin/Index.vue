<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import { Users, Shield, FileText, Flag, ShieldAlert, TrendingUp } from '@lucide/vue'
import { index as adminUsers } from '@/routes/admin/users'
import { index as adminReports } from '@/routes/admin/reports'
import { index as adminClans } from '@/routes/admin/clans'
import { index as adminPosts } from '@/routes/admin/posts'

const props = defineProps<{
    stats: { total_users: number; total_clans: number; total_posts: number; pending_reports: number }
}>()

const cards = [
    { label: 'Total Players', value: props.stats.total_users, icon: Users, color: '#3b82f6' },
    { label: 'Total Clans',   value: props.stats.total_clans, icon: Shield, color: '#22c55e' },
    { label: 'Total Posts',   value: props.stats.total_posts, icon: FileText, color: '#ff7b1a' },
    { label: 'Pending Reports', value: props.stats.pending_reports, icon: Flag, color: '#ef4444' },
]

const navCards = [
    { href: adminReports().url, icon: Flag, color: '#ef4444', title: 'Reports', desc: 'Review and action community reports.', badge: props.stats.pending_reports },
    { href: adminUsers().url, icon: Users, color: '#3b82f6', title: 'Players', desc: 'Manage users, bans, and accounts.' },
    { href: adminClans().url, icon: Shield, color: '#22c55e', title: 'Clans', desc: 'Manage clans, bans, and restore.' },
    { href: adminPosts().url, icon: FileText, color: '#ff7b1a', title: 'Posts', desc: 'Moderate community posts.' },
]
</script>

<template>
    <Head title="Admin Dashboard" />

    <div class="mx-auto max-w-6xl">
        <div class="mb-8 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#ff9438] to-[#e8650a] shadow-lg shadow-[#ff7b1a44]">
                <ShieldAlert :size="22" class="text-white" />
            </div>
            <div>
                <h1 class="font-display text-3xl font-bold text-[#f5f0e8]">Admin Dashboard</h1>
                <p class="text-sm text-[#8a7e72]">Manage the RustStreet community.</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div v-for="card in cards" :key="card.label" class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#8a7e72]">{{ card.label }}</p>
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl" :style="{ background: card.color + '1a' }">
                        <component :is="card.icon" :size="17" :style="{ color: card.color }" />
                    </div>
                </div>
                <p class="font-mono-rs mt-3 text-3xl font-bold" :style="{ color: card.color }">{{ card.value.toLocaleString() }}</p>
            </div>
        </div>

        <!-- Nav cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Link
                v-for="nav in navCards"
                :key="nav.title"
                :href="nav.href"
                class="group rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-6 no-underline transition hover:-translate-y-0.5"
                :style="{ '--hover-color': nav.color }"
                @mouseenter="(e: any) => e.currentTarget.style.borderColor = nav.color + '66'"
                @mouseleave="(e: any) => e.currentTarget.style.borderColor = '#3d3530'"
            >
                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl" :style="{ background: nav.color + '1a' }">
                    <component :is="nav.icon" :size="22" :style="{ color: nav.color }" />
                </div>
                <h3 class="font-display text-lg font-semibold text-[#f5f0e8]">{{ nav.title }}</h3>
                <p class="mt-1 text-sm text-[#8a7e72]">{{ nav.desc }}</p>
                <p v-if="nav.badge" class="mt-2 text-xs font-semibold" :style="{ color: nav.color }">{{ nav.badge }} pending</p>
            </Link>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
.font-mono-rs { font-family: 'JetBrains Mono', monospace; }
</style>