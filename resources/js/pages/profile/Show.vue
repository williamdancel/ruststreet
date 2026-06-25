<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import {
    MapPin, Clock, Calendar, UserPlus, UserCheck, Flag,
    MessageCircle, Image as ImageIcon, Shield, Star,
    Music, X as XIcon, ExternalLink,
} from '@lucide/vue'
import RsAvatar from '@/components/RsAvatar.vue'
import RsButton from '@/components/RsButton.vue'
import RsModal from '@/components/RsModal.vue'
import SkillStars from '@/components/SkillStars.vue'
import PostCard from '@/components/PostCard.vue'
import { follow, unfollow } from '@/routes/users'
import { post as reportUser } from '@/routes/report'
import { show as clanShow } from '@/routes/clans'
import { followers as followersRoute, following as followingRoute } from '@/routes/users'

const props = defineProps<{
    profileUser: any
    isFollowing: boolean
    isOwnProfile: boolean
}>()

const page = usePage()
const auth = computed(() => (page.props.auth as any)?.user)

const activeTab = ref('overview')
const tabs = [
    { key: 'overview',    label: 'Overview' },
    { key: 'feed',        label: 'Feed' },
    { key: 'stats',       label: 'Stats' },
    { key: 'clans',       label: 'Clans' },
    { key: 'screenshots', label: 'Screenshots' },
]

const following = ref(props.isFollowing)

function toggleFollow() {
    if (!auth.value) {
        router.visit('/login')
        return
    }
    if (following.value) {
        router.delete(unfollow(props.profileUser.id).url, {
            preserveScroll: true,
            onSuccess: () => { following.value = false },
        })
    } else {
        router.post(follow(props.profileUser.id).url, {}, {
            preserveScroll: true,
            onSuccess: () => { following.value = true },
        })
    }
}

const showReportModal = ref(false)
const reportForm = useForm({ reason: '', notes: '' })
const reportReasons = [
    { value: 'inappropriate_content', label: 'Inappropriate Content' },
    { value: 'harassment',            label: 'Harassment' },
    { value: 'spam',                  label: 'Spam' },
    { value: 'hate_speech',           label: 'Hate Speech' },
    { value: 'fake_profile',          label: 'Fake Profile' },
    { value: 'other',                 label: 'Other' },
]

function submitReport() {
    reportForm.post(reportUser(props.profileUser.id).url, {
        onSuccess: () => { showReportModal.value = false; reportForm.reset() },
    })
}

const hoursLabel: Record<string, string> = {
    under_100: 'Under 100 hrs',
    '100_500': '100–500 hrs',
    '500_1000': '500–1,000 hrs',
    '1000_2000': '1,000–2,000 hrs',
    '2000_3000': '2,000–3,000 hrs',
    '3000_4000': '3,000–4,000 hrs',
    '4000_5000': '4,000–5,000 hrs',
    '5000_6000': '5,000–6,000 hrs',
    '6000_7000': '6,000–7,000 hrs',
    '7000_8000': '7,000–8,000 hrs',
    '8000_9000': '8,000–9,000 hrs',
    '9000_10000': '9,000–10,000 hrs',
    '10000_15000': '10,000–15,000 hrs',
    '15000_20000': '15,000–20,000 hrs',
    '20000_plus': '20,000+ hrs',
}
const groupLabel: Record<string, string> = {
    solo: 'Solo', duo: 'Duo', trio: 'Trio', quad: 'Quad', group: 'Group (5–15)', zerg: 'Zerg (16–40+)',
}

const skillColumns = Object.entries({
    skill_raider: 'Raider', skill_pvp: 'PVP', skill_node_farmer: 'Node Farmer',
    skill_tea_farmer: 'Tea Farmer', skill_fish_farmer: 'Fish Farmer',
    skill_monument_knowledge: 'Monument Knowledge', skill_components_farmer: 'Components Farmer',
    skill_electrician: 'Electrician', skill_base_build: 'Base Builder',
    skill_base_automation: 'Base Automation', skill_minicopter_pilot: 'Minicopter Pilot',
    skill_scrap_heli_pilot: 'Scrap Heli Pilot', skill_attack_heli_pilot: 'Attack Heli Pilot',
    skill_fertilizer_farmer: 'Fertilizer Farmer', skill_car_enthusiast: 'Car Enthusiast',
    skill_boat_builder: 'Boat Builder', skill_scrap_gambler: 'Scrap Gambler',
}).map(([key, label]) => ({ key, label }))

const monumentLabel: Record<string, string> = {
    launch_site: 'Launch Site', airfield: 'Airfield', military_tunnels: 'Military Tunnels',
    water_treatment: 'Water Treatment Plant', power_plant: 'Power Plant', train_yard: 'Train Yard',
    excavator: 'Giant Excavator Pit', harbor_small: 'Small Harbor', harbor_large: 'Large Harbor',
    oil_rig_small: 'Small Oil Rig', oil_rig_large: 'Large Oil Rig', bandit_camp: 'Bandit Camp',
    outpost: 'Outpost', sewer_branch: 'Sewer Branch',
    satellite_dish: 'Satellite Dish', dome: 'The Dome',
    arctic_research_base: 'Arctic Research Base', abandoned_cabins: 'Abandoned Cabins',
    junkyard: 'Junkyard', lighthouse: 'Lighthouse', fishing_village: 'Fishing Village',
    gas_station: 'Gas Station', supermarket: 'Supermarket', deep_sea: 'Deep Sea', jungle_ziggurat: 'JungleZiggurat',
}

const roleColors: Record<string, string> = {
    leader: '#ff7b1a', captain: '#d4b896', veteran: '#a8826a', soldier: '#8a7e72', recruit: '#5c5249',
}

const screenshotTypeLabel: Record<string, string> = {
    base_build: 'Base Build', pvp_stats: 'PVP Stats', general: 'General',
}

const lightboxSrc = ref<string | null>(null)

// YouTube embed
const videoId = computed(() => {
    if (!props.profileUser.background_music) return null
    const match = props.profileUser.background_music.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w-]{11})/)
    return match ? match[1] : null
})
const musicMuted = ref(true)
</script>

<template>
    <Head :title="profileUser.name" />

    <div class="mx-auto max-w-6xl">
        <!-- Banner + header -->
        <div class="relative -mx-6 -mt-8 overflow-hidden lg:-mx-10">
            <div
                class="relative h-48 bg-[#1a1714] bg-cover bg-center sm:h-64 lg:h-72"
                :style="profileUser.background_url ? `background-image: url(${profileUser.background_url})` : ''"
            >
                <div class="absolute inset-0 bg-gradient-to-t from-[#100e0c] via-[#100e0c66] to-transparent" />
                <div class="absolute inset-0 bg-gradient-to-r from-[#100e0c44] to-transparent" />
            </div>
        </div>

        <!-- Header content -->
        <div class="relative -mt-16 px-1 pb-6 sm:-mt-20">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:gap-5">
                <RsAvatar :src="profileUser.avatar_url" :alt="profileUser.name" size="2xl" ring />

                <div class="flex-1 pb-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="font-display text-2xl font-bold text-[#f5f0e8] sm:text-3xl">{{ profileUser.name }}</h1>
                        <span v-if="profileUser.profile?.game_tag" class="rounded-full border border-[#ff7b1a55] bg-[#ff7b1a14] px-2.5 py-0.5 font-mono-rs text-xs font-semibold text-[#ff9438]">
                            {{ profileUser.profile.game_tag }}
                        </span>
                    </div>
                    <p class="font-mono-rs text-xs text-[#8a7e72]">{{ profileUser.ruststreet_uid }}</p>

                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#d4b896] sm:text-sm">
                        <span v-if="profileUser.profile?.location" class="flex items-center gap-1">
                            <MapPin :size="13" /> {{ profileUser.profile.location }}
                        </span>
                        <span v-if="profileUser.player_stat?.hours_played" class="flex items-center gap-1">
                            <Clock :size="13" /> {{ hoursLabel[profileUser.player_stat.hours_played] }}
                        </span>
                        <span class="flex items-center gap-1">
                            <Calendar :size="13" />
                            Joined {{ new Date(profileUser.created_at).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) }}
                        </span>
                    </div>

                    <div v-if="profileUser.profile?.roles?.length" class="mt-2 flex flex-wrap gap-1.5">
                        <span
                            v-for="role in profileUser.profile.roles"
                            :key="role"
                            class="rounded-full bg-[#3d3530] px-2.5 py-0.5 text-[11px] font-medium capitalize text-[#d4b896]"
                        >{{ role.replace('_', ' ') }}</span>
                    </div>
                </div>

                <!-- Stats + actions -->
                <div class="flex flex-col items-stretch gap-3 sm:items-end">
                    <div class="flex justify-around gap-4 sm:justify-end sm:gap-6">
                        <Link :href="followersRoute(profileUser.name).url" class="text-center no-underline transition hover:opacity-80">
                            <p class="font-mono-rs text-lg font-bold text-gradient-fire">{{ profileUser.profile?.total_followers ?? 0 }}</p>
                            <p class="text-[10px] uppercase tracking-wider text-[#8a7e72]">Followers</p>
                        </Link>
                        <Link :href="followingRoute(profileUser.name).url" class="text-center no-underline transition hover:opacity-80">
                            <p class="font-mono-rs text-lg font-bold text-gradient-fire">{{ profileUser.profile?.total_following ?? 0 }}</p>
                            <p class="text-[10px] uppercase tracking-wider text-[#8a7e72]">Following</p>
                        </Link>
                        <div class="text-center">
                            <p class="font-mono-rs text-lg font-bold text-gradient-fire">{{ profileUser.profile?.total_posts ?? 0 }}</p>
                            <p class="text-[10px] uppercase tracking-wider text-[#8a7e72]">Posts</p>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <Link
                            v-if="isOwnProfile"
                            href="/profile/edit"
                            class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#ff9438] to-[#e8650a] px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#ff7b1a44] transition hover:shadow-[#ff7b1a66]"
                        >
                            Edit Profile
                        </Link>
                        <template v-else>
                            <button
                                class="flex flex-1 items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold transition"
                                :class="following
                                    ? 'border-1.5 border-[#ff7b1a] bg-[#ff7b1a14] text-[#ff9438]'
                                    : 'bg-gradient-to-r from-[#ff9438] to-[#e8650a] text-white shadow-lg shadow-[#ff7b1a44] hover:shadow-[#ff7b1a66]'"
                                @click="toggleFollow"
                            >
                                <component :is="following ? UserCheck : UserPlus" :size="16" />
                                {{ following ? 'Following' : 'Follow' }}
                            </button>
                            <button
                                v-if="auth"
                                class="flex items-center justify-center rounded-xl border border-[#3d3530] p-2.5 text-[#8a7e72] transition hover:border-[#ef444466] hover:text-[#ef4444]"
                                title="Report user"
                                @click="showReportModal = true"
                            >
                                <Flag :size="16" />
                            </button>
                        </template>
                    </div>

                    <!-- Social links -->
                    <div class="flex justify-end gap-2">
                        <a v-if="profileUser.profile?.discord" :href="`https://discord.com/users/${profileUser.profile.discord}`" target="_blank" class="flex items-center gap-1.5 rounded-lg border border-[#5865f244] bg-[#5865f20d] px-2.5 py-1.5 text-xs font-medium text-[#5865f2] transition hover:bg-[#5865f21f]">
                            Discord
                        </a>
                        <a v-if="profileUser.profile?.youtube" :href="profileUser.profile.youtube" target="_blank" class="flex items-center gap-1.5 rounded-lg border border-[#ff000044] bg-[#ff00000d] px-2.5 py-1.5 text-xs font-medium text-[#ff5c5c] transition hover:bg-[#ff00001f]">
                            YouTube
                        </a>
                        <a v-if="profileUser.profile?.steam" :href="profileUser.profile.steam" target="_blank" class="flex items-center gap-1.5 rounded-lg border border-[#c6d4df44] bg-[#c6d4df0d] px-2.5 py-1.5 text-xs font-medium text-[#c6d4df] transition hover:bg-[#c6d4df1f]">
                            Steam
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="-mx-1 mb-6 overflow-x-auto border-b border-[#3d3530]">
            <div class="flex min-w-max gap-1 px-1">
                <button
                    v-for="tab in tabs"
                    :key="tab.key"
                    class="whitespace-nowrap border-b-2 px-4 py-2.5 text-sm font-medium transition-all"
                    :class="activeTab === tab.key
                        ? 'border-[#ff7b1a] text-[#ff9438]'
                        : 'border-transparent text-[#8a7e72] hover:text-[#d4b896]'"
                    @click="activeTab = tab.key"
                >{{ tab.label }}</button>
            </div>
        </div>

        <!-- OVERVIEW -->
        <div v-if="activeTab === 'overview'" class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <div class="flex flex-col gap-5 lg:col-span-2">
                <!-- About -->
                <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                    <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">About Me</p>
                    <p v-if="profileUser.bio" class="text-sm leading-relaxed text-[#d4b896] whitespace-pre-wrap">{{ profileUser.bio }}</p>
                    <p v-else class="text-sm italic text-[#5c5249]">No bio yet.</p>
                </div>

                <!-- Music player -->
                <div v-if="videoId" class="overflow-hidden rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a]">
                    <div class="flex items-center justify-between p-4 pb-0">
                        <span class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                            <Music :size="14" /> Profile Anthem
                        </span>
                        <button
                            class="rounded-lg px-2.5 py-1 text-[11px] font-medium text-[#8a7e72] transition hover:bg-[#3d3530] hover:text-[#f5f0e8]"
                            @click="musicMuted = !musicMuted"
                        >
                            {{ musicMuted ? '🔇 Unmute' : '🔊 Mute' }}
                        </button>
                    </div>
                    <div class="aspect-video w-full p-4 pt-3">
                        <iframe
                            :key="videoId"
                            :src="`https://www.youtube.com/embed/${videoId}?autoplay=1&mute=${musicMuted ? 1 : 0}&loop=1&playlist=${videoId}`"
                            class="h-full w-full rounded-xl"
                            allow="autoplay; encrypted-media"
                            frameborder="0"
                        />
                    </div>
                </div>

                <!-- Current clan -->
                <div v-if="profileUser.active_clans?.length" class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                    <p class="mb-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                        <Shield :size="13" /> Current Clan
                    </p>
                    <div v-for="clan in profileUser.active_clans" :key="clan.id" class="flex items-center gap-3">
                        <img :src="clan.avatar_url ?? '/images/default-clan-avatar.png'" :alt="clan.name" class="h-12 w-12 rounded-xl border border-[#3d3530] object-cover" />
                        <div class="flex-1">
                            <Link :href="clanShow(clan.slug).url" class="font-semibold text-[#f5f0e8] hover:text-[#ff9438] transition-colors">{{ clan.name }}</Link>
                            <p class="text-xs font-medium capitalize" :style="{ color: roleColors[clan.pivot?.role] ?? '#8a7e72' }">
                                {{ clan.pivot?.role ?? 'Member' }}
                            </p>
                        </div>
                        <Link :href="clanShow(clan.slug).url" class="flex-shrink-0 rounded-lg border border-[#3d3530] px-3 py-1.5 text-xs text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]">
                            View
                        </Link>
                    </div>
                </div>

                <!-- Recent posts -->
                <div v-if="profileUser.posts?.length" class="flex flex-col gap-3">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Recent Posts</p>
                    <PostCard v-for="post in profileUser.posts.slice(0, 2)" :key="post.id" :post="post" :auth-user="auth" />
                    <button class="self-start text-xs font-semibold text-[#ff9438] hover:underline" @click="activeTab = 'feed'">
                        View all posts →
                    </button>
                </div>
            </div>

            <!-- Right column -->
            <div class="flex flex-col gap-5">
                <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                    <p class="mb-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                        <Star :size="13" /> Top Skills
                    </p>
                    <div v-if="profileUser.player_stat" class="flex flex-col gap-2.5">
                        <div
                            v-for="skill in skillColumns.filter(s => profileUser.player_stat?.[s.key])"
                            :key="skill.key"
                            class="flex items-center justify-between"
                        >
                            <span class="text-xs text-[#d4b896]">{{ skill.label }}</span>
                            <SkillStars :value="profileUser.player_stat[skill.key]" />
                        </div>
                    </div>
                    <p v-else class="text-sm italic text-[#5c5249]">No skills set yet.</p>
                    <button class="mt-3 text-xs font-semibold text-[#ff9438] hover:underline" @click="activeTab = 'stats'">
                        View full stats →
                    </button>
                </div>

                <div v-if="profileUser.player_servers?.length" class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                    <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Servers Playing</p>
                    <div v-for="server in profileUser.player_servers" :key="server.id" class="flex items-center gap-2 border-b border-[#3d353044] py-2 last:border-0">
                        <span class="rounded-md border border-[#ff7b1a44] bg-[#ff7b1a14] px-1.5 py-0.5 font-mono-rs text-[10px] font-bold text-[#ff9438]">{{ server.region }}</span>
                        <span class="text-xs text-[#d4b896]">{{ server.server_name }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- FEED -->
        <div v-if="activeTab === 'feed'" class="mx-auto flex max-w-2xl flex-col gap-3">
            <PostCard v-for="post in profileUser.posts" :key="post.id" :post="post" :auth-user="auth" />
            <div v-if="!profileUser.posts?.length" class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] py-16 text-center text-[#8a7e72]">
                No posts yet.
            </div>
        </div>

        <!-- STATS -->
        <div v-if="activeTab === 'stats'" class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <div class="flex flex-col gap-5 lg:col-span-2">
                <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                    <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Player Info</p>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-xl bg-[#100e0c] p-3.5">
                            <p class="text-[10px] uppercase tracking-wider text-[#5c5249]">Hours Played</p>
                            <p class="mt-1 text-sm font-semibold text-[#f5f0e8]">{{ profileUser.player_stat?.hours_played ? hoursLabel[profileUser.player_stat.hours_played] : '—' }}</p>
                        </div>
                        <div class="rounded-xl bg-[#100e0c] p-3.5">
                            <p class="text-[10px] uppercase tracking-wider text-[#5c5249]">Group Preference</p>
                            <p class="mt-1 text-sm font-semibold text-[#f5f0e8]">{{ profileUser.player_stat?.group_preference ? groupLabel[profileUser.player_stat.group_preference] : '—' }}</p>
                        </div>
                        <div class="rounded-xl bg-[#100e0c] p-3.5 sm:col-span-2">
                            <p class="text-[10px] uppercase tracking-wider text-[#5c5249]">Favorite Weapon</p>
                            <p class="mt-1 text-sm font-semibold text-[#f5f0e8]">{{ profileUser.player_stat?.favorite_weapon ?? '—' }}</p>
                        </div>
                        <div class="rounded-xl bg-[#100e0c] p-3.5 sm:col-span-2">
                            <p class="text-[10px] uppercase tracking-wider text-[#5c5249]">Favorite Monument</p>
                            <p class="mt-1 text-sm font-semibold text-[#f5f0e8]">
                                {{ profileUser.player_stat?.favorite_monument ? monumentLabel[profileUser.player_stat.favorite_monument] : '—' }}
                            </p>
                        </div>
                        
                    </div>
                </div>

                <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                    <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Skill Ratings</p>
                    <div class="flex flex-col gap-1">
                        <div v-for="skill in skillColumns" :key="skill.key" class="flex items-center justify-between border-b border-[#3d353044] py-2.5 last:border-0">
                            <span class="text-sm text-[#d4b896]">{{ skill.label }}</span>
                            <SkillStars :value="profileUser.player_stat?.[skill.key] ?? 0" show-empty />
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Servers Playing</p>
                <template v-if="profileUser.player_servers?.length">
                    <div v-for="server in profileUser.player_servers" :key="server.id" class="flex items-center gap-2 border-b border-[#3d353044] py-2.5 last:border-0">
                        <span class="rounded-md border border-[#ff7b1a44] bg-[#ff7b1a14] px-1.5 py-0.5 font-mono-rs text-[10px] font-bold text-[#ff9438]">{{ server.region }}</span>
                        <span class="text-xs text-[#d4b896]">{{ server.server_name }}</span>
                    </div>
                </template>
                <p v-else class="text-sm italic text-[#5c5249]">No servers listed.</p>
            </div>
        </div>

        <!-- CLANS -->
        <div v-if="activeTab === 'clans'" class="mx-auto flex max-w-2xl flex-col gap-5">
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Active Clans</p>
                <template v-if="profileUser.active_clans?.length">
                    <div v-for="clan in profileUser.active_clans" :key="clan.id" class="flex items-center gap-3 border-b border-[#3d353044] py-3 last:border-0">
                        <img :src="clan.avatar_url ?? '/images/default-clan-avatar.png'" :alt="clan.name" class="h-12 w-12 rounded-xl border border-[#3d3530] object-cover" />
                        <div class="flex-1">
                            <Link :href="clanShow(clan.slug).url" class="font-semibold text-[#f5f0e8] hover:text-[#ff9438] transition-colors">{{ clan.name }}</Link>
                            <p class="text-xs text-[#8a7e72]">
                                <span class="font-medium capitalize" :style="{ color: roleColors[clan.pivot?.role] ?? '#8a7e72' }">{{ clan.pivot?.role ?? 'Member' }}</span>
                                · Joined {{ new Date(clan.pivot?.joined_at).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) }}
                            </p>
                        </div>
                        <span class="rounded-full border border-[#22c55e44] bg-[#22c55e14] px-2.5 py-1 text-[11px] font-semibold text-[#22c55e]">Active</span>
                    </div>
                </template>
                <p v-else class="text-sm italic text-[#5c5249]">Not in any clan.</p>
            </div>

            <div v-if="profileUser.past_clans?.length" class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Past Clans</p>
                <div v-for="clan in profileUser.past_clans" :key="clan.id" class="flex items-center gap-3 border-b border-[#3d353044] py-3 opacity-60 last:border-0">
                    <img :src="clan.avatar_url ?? '/images/default-clan-avatar.png'" :alt="clan.name" class="h-12 w-12 rounded-xl border border-[#3d3530] object-cover" />
                    <div class="flex-1">
                        <Link :href="clanShow(clan.slug).url" class="font-semibold text-[#f5f0e8] hover:text-[#ff9438] transition-colors">{{ clan.name }}</Link>
                        <p class="text-xs text-[#8a7e72]">
                            {{ new Date(clan.pivot?.joined_at).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) }} – {{ new Date(clan.pivot?.left_at).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) }}
                        </p>
                    </div>
                    <span class="rounded-full border border-[#5c524944] bg-[#ffffff08] px-2.5 py-1 text-[11px] font-semibold text-[#8a7e72]">Left</span>
                </div>
            </div>
        </div>

        <!-- SCREENSHOTS -->
        <div v-if="activeTab === 'screenshots'" class="mx-auto flex max-w-2xl flex-col gap-5">
            <template v-if="profileUser.player_screenshots?.length">
                <div v-for="type in ['base_build', 'pvp_stats', 'general']" :key="type">
                    <div v-if="profileUser.player_screenshots.filter((s: any) => s.type === type).length" class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                        <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">{{ screenshotTypeLabel[type] }}</p>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            <div
                                v-for="shot in profileUser.player_screenshots.filter((s: any) => s.type === type)"
                                :key="shot.id"
                                class="cursor-zoom-in overflow-hidden rounded-xl border border-[#3d3530] transition hover:border-[#ff7b1a66]"
                                @click="lightboxSrc = shot.url"
                            >
                                <img :src="shot.url" :alt="shot.caption ?? type" class="aspect-video w-full object-cover" />
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <div v-else class="flex flex-col items-center gap-2 rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] py-16 text-center">
                <ImageIcon :size="32" class="text-[#524740]" />
                <p class="font-semibold text-[#f5f0e8]">No screenshots yet</p>
            </div>
        </div>
    </div>

    <!-- Lightbox -->
    <Teleport to="body">
        <div v-if="lightboxSrc" class="fixed inset-0 z-[300] flex items-center justify-center bg-black/85 p-4" @click="lightboxSrc = null">
            <img :src="lightboxSrc" class="max-h-[90vh] max-w-[90vw] rounded-xl object-contain" />
        </div>
    </Teleport>

    <!-- Report modal -->
    <RsModal title="Report User" :show="showReportModal" @close="showReportModal = false">
        <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Reason</label>
                <select v-model="reportForm.reason" class="rounded-xl border border-[#3d3530] bg-[#100e0c] px-3 py-2.5 text-sm text-[#f5f0e8] outline-none transition-colors focus:border-[#ff7b1a]">
                    <option value="">Select a reason...</option>
                    <option v-for="r in reportReasons" :key="r.value" :value="r.value">{{ r.label }}</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Notes (optional)</label>
                <textarea v-model="reportForm.notes" rows="3" placeholder="Describe the issue..." class="resize-none rounded-xl border border-[#3d3530] bg-[#100e0c] px-3 py-2.5 text-sm text-[#f5f0e8] placeholder-[#5c5249] outline-none transition-colors focus:border-[#ff7b1a]" />
            </div>
        </div>
        <template #footer>
            <RsButton variant="ghost" size="sm" @click="showReportModal = false">Cancel</RsButton>
            <RsButton variant="danger" size="sm" :loading="reportForm.processing" :disabled="!reportForm.reason" @click="submitReport">Submit Report</RsButton>
        </template>
    </RsModal>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
.font-mono-rs { font-family: 'JetBrains Mono', monospace; }
.text-gradient-fire {
    background: linear-gradient(120deg, #ff9438, #ff7b1a 60%, #d4520a);
    -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
}
</style>