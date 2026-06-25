<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import {
    MapPin, Users, Calendar, Shield, ShieldCheck, Flag,
    Music, ExternalLink, Image as ImageIcon, Settings,
    UserPlus, LogOut, Crown, Star, Send, Monitor, Gamepad2,
    Globe2,
} from '@lucide/vue'
import RsButton from '@/components/RsButton.vue'
import RsModal from '@/components/RsModal.vue'
import RsAvatar from '@/components/RsAvatar.vue'
import PostCard from '@/components/PostCard.vue'
import { join, leave, kick, role as changeRole, apply as applyToClan, recruitment } from '@/routes/clans'
import { post as reportClan } from '@/routes/report'
import { show as userShow } from '@/routes/users'
import { edit as clanEditRoute } from '@/routes/clans'

const props = defineProps<{
    clan: any
    myRole: string | null
    isMember: boolean
    isOwner: boolean
    hasPendingApplication: boolean
}>()

const page = usePage()
const auth = computed(() => (page.props.auth as any)?.user)

const activeTab = ref('overview')
const tabs = [
    { key: 'overview', label: 'Overview' },
    { key: 'feed',      label: 'Feed' },
    { key: 'members',   label: 'Members' },
]

const roleColors: Record<string, string> = {
    leader: '#ff7b1a', captain: '#d4b896', veteran: '#a8826a', soldier: '#8a7e72', recruit: '#5c5249',
}

const platformIcon: Record<string, any> = { pc: Monitor, xbox: Gamepad2, ps5: Gamepad2 }
const platformLabel: Record<string, string> = { pc: 'PC', xbox: 'Xbox', ps5: 'PS5' }
const regionLabel: Record<string, string> = { EU: 'Europe', US: 'United States', AS: 'Asia', OCE: 'Oceania', SA: 'South America' }

const canManageMembers = computed(() => ['leader', 'captain'].includes(props.myRole ?? ''))
const canManageClan = computed(() => props.myRole === 'leader')

// Apply modal
const showApplyModal = ref(false)
const applyForm = useForm({ message: '' })
function submitApply() {
    applyForm.post(applyToClan(props.clan.slug).url, {
        onSuccess: () => { showApplyModal.value = false; applyForm.reset() },
    })
}

// Leave clan
function leaveClan() {
    if (!confirm('Leave this clan?')) return
    router.delete(leave(props.clan.slug).url, { preserveScroll: true })
}

// Kick member
function kickMember(userId: number) {
    if (!confirm('Kick this member from the clan?')) return
    router.delete(kick({ clan: props.clan.slug, user: userId }).url, { preserveScroll: true })
}

// Change role
function setRole(userId: number, newRole: string) {
    router.patch(changeRole({ clan: props.clan.slug, user: userId }).url, { role: newRole }, { preserveScroll: true })
}

// Report modal
const showReportModal = ref(false)
const reportForm = useForm({ reason: '', notes: '' })
const reportReasons = [
    { value: 'inappropriate_content', label: 'Inappropriate Content' },
    { value: 'harassment',            label: 'Harassment' },
    { value: 'spam',                  label: 'Spam' },
    { value: 'other',                 label: 'Other' },
]
function submitReport() {
    reportForm.post(reportClan(props.clan.id).url, {
        onSuccess: () => { showReportModal.value = false; reportForm.reset() },
    })
}

// YouTube embed
const videoId = computed(() => {
    if (!props.clan.background_music) return null
    const m = props.clan.background_music.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w-]{11})/)
    return m ? m[1] : null
})
const musicMuted = ref(true)

const roleOptions = ['leader', 'captain', 'veteran', 'soldier', 'recruit']
</script>

<template>
    <Head :title="clan.name" />

    <div class="mx-auto max-w-6xl">
        <!-- Banner -->
        <div class="relative -mx-6 -mt-8 overflow-hidden lg:-mx-10">
            <div
                class="relative h-48 bg-[#1a1714] bg-cover bg-center sm:h-64 lg:h-72"
                :style="clan.background_url ? `background-image: url(${clan.background_url})` : ''"
            >
                <div class="absolute inset-0 bg-gradient-to-t from-[#100e0c] via-[#100e0c66] to-transparent" />
            </div>
        </div>

        <!-- Header -->
        <div class="relative -mt-16 px-1 pb-6 sm:-mt-20">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:gap-5">
                <img
                    :src="clan.avatar_url ?? '/images/default-clan-avatar.png'"
                    :alt="clan.name"
                    class="h-24 w-24 flex-shrink-0 rounded-2xl border-4 border-[#ff7b1a] object-cover shadow-2xl shadow-[#ff7b1a44] sm:h-28 sm:w-28"
                />

                <div class="flex-1 pb-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="font-display text-2xl font-bold text-[#f5f0e8] sm:text-3xl">{{ clan.name }}</h1>
                        <span
                            class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold capitalize"
                            :class="clan.status === 'active' ? 'border-[#22c55e44] bg-[#22c55e14] text-[#22c55e]' : 'border-[#ef444444] bg-[#ef444414] text-[#ef4444]'"
                        >{{ clan.status }}</span>
                    </div>
                    <p class="font-mono-rs text-xs text-[#8a7e72]">/{{ clan.slug }}</p>

                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#d4b896] sm:text-sm">
                        <span v-if="clan.region" class="flex items-center gap-1">
                            <Globe2 :size="13" /> {{ regionLabel[clan.region] ?? clan.region }}
                        </span>
                        <span class="flex items-center gap-1">
                            <Users :size="13" /> {{ clan.active_members?.length ?? 0 }} members
                        </span>
                        <span class="flex items-center gap-1">
                            <Calendar :size="13" /> Founded {{ new Date(clan.created_at).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) }}
                        </span>
                    </div>

                    <!-- Platforms -->
                    <div v-if="clan.platforms?.length" class="mt-2 flex flex-wrap gap-1.5">
                        <span
                            v-for="p in clan.platforms"
                            :key="p"
                            class="flex items-center gap-1 rounded-full bg-[#3d3530] px-2.5 py-0.5 text-[11px] font-medium text-[#d4b896]"
                        >
                            <component :is="platformIcon[p]" :size="11" /> {{ platformLabel[p] ?? p }}
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col items-stretch gap-2 sm:items-end">
                    <div class="flex gap-2">
                        <Link
                            v-if="canManageClan"
                            :href="clanEditRoute(clan.slug).url"
                            class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-[#3d3530] px-4 py-2.5 text-sm font-semibold text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]"
                        >
                            <Settings :size="15" /> Update Clan Profile
                        </Link>

                        <Link
                            v-if="canManageMembers"
                            :href="recruitment(clan.slug).url"
                            class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#ff9438] to-[#e8650a] px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#ff7b1a44]"
                        >
                            <UserPlus :size="15" /> Recruitment
                        </Link>

                        <button
                            v-if="!isMember && !hasPendingApplication && !isOwner"
                            class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#ff9438] to-[#e8650a] px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#ff7b1a44]"
                            @click="auth ? (showApplyModal = true) : router.visit('/login')"
                        >
                            <UserPlus :size="15" /> Apply to Join
                        </button>

                        <span
                            v-if="hasPendingApplication"
                            class="flex flex-1 items-center justify-center rounded-xl border border-[#3b82f644] bg-[#3b82f614] px-4 py-2.5 text-sm font-semibold text-[#3b82f6]"
                        >
                            Application Pending
                        </span>

                        <button
                            v-if="isMember && myRole !== 'leader'"
                            class="flex items-center justify-center rounded-xl border border-[#3d3530] p-2.5 text-[#8a7e72] transition hover:border-[#ef444466] hover:text-[#ef4444]"
                            title="Leave clan"
                            @click="leaveClan"
                        >
                            <LogOut :size="16" />
                        </button>

                        <button
                            v-if="!isOwner"
                            class="flex items-center justify-center rounded-xl border border-[#3d3530] p-2.5 text-[#8a7e72] transition hover:border-[#ef444466] hover:text-[#ef4444]"
                            title="Report clan"
                            @click="showReportModal = true"
                        >
                            <Flag :size="16" />
                        </button>
                    </div>

                    <!-- Discord link -->
                    <a
                        v-if="clan.discord"
                        :href="`https://discord.com/users/${clan.discord}`"
                        target="_blank"
                        class="flex items-center justify-center gap-1.5 rounded-lg border border-[#5865f244] bg-[#5865f20d] px-3 py-1.5 text-xs font-medium text-[#5865f2] transition hover:bg-[#5865f21f]"
                    >
                        Join Discord <ExternalLink :size="11" />
                    </a>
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
                    :class="activeTab === tab.key ? 'border-[#ff7b1a] text-[#ff9438]' : 'border-transparent text-[#8a7e72] hover:text-[#d4b896]'"
                    @click="activeTab = tab.key"
                >{{ tab.label }}</button>
            </div>
        </div>

        <!-- OVERVIEW -->
        <div v-if="activeTab === 'overview'" class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <div class="flex flex-col gap-5 lg:col-span-2">
                <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                    <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">About This Clan</p>
                    <p v-if="clan.description" class="text-sm leading-relaxed text-[#d4b896] whitespace-pre-wrap">{{ clan.description }}</p>
                    <p v-else class="text-sm italic text-[#5c5249]">No description yet.</p>
                </div>

                <div v-if="videoId" class="overflow-hidden rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a]">
                    <div class="flex items-center justify-between p-4 pb-0">
                        <span class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                            <Music :size="14" /> Clan Anthem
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

                <!-- Recent posts preview -->
                <div v-if="clan.posts?.length" class="flex flex-col gap-3">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Recent Posts</p>
                    <PostCard v-for="post in clan.posts.slice(0, 2)" :key="post.id" :post="post" :auth-user="auth" />
                    <button class="self-start text-xs font-semibold text-[#ff9438] hover:underline" @click="activeTab = 'feed'">
                        View all posts →
                    </button>
                </div>
            </div>

            <div class="flex flex-col gap-5">
                <!-- Leader card -->
                <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                    <p class="mb-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                        <Crown :size="13" /> Clan Leader
                    </p>
                    <Link :href="userShow(clan.owner.name).url" class="flex items-center gap-3 no-underline">
                        <RsAvatar :src="clan.owner.avatar_url" :alt="clan.owner.name" size="md" ring />
                        <div>
                            <p class="font-semibold text-[#f5f0e8] hover:text-[#ff9438] transition-colors">{{ clan.owner.name }}</p>
                            <p class="font-mono-rs text-xs text-[#8a7e72]">{{ clan.owner.ruststreet_uid }}</p>
                        </div>
                    </Link>
                </div>

                <!-- Top members preview -->
                <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                    <p class="mb-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                        <Users :size="13" /> Members
                    </p>
                    <div class="flex flex-col gap-2.5">
                        <Link
                            v-for="member in clan.active_members?.slice(0, 5)"
                            :key="member.id"
                            :href="userShow(member.user.name).url"
                            class="flex items-center gap-2.5 no-underline"
                        >
                            <RsAvatar :src="member.user.avatar_url" size="sm" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-[#f5f0e8] hover:text-[#ff9438] transition-colors">{{ member.user.name }}</p>
                            </div>
                            <span class="flex-shrink-0 text-[10px] font-semibold capitalize" :style="{ color: roleColors[member.role] }">{{ member.role }}</span>
                        </Link>
                    </div>
                    <button class="mt-3 text-xs font-semibold text-[#ff9438] hover:underline" @click="activeTab = 'members'">
                        View all members →
                    </button>
                </div>
            </div>
        </div>

        <!-- FEED -->
        <div v-if="activeTab === 'feed'" class="mx-auto flex max-w-2xl flex-col gap-3">
            <PostCard v-for="post in clan.posts" :key="post.id" :post="post" :auth-user="auth" />
            <div v-if="!clan.posts?.length" class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] py-16 text-center text-[#8a7e72]">
                No posts yet in this clan.
            </div>
        </div>

        <!-- MEMBERS -->
        <div v-if="activeTab === 'members'" class="mx-auto max-w-3xl">
            <div class="overflow-hidden rounded-2xl border border-[#3d3530]">
                <div
                    v-for="member in clan.active_members"
                    :key="member.id"
                    class="flex items-center gap-3 border-b border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-4 last:border-0"
                >
                    <Link :href="userShow(member.user.name).url" class="flex flex-1 items-center gap-3 no-underline">
                        <RsAvatar :src="member.user.avatar_url" :alt="member.user.name" size="md" />
                        <div class="min-w-0">
                            <p class="font-semibold text-[#f5f0e8] hover:text-[#ff9438] transition-colors">{{ member.user.name }}</p>
                            <p class="font-mono-rs text-xs text-[#8a7e72]">{{ member.user.ruststreet_uid }}</p>
                        </div>
                    </Link>

                    <!-- Role badge or selector -->
                    <select
                        v-if="canManageClan && member.role !== 'leader'"
                        :value="member.role"
                        class="rounded-lg border border-[#3d3530] bg-[#100e0c] px-2.5 py-1.5 text-xs font-medium text-[#d4b896] outline-none"
                        @change="setRole(member.user_id, ($event.target as HTMLSelectElement).value)"
                    >
                        <option v-for="r in roleOptions.filter(r => r !== 'leader')" :key="r" :value="r" class="capitalize">{{ r }}</option>
                    </select>
                    <span v-else class="rounded-full px-2.5 py-1 text-[11px] font-semibold capitalize" :style="{ color: roleColors[member.role], background: roleColors[member.role] + '14', border: `1px solid ${roleColors[member.role]}44` }">
                        {{ member.role }}
                    </span>

                    <button
                        v-if="canManageMembers && member.role !== 'leader'"
                        class="rounded-lg p-1.5 text-[#8a7e72] transition hover:bg-[#ef444422] hover:text-[#ef4444]"
                        title="Kick member"
                        @click="kickMember(member.user_id)"
                    >
                        <LogOut :size="15" />
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Apply modal -->
    <RsModal title="Apply to Join" :show="showApplyModal" @close="showApplyModal = false">
        <p class="mb-4 text-sm text-[#d4b896]">Send a message to the clan leaders explaining why you'd be a great fit.</p>
        <textarea
            v-model="applyForm.message"
            rows="4"
            placeholder="Tell them about your playstyle, experience, hours..."
            class="w-full resize-none rounded-xl border border-[#3d3530] bg-[#100e0c] p-3 text-sm text-[#f5f0e8] placeholder-[#5c5249] outline-none transition-colors focus:border-[#ff7b1a]"
        />
        <template #footer>
            <RsButton variant="ghost" size="sm" @click="showApplyModal = false">Cancel</RsButton>
            <RsButton variant="primary" size="sm" :loading="applyForm.processing" @click="submitApply">
                <Send :size="14" /> Submit Application
            </RsButton>
        </template>
    </RsModal>

    <!-- Report modal -->
    <RsModal title="Report Clan" :show="showReportModal" @close="showReportModal = false">
        <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Reason</label>
                <select v-model="reportForm.reason" class="rounded-xl border border-[#3d3530] bg-[#100e0c] px-3 py-2.5 text-sm text-[#f5f0e8] outline-none focus:border-[#ff7b1a]">
                    <option value="">Select a reason...</option>
                    <option v-for="r in reportReasons" :key="r.value" :value="r.value">{{ r.label }}</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Notes (optional)</label>
                <textarea v-model="reportForm.notes" rows="3" class="resize-none rounded-xl border border-[#3d3530] bg-[#100e0c] px-3 py-2.5 text-sm text-[#f5f0e8] outline-none focus:border-[#ff7b1a]" />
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
</style>