<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head, Link, usePage, router } from '@inertiajs/vue3'
import {
    Radiation, Inbox, Users, Shield, LogIn, UserPlus,
    FileText, Flame, Search as SearchIcon,
} from '@lucide/vue'
import PostCard from '@/components/PostCard.vue'
import CreatePost from '@/components/CreatePost.vue'
import RsAvatar from '@/components/RsAvatar.vue'
import { login, register } from '@/routes'
import { index as playersIndex } from '@/routes/players'
import { index as clansIndex } from '@/routes/clans'
import { index as feedIndex } from '@/routes/feed'

const props = defineProps<{
    posts: { data: any[]; next_page_url: string | null; total: number }
    query: string | null
    type: string | null
}>()


const search = ref(props.query ?? '')
const activeType = ref(props.type ?? '')

const postTypeFilters = [
    { value: '',                  label: 'All',               color: '#8a7e72' },
    { value: 'general',           label: 'General',           color: '#8a7e72' },
    { value: 'experience',        label: 'Experience',         color: '#ff7b1a' },
    { value: 'recruiting',        label: 'Recruiting',         color: '#22c55e' },
    { value: 'looking_for_clan',  label: 'Looking for Clan',   color: '#3b82f6' },
]


const page = usePage()
const auth = computed(() => (page.props.auth as any)?.user)
const isGuest = computed(() => !auth.value)

const postTypeLegend = [
    { color: '#8a7e72', label: 'General' },
    { color: '#ff7b1a', label: 'Experience' },
    { color: '#22c55e', label: 'Recruiting' },
    { color: '#3b82f6', label: 'Looking for Clan' },
]

function doSearch() {
    router.get(feedIndex().url, {
        q: search.value || undefined,
        type: activeType.value || undefined,
    }, { preserveState: true, replace: true })
}

function setType(type: string) {
    activeType.value = type
    doSearch()
}
</script>

<template>
    <Head title="Feed" />

    <div class="mx-auto max-w-5xl">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            <!-- Feed column -->
            <div class="flex flex-col gap-4 lg:col-span-2">
                <!-- Search bar -->
                <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-3">
                    <div class="relative">
                        <SearchIcon :size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[#5c5249]" />
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search posts..."
                            class="w-full rounded-xl border border-[#3d3530] bg-[#100e0c] py-2.5 pl-9 pr-4 text-sm text-[#f5f0e8] placeholder-[#5c5249] outline-none transition-colors focus:border-[#ff7b1a]"
                            @keyup.enter="doSearch"
                        />
                    </div>

                    <!-- Type filter pills -->
                    <div class="mt-3 flex flex-wrap gap-2">
                        <button
                            v-for="t in postTypeFilters"
                            :key="t.value"
                            class="rounded-full border px-3 py-1 text-xs font-medium transition-all"
                            :style="activeType === t.value
                                ? { borderColor: t.color, color: t.color, background: t.color + '1a' }
                                : { borderColor: '#3d3530', color: '#8a7e72' }"
                            @click="setType(t.value)"
                        >
                            {{ t.label }}
                        </button>
                    </div>
                </div>
                <CreatePost v-if="!isGuest" :user="auth" />

                <!-- Guest CTA -->
                <div
                    v-else
                    class="relative overflow-hidden rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#1a1714] p-8 text-center"
                >
                    <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-[#ff7b1a] opacity-10 blur-3xl" />
                    <div class="relative z-10">
                        <div class="mx-auto mb-4 flex h-16 w-16 animate-pulse-glow items-center justify-center rounded-2xl bg-gradient-to-br from-[#ff9438] to-[#e8650a] shadow-lg shadow-[#ff7b1a44]">
                            <Radiation :size="30" class="text-white" />
                        </div>
                        <h2 class="font-display text-2xl font-bold text-[#f5f0e8]">Join RustStreet</h2>
                        <p class="mt-2 text-sm text-[#8a7e72]">
                            Sign in to post, react, comment and connect with Rust players worldwide.
                        </p>
                        <div class="mt-6 flex justify-center gap-3">
                            <Link
                                :href="login().url"
                                class="flex items-center gap-2 rounded-xl border-1.5 border-[#ff7b1a66] bg-[#ff7b1a0f] px-6 py-2.5 text-sm font-semibold text-[#ff9438] transition hover:bg-[#ff7b1a22] hover:border-[#ff7b1a]"
                            >
                                <LogIn :size="16" /> Sign In
                            </Link>
                            <Link
                                :href="register().url"
                                class="flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#ff9438] to-[#e8650a] px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#ff7b1a44] transition hover:shadow-[#ff7b1a66]"
                            >
                                <UserPlus :size="16" /> Register Free
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Posts -->
                <template v-if="posts.data.length">
                    <PostCard
                        v-for="post in posts.data"
                        :key="post.id"
                        :post="post"
                        :auth-user="auth"
                    />
                </template>
                <div
                    v-else
                    class="relative overflow-hidden rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#1a1714] py-16 text-center"
                >
                    <div class="pointer-events-none absolute left-1/2 top-1/2 h-48 w-48 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#ff7b1a] opacity-[0.06] blur-3xl" />
                    <div class="relative z-10">
                        <Inbox :size="40" class="mx-auto text-[#524740]" />
                        <p class="mt-4 font-display text-lg font-semibold text-[#f5f0e8]">Feed is empty</p>
                        <p class="mt-1 text-sm text-[#8a7e72]">
                            {{ isGuest ? 'No posts yet. Be the first.' : 'Follow players to fill your feed.' }}
                        </p>
                    </div>
                </div>

                <!-- Load more -->
                <div v-if="posts.next_page_url" class="flex justify-center pb-4">
                    <Link
                        :href="posts.next_page_url"
                        class="rounded-xl border border-[#3d3530] bg-[#ffffff08] px-6 py-2.5 text-sm font-medium text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]"
                    >
                        Load more posts
                    </Link>
                </div>
            </div>

            <!-- Right sidebar -->
            <aside class="hidden flex-col gap-4 lg:flex">
                <!-- Auth profile mini card -->
                <div
                    v-if="!isGuest"
                    class="glow-orange relative overflow-hidden rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#1a1714] p-4"
                >
                    <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Your Profile</p>
                    <div class="flex items-center gap-3">
                        <RsAvatar :src="auth?.avatar_url" :alt="auth?.name" size="md" ring />
                        <div>
                            <p class="font-semibold text-[#f5f0e8]">{{ auth?.name }}</p>
                            <p class="font-mono-rs text-xs text-[#8a7e72]">{{ auth?.ruststreet_uid }}</p>
                        </div>
                    </div>
                    <div class="mt-4 grid grid-cols-3 divide-x divide-[#3d3530] border-t border-[#3d3530] pt-4">
                        <div class="text-center">
                            <p class="font-mono-rs text-base font-bold text-gradient-fire">{{ auth?.profile?.total_posts ?? 0 }}</p>
                            <p class="text-[10px] uppercase tracking-wider text-[#8a7e72]">Posts</p>
                        </div>
                        <div class="text-center">
                            <p class="font-mono-rs text-base font-bold text-gradient-fire">{{ auth?.profile?.total_followers ?? 0 }}</p>
                            <p class="text-[10px] uppercase tracking-wider text-[#8a7e72]">Followers</p>
                        </div>
                        <div class="text-center">
                            <p class="font-mono-rs text-base font-bold text-gradient-fire">{{ auth?.profile?.total_following ?? 0 }}</p>
                            <p class="text-[10px] uppercase tracking-wider text-[#8a7e72]">Following</p>
                        </div>
                    </div>
                </div>

                <!-- Post types legend -->
                <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#1a1714] p-4">
                    <p class="mb-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                        <FileText :size="13" /> Post Types
                    </p>
                    <div class="flex flex-col gap-2.5">
                        <div v-for="t in postTypeLegend" :key="t.label" class="flex items-center gap-2.5">
                            <span class="h-2 w-2 rounded-full" :style="{ background: t.color, boxShadow: `0 0 8px ${t.color}88` }"></span>
                            <span class="text-xs text-[#d4b896]">{{ t.label }}</span>
                        </div>
                    </div>
                </div>

                <!-- Explore links -->
                <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#1a1714] p-4">
                    <p class="mb-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                        <SearchIcon :size="13" /> Explore
                    </p>
                    <div class="flex flex-col gap-1">
                        <Link
                            :href="playersIndex().url"
                            class="group flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm text-[#d4b896] transition hover:bg-[#ff7b1a14] hover:text-[#ff9438]"
                        >
                            <Users :size="16" class="text-[#8a7e72] transition group-hover:text-[#ff9438]" />
                            Browse Players
                        </Link>
                        <Link
                            :href="clansIndex().url"
                            class="group flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm text-[#d4b896] transition hover:bg-[#ff7b1a14] hover:text-[#ff9438]"
                        >
                            <Shield :size="16" class="text-[#8a7e72] transition group-hover:text-[#ff9438]" />
                            Browse Clans
                        </Link>
                    </div>
                </div>

                <!-- Trending hint card -->
                <div class="relative overflow-hidden rounded-2xl border border-[#ff7b1a33] bg-gradient-to-br from-[#ff7b1a14] to-[#1a1714] p-4">
                    <div class="flex items-center gap-2">
                        <Flame :size="16" class="text-[#ff9438]" />
                        <p class="text-xs font-semibold text-[#ff9438]">{{ posts.total }} posts shared</p>
                    </div>
                    <p class="mt-1 text-[11px] text-[#8a7e72]">Join the conversation and share your story.</p>
                </div>
            </aside>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
.font-mono-rs { font-family: 'JetBrains Mono', monospace; }
.text-gradient-fire {
    background: linear-gradient(120deg, #ff9438, #ff7b1a 60%, #d4520a);
    -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
}
.glow-orange { box-shadow: 0 4px 24px -8px #ff7b1a22; }
.animate-pulse-glow { animation: pulse-glow 2.5s ease-in-out infinite; }
@keyframes pulse-glow { 0%,100%{box-shadow:0 0 20px -6px #ff7b1a66} 50%{box-shadow:0 0 32px -6px #ff7b1a99} }
</style>