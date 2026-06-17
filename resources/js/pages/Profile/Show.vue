<script setup lang="ts">
import { ref, computed } from 'vue'
import { router, useForm, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import AppLayout from '@/Layouts/AppLayout.vue'
import SkillStars from '@/Components/SkillStars.vue'
import PostCard from '@/Components/PostCard.vue'
import { COUNTRY_MAP } from '@/constants/countries'

const props = defineProps<{
    profileUser: any
    isFollowing: boolean
    isOwnProfile: boolean
}>()

const page = usePage()
const auth = computed(() => (page.props.auth as any)?.user)

const activeTab = ref('overview')
const tabs = [
    { key: 'overview',     label: 'Overview' },
    { key: 'feed',         label: 'Feed' },
    { key: 'stats',        label: 'Stats' },
    { key: 'clans',        label: 'Clans' },
    { key: 'screenshots',  label: 'Screenshots' },
]

// ── Follow toggle ─────────────────────────────────────────
const following = ref(props.isFollowing)

function toggleFollow() {
    if (following.value) {
        router.delete(route('users.unfollow', { user: props.profileUser.id }), {
            preserveScroll: true,
            onSuccess: () => { following.value = false },
        })
    } else {
        router.post(route('users.follow', { user: props.profileUser.id }), {}, {
            preserveScroll: true,
            onSuccess: () => { following.value = true },
        })
    }
}

// ── Report ────────────────────────────────────────────────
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
    reportForm.post(route('report.user', { user: props.profileUser.id }), {
        onSuccess: () => {
            showReportModal.value = false
            reportForm.reset()
        },
    })
}

// ── Helpers ───────────────────────────────────────────────
const countryName = computed(() => {
    const loc = props.profileUser.profile?.location
    return loc ? (COUNTRY_MAP[loc as keyof typeof COUNTRY_MAP] ?? loc) : null
})

const countryFlag = computed(() => {
    const loc = props.profileUser.profile?.location
    if (!loc) return null
    return loc.toUpperCase().replace(/./g, (c: string) =>
        String.fromCodePoint(127397 + c.charCodeAt(0))
    )
})

const hoursLabel: Record<string, string> = {
    under_100:   'Under 100 hrs',
    '100_500':   '100–500 hrs',
    '500_1000':  '500–1,000 hrs',
    '1000_2000': '1,000–2,000 hrs',
    '2000_5000': '2,000–5,000 hrs',
    '5000_plus': '5,000+ hrs',
}

const groupLabel: Record<string, string> = {
    solo:  'Solo', duo: 'Duo', trio: 'Trio',
    quad:  'Quad', group: 'Group (5–15)', zerg: 'Zerg (16–40+)',
}

const skillColumns = [
    { key: 'skill_raider',             label: 'Raider' },
    { key: 'skill_pvp',                label: 'PVP' },
    { key: 'skill_node_farmer',        label: 'Node Farmer' },
    { key: 'skill_tea_farmer',         label: 'Tea Farmer' },
    { key: 'skill_fish_farmer',        label: 'Fish Farmer' },
    { key: 'skill_monument_knowledge', label: 'Monument Knowledge' },
    { key: 'skill_components_farmer',  label: 'Components Farmer' },
    { key: 'skill_electrician',        label: 'Electrician' },
    { key: 'skill_base_build',         label: 'Base Builder' },
]

const roleColors: Record<string, string> = {
    leader:  '#e8750a',
    captain: '#c4a882',
    veteran: '#9c7a5a',
    soldier: '#6b6055',
    recruit: '#4a4540',
}

const screenshotTypeLabel: Record<string, string> = {
    base_build: 'Base Build',
    pvp_stats:  'PVP Stats',
    general:    'General',
}

// Lightbox
const lightboxSrc = ref<string | null>(null)
</script>

<template>
    <AppLayout>
        <!-- ── Background ───────────────────────────────── -->
        <div class="profile-page">
            <div
                class="profile-bg"
                :style="{ backgroundImage: `url(${profileUser.background_url})` }"
            >
                <div class="profile-bg-overlay" />
            </div>

            <!-- ── Header ───────────────────────────────── -->
            <div class="profile-header">
                <div class="profile-header-inner">
                    <!-- Avatar -->
                    <div class="profile-avatar-wrap">
                        <img
                            :src="profileUser.avatar_url"
                            :alt="profileUser.name"
                            class="profile-avatar"
                        />
                    </div>

                    <!-- Identity -->
                    <div class="profile-identity">
                        <div class="profile-name-row">
                            <h1 class="profile-name">{{ profileUser.name }}</h1>
                            <span v-if="profileUser.profile?.game_tag" class="profile-gametag">
                                {{ profileUser.profile.game_tag }}
                            </span>
                        </div>

                        <div class="profile-meta-row">
                            <span v-if="countryName" class="meta-item">
                                {{ countryFlag }} {{ countryName }}
                            </span>
                            <span v-if="profileUser.player_stat?.hours_played" class="meta-item">
                                🕐 {{ hoursLabel[profileUser.player_stat.hours_played] ?? profileUser.player_stat.hours_played }}
                            </span>
                            <span class="meta-item">
                                📅 Member since {{ new Date(profileUser.created_at).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) }}
                            </span>
                        </div>

                        <!-- Role tags -->
                        <div v-if="profileUser.profile?.roles?.length" class="profile-roles">
                            <span
                                v-for="role in profileUser.profile.roles"
                                :key="role"
                                class="role-tag"
                            >
                                {{ role }}
                            </span>
                        </div>

                        <!-- Social links -->
                        <div class="profile-socials">
                            
                                v-if="profileUser.profile?.discord"
                                :href="`https://discord.com/users/${profileUser.profile.discord}`"
                                target="_blank"
                                class="social-link discord"
                                title="Discord"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057c.002.022.015.04.032.05a19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028 14.09 14.09 0 0 0 1.226-1.994.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03z"/></svg>
                                Discord
                            </a>
                            
                                v-if="profileUser.profile?.youtube"
                                :href="profileUser.profile.youtube"
                                target="_blank"
                                class="social-link youtube"
                                title="YouTube"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                YouTube
                            </a>
                            
                                v-if="profileUser.profile?.steam"
                                :href="profileUser.profile.steam"
                                target="_blank"
                                class="social-link steam"
                                title="Steam"
                            >
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M11.979 0C5.678 0 .511 4.86.022 11.037l6.432 2.658c.545-.371 1.203-.59 1.912-.59.063 0 .125.004.188.006l2.861-4.142V8.91c0-2.495 2.028-4.524 4.524-4.524 2.494 0 4.524 2.031 4.524 4.527s-2.03 4.525-4.524 4.525h-.105l-4.076 2.911c0 .052.004.105.004.159 0 1.875-1.515 3.396-3.39 3.396-1.635 0-3.016-1.173-3.331-2.718L.436 15.27C1.862 20.307 6.486 24 11.979 24c6.627 0 11.999-5.373 11.999-12S18.605 0 11.979 0z"/></svg>
                                Steam
                            </a>
                        </div>
                    </div>

                    <!-- Stats + Actions -->
                    <div class="profile-right">
                        <!-- Stats -->
                        <div class="profile-stats">
                            <div class="stat-block">
                                <span class="stat-val">{{ profileUser.profile?.total_followers ?? 0 }}</span>
                                <span class="stat-label">Followers</span>
                            </div>
                            <div class="stat-block">
                                <span class="stat-val">{{ profileUser.profile?.total_following ?? 0 }}</span>
                                <span class="stat-label">Following</span>
                            </div>
                            <div class="stat-block">
                                <span class="stat-val">{{ profileUser.profile?.total_posts ?? 0 }}</span>
                                <span class="stat-label">Posts</span>
                            </div>
                            <div class="stat-block">
                                <span class="stat-val">{{ profileUser.clans?.length ?? 0 }}</span>
                                <span class="stat-label">Clans</span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="profile-actions">
                            <template v-if="isOwnProfile">
                                <a :href="route('profile.edit')" class="btn-primary">
                                    ✎ Edit Profile
                                </a>
                            </template>
                            <template v-else>
                                <button
                                    class="btn-primary"
                                    :class="{ 'btn-following': following }"
                                    @click="toggleFollow"
                                >
                                    {{ following ? '✓ Following' : '+ Follow' }}
                                </button>
                                <button
                                    class="btn-ghost"
                                    @click="showReportModal = true"
                                    title="Report user"
                                >
                                    ⚑ Report
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Tabs ──────────────────────────────────── -->
            <div class="profile-tabs-wrap">
                <div class="profile-tabs">
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        class="tab-btn"
                        :class="{ active: activeTab === tab.key }"
                        @click="activeTab = tab.key"
                    >
                        {{ tab.label }}
                    </button>
                </div>
            </div>

            <!-- ── Tab Content ───────────────────────────── -->
            <div class="profile-content">

                <!-- OVERVIEW -->
                <div v-if="activeTab === 'overview'" class="tab-grid">
                    <div class="tab-main">

                        <!-- About -->
                        <div class="profile-card">
                            <p class="card-title">About Me</p>
                            <p v-if="profileUser.bio" class="about-bio">{{ profileUser.bio }}</p>
                            <p v-else class="about-empty">No bio yet.</p>
                        </div>

                        <!-- Current Clan -->
                        <div v-if="profileUser.active_clans?.length" class="profile-card">
                            <p class="card-title">Current Clan</p>
                            <div
                                v-for="clan in profileUser.active_clans"
                                :key="clan.id"
                                class="clan-mini"
                            >
                                <img
                                    :src="clan.avatar_url ?? '/images/default-clan-avatar.png'"
                                    :alt="clan.name"
                                    class="clan-mini-avatar"
                                />
                                <div class="clan-mini-info">
                                    <a :href="route('clans.show', { clan: clan.slug })" class="clan-mini-name">
                                        {{ clan.name }}
                                    </a>
                                    <span
                                        class="clan-mini-role"
                                        :style="{ color: roleColors[clan.pivot?.role] ?? '#6b6055' }"
                                    >
                                        {{ clan.pivot?.role ? clan.pivot.role.charAt(0).toUpperCase() + clan.pivot.role.slice(1) : 'Member' }}
                                    </span>
                                </div>
                                <a :href="route('clans.show', { clan: clan.slug })" class="btn-ghost-sm">
                                    View Clan
                                </a>
                            </div>
                        </div>

                        <!-- Background Music -->
                        <div v-if="profileUser.background_music" class="profile-card">
                            <p class="card-title">Background Music</p>
                            <div class="music-info">
                                <span class="music-icon">🎵</span>
                                
                                    :href="profileUser.background_music"
                                    target="_blank"
                                    class="music-link"
                                >
                                    {{ profileUser.background_music }}
                                </a>
                            </div>
                        </div>

                        <!-- Recent Posts preview -->
                        <div v-if="profileUser.posts?.length" class="profile-card">
                            <p class="card-title">Recent Posts</p>
                            <PostCard
                                v-for="post in profileUser.posts.slice(0, 2)"
                                :key="post.id"
                                :post="post"
                                :auth-user="auth"
                            />
                            <button class="view-all-btn" @click="activeTab = 'feed'">
                                View all posts →
                            </button>
                        </div>
                    </div>

                    <!-- Right: Top Skills preview -->
                    <div class="tab-sidebar">
                        <div class="profile-card">
                            <p class="card-title">Top Skills</p>
                            <div
                                v-for="skill in skillColumns.filter(s => profileUser.player_stat?.[s.key])"
                                :key="skill.key"
                                class="skill-row"
                            >
                                <span class="skill-label">{{ skill.label }}</span>
                                <SkillStars :value="profileUser.player_stat[skill.key]" />
                            </div>
                            <p v-if="!profileUser.player_stat" class="about-empty">No skills set yet.</p>
                            <button class="view-all-btn" @click="activeTab = 'stats'">
                                View full stats →
                            </button>
                        </div>

                        <!-- Servers -->
                        <div v-if="profileUser.player_servers?.length" class="profile-card">
                            <p class="card-title">Servers Playing</p>
                            <div
                                v-for="server in profileUser.player_servers"
                                :key="server.id"
                                class="server-row"
                            >
                                <span class="server-region-badge">{{ server.region }}</span>
                                <span class="server-name">{{ server.server_name }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FEED TAB -->
                <div v-if="activeTab === 'feed'" class="tab-single">
                    <div v-if="profileUser.posts?.length" class="feed-list">
                        <PostCard
                            v-for="post in profileUser.posts"
                            :key="post.id"
                            :post="post"
                            :auth-user="auth"
                        />
                    </div>
                    <div v-else class="empty-state">
                        <p class="empty-icon">📭</p>
                        <p>No posts yet.</p>
                    </div>
                </div>

                <!-- STATS TAB -->
                <div v-if="activeTab === 'stats'" class="tab-grid">
                    <div class="tab-main">
                        <div class="profile-card">
                            <p class="card-title">Player Info</p>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <span class="stat-item-label">Hours Played</span>
                                    <span class="stat-item-val">
                                        {{ profileUser.player_stat?.hours_played
                                            ? hoursLabel[profileUser.player_stat.hours_played]
                                            : '—' }}
                                    </span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-item-label">Group Preference</span>
                                    <span class="stat-item-val">
                                        {{ profileUser.player_stat?.group_preference
                                            ? groupLabel[profileUser.player_stat.group_preference]
                                            : '—' }}
                                    </span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-item-label">Favorite Weapon</span>
                                    <span class="stat-item-val">
                                        {{ profileUser.player_stat?.favorite_weapon ?? '—' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="profile-card">
                            <p class="card-title">Skill Ratings</p>
                            <div class="skills-full">
                                <div
                                    v-for="skill in skillColumns"
                                    :key="skill.key"
                                    class="skill-full-row"
                                >
                                    <span class="skill-full-label">{{ skill.label }}</span>
                                    <SkillStars
                                        :value="profileUser.player_stat?.[skill.key] ?? 0"
                                        :show-empty="true"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-sidebar">
                        <div class="profile-card">
                            <p class="card-title">Servers Playing</p>
                            <template v-if="profileUser.player_servers?.length">
                                <div
                                    v-for="server in profileUser.player_servers"
                                    :key="server.id"
                                    class="server-row"
                                >
                                    <span class="server-region-badge">{{ server.region }}</span>
                                    <span class="server-name">{{ server.server_name }}</span>
                                </div>
                            </template>
                            <p v-else class="about-empty">No servers listed.</p>
                        </div>
                    </div>
                </div>

                <!-- CLANS TAB -->
                <div v-if="activeTab === 'clans'" class="tab-single">
                    <div class="profile-card">
                        <p class="card-title">Active Clans</p>
                        <template v-if="profileUser.active_clans?.length">
                            <div
                                v-for="clan in profileUser.active_clans"
                                :key="clan.id"
                                class="clan-history-row"
                            >
                                <img
                                    :src="clan.avatar_url ?? '/images/default-clan-avatar.png'"
                                    :alt="clan.name"
                                    class="clan-hist-avatar"
                                />
                                <div class="clan-hist-info">
                                    <a :href="route('clans.show', { clan: clan.slug })" class="clan-hist-name">
                                        {{ clan.name }}
                                    </a>
                                    <span class="clan-hist-meta">
                                        <span
                                            class="clan-mini-role"
                                            :style="{ color: roleColors[clan.pivot?.role] ?? '#6b6055' }"
                                        >
                                            {{ clan.pivot?.role ? clan.pivot.role.charAt(0).toUpperCase() + clan.pivot.role.slice(1) : 'Member' }}
                                        </span>
                                        · Joined {{ new Date(clan.pivot?.joined_at).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) }}
                                    </span>
                                </div>
                                <span class="clan-hist-status active">Active</span>
                            </div>
                        </template>
                        <p v-else class="about-empty">Not in any clan.</p>
                    </div>

                    <div class="profile-card" v-if="profileUser.past_clans?.length">
                        <p class="card-title">Past Clans</p>
                        <div
                            v-for="clan in profileUser.past_clans"
                            :key="clan.id"
                            class="clan-history-row past"
                        >
                            <img
                                :src="clan.avatar_url ?? '/images/default-clan-avatar.png'"
                                :alt="clan.name"
                                class="clan-hist-avatar"
                            />
                            <div class="clan-hist-info">
                                <a :href="route('clans.show', { clan: clan.slug })" class="clan-hist-name">
                                    {{ clan.name }}
                                </a>
                                <span class="clan-hist-meta">
                                    {{ new Date(clan.pivot?.joined_at).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) }}
                                    –
                                    {{ new Date(clan.pivot?.left_at).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) }}
                                </span>
                            </div>
                            <span class="clan-hist-status past">Left</span>
                        </div>
                    </div>
                </div>

                <!-- SCREENSHOTS TAB -->
                <div v-if="activeTab === 'screenshots'" class="tab-single">
                    <template v-if="profileUser.player_screenshots?.length">
                        <div
                            v-for="type in ['base_build', 'pvp_stats', 'general']"
                            :key="type"
                        >
                            <div
                                v-if="profileUser.player_screenshots.filter((s: any) => s.type === type).length"
                                class="profile-card"
                            >
                                <p class="card-title">{{ screenshotTypeLabel[type] }}</p>
                                <div class="screenshot-grid">
                                    <div
                                        v-for="shot in profileUser.player_screenshots.filter((s: any) => s.type === type)"
                                        :key="shot.id"
                                        class="screenshot-item"
                                        @click="lightboxSrc = shot.url"
                                    >
                                        <img :src="shot.url" :alt="shot.caption ?? type" class="screenshot-img" />
                                        <p v-if="shot.caption" class="screenshot-caption">{{ shot.caption }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div v-else class="empty-state">
                        <p class="empty-icon">🖼</p>
                        <p>No screenshots uploaded yet.</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- ── Lightbox ───────────────────────────────────── -->
        <div v-if="lightboxSrc" class="lightbox" @click="lightboxSrc = null">
            <img :src="lightboxSrc" class="lightbox-img" />
        </div>

        <!-- ── Report Modal ───────────────────────────────── -->
        <div v-if="showReportModal" class="modal-overlay" @click.self="showReportModal = false">
            <div class="modal">
                <div class="modal-header">
                    <p class="modal-title">Report User</p>
                    <button class="modal-close" @click="showReportModal = false">✕</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Reason</label>
                        <select v-model="reportForm.reason" class="form-select">
                            <option value="">Select a reason...</option>
                            <option
                                v-for="r in reportReasons"
                                :key="r.value"
                                :value="r.value"
                            >{{ r.label }}</option>
                        </select>
                        <p v-if="reportForm.errors.reason" class="form-error">{{ reportForm.errors.reason }}</p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Additional Notes (optional)</label>
                        <textarea
                            v-model="reportForm.notes"
                            class="form-textarea"
                            rows="3"
                            placeholder="Describe the issue..."
                        />
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn-ghost" @click="showReportModal = false">Cancel</button>
                    <button
                        class="btn-danger"
                        :disabled="!reportForm.reason || reportForm.processing"
                        @click="submitReport"
                    >
                        Submit Report
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
/* ── Page ─────────────────────────────────────────────── */
.profile-page { min-height: 100vh; }

/* ── Background ───────────────────────────────────────── */
.profile-bg {
    position: relative;
    height: 280px;
    background-size: cover;
    background-position: center;
    background-color: #2a2520;
    margin: -24px -24px 0;
}
.profile-bg-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, #1a171400 40%, #1a1714ee 100%);
}

/* ── Header ───────────────────────────────────────────── */
.profile-header {
    position: relative;
    z-index: 1;
    margin-top: -100px;
    padding: 0 0 0;
}
.profile-header-inner {
    display: flex;
    align-items: flex-end;
    gap: 20px;
    flex-wrap: wrap;
}
.profile-avatar-wrap {
    flex-shrink: 0;
    position: relative;
}
.profile-avatar {
    width: 110px; height: 110px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #e8750a;
    box-shadow: 0 4px 24px #0008;
}
.profile-identity { flex: 1; min-width: 200px; }
.profile-name-row {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}
.profile-name {
    font-family: 'Oswald', sans-serif;
    font-size: 28px;
    font-weight: 600;
    color: #f0ebe3;
    line-height: 1.2;
}
.profile-gametag {
    font-size: 12px;
    font-weight: 500;
    padding: 3px 10px;
    border-radius: 12px;
    background: #e8750a22;
    border: 1px solid #e8750a55;
    color: #e8750a;
    font-family: 'JetBrains Mono', monospace;
}
.profile-meta-row {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-top: 6px;
}
.meta-item { font-size: 13px; color: #c4a882; }

.profile-roles {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 8px;
}
.role-tag {
    font-size: 11px;
    padding: 3px 10px;
    border-radius: 12px;
    background: #3d3530;
    border: 1px solid #4d4540;
    color: #c4a882;
    font-weight: 500;
    text-transform: capitalize;
}

.profile-socials {
    display: flex;
    gap: 8px;
    margin-top: 10px;
    flex-wrap: wrap;
}
.social-link {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    padding: 5px 12px;
    border-radius: 6px;
    border: 1px solid #3d3530;
    text-decoration: none;
    transition: all 0.15s;
    font-weight: 500;
}
.social-link.discord { color: #5865f2; border-color: #5865f244; }
.social-link.discord:hover { background: #5865f211; border-color: #5865f2; }
.social-link.youtube { color: #ff0000; border-color: #ff000044; }
.social-link.youtube:hover { background: #ff000011; border-color: #ff0000; }
.social-link.steam { color: #c6d4df; border-color: #c6d4df44; }
.social-link.steam:hover { background: #c6d4df11; border-color: #c6d4df; }

/* Stats + Actions */
.profile-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 12px;
}
.profile-stats {
    display: flex;
    gap: 24px;
}
.stat-block { text-align: center; }
.stat-val {
    display: block;
    font-family: 'JetBrains Mono', monospace;
    font-size: 20px;
    font-weight: 600;
    color: #e8750a;
    line-height: 1;
}
.stat-label {
    display: block;
    font-size: 11px;
    color: #6b6055;
    margin-top: 4px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.profile-actions { display: flex; gap: 8px; }
.btn-primary {
    padding: 8px 20px;
    background: #e8750a;
    border: none;
    border-radius: 8px;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.2s;
    font-family: 'Inter', sans-serif;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-primary:hover { background: #cf6608; }
.btn-primary.btn-following {
    background: #2a2520;
    border: 1px solid #e8750a;
    color: #e8750a;
}
.btn-primary.btn-following:hover { background: #e8750a22; }
.btn-ghost {
    padding: 8px 16px;
    background: none;
    border: 1px solid #3d3530;
    border-radius: 8px;
    color: #c4a882;
    font-size: 13px;
    cursor: pointer;
    font-family: 'Inter', sans-serif;
    transition: all 0.15s;
}
.btn-ghost:hover { border-color: #c4a882; color: #f0ebe3; }
.btn-ghost-sm {
    padding: 5px 12px;
    background: none;
    border: 1px solid #3d3530;
    border-radius: 6px;
    color: #c4a882;
    font-size: 12px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.15s;
    flex-shrink: 0;
}
.btn-ghost-sm:hover { border-color: #e8750a; color: #e8750a; }

/* ── Tabs ─────────────────────────────────────────────── */
.profile-tabs-wrap {
    border-bottom: 1px solid #3d3530;
    margin: 24px -24px 0;
    padding: 0 24px;
}
.profile-tabs { display: flex; gap: 4px; }
.tab-btn {
    padding: 10px 18px;
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    color: #6b6055;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    font-family: 'Inter', sans-serif;
    transition: all 0.15s;
    margin-bottom: -1px;
}
.tab-btn:hover { color: #c4a882; }
.tab-btn.active { color: #e8750a; border-bottom-color: #e8750a; }

/* ── Content ──────────────────────────────────────────── */
.profile-content { padding-top: 24px; }
.tab-grid {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 20px;
    align-items: start;
}
.tab-main, .tab-sidebar { display: flex; flex-direction: column; gap: 16px; }
.tab-single { display: flex; flex-direction: column; gap: 16px; max-width: 720px; }

/* ── Cards ────────────────────────────────────────────── */
.profile-card {
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 12px;
    padding: 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.card-title {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #6b6055;
    padding-bottom: 10px;
    border-bottom: 1px solid #3d3530;
}
.about-bio  { font-size: 14px; color: #c4a882; line-height: 1.7; }
.about-empty { font-size: 13px; color: #6b6055; font-style: italic; }
.view-all-btn {
    background: none;
    border: none;
    color: #e8750a;
    font-size: 13px;
    cursor: pointer;
    text-align: left;
    padding: 0;
    font-family: 'Inter', sans-serif;
    transition: color 0.15s;
}
.view-all-btn:hover { color: #cf6608; }

/* Clan mini */
.clan-mini {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 0;
}
.clan-mini-avatar {
    width: 40px; height: 40px;
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid #3d3530;
}
.clan-mini-info { flex: 1; }
.clan-mini-name {
    font-size: 14px;
    font-weight: 600;
    color: #f0ebe3;
    text-decoration: none;
    display: block;
}
.clan-mini-name:hover { color: #e8750a; }
.clan-mini-role { font-size: 12px; font-weight: 500; text-transform: capitalize; }

/* Music */
.music-info { display: flex; align-items: center; gap: 10px; }
.music-icon { font-size: 20px; }
.music-link {
    font-size: 13px;
    color: #e8750a;
    text-decoration: none;
    word-break: break-all;
}
.music-link:hover { text-decoration: underline; }

/* Skills */
.skill-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px solid #3d353044;
}
.skill-row:last-child { border-bottom: none; }
.skill-label { font-size: 13px; color: #c4a882; }

.skills-full { display: flex; flex-direction: column; gap: 4px; }
.skill-full-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #3d353044;
}
.skill-full-row:last-child { border-bottom: none; }
.skill-full-label { font-size: 13px; color: #c4a882; min-width: 160px; }

/* Stats grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 12px;
}
.stat-item {
    background: #1a1714;
    border: 1px solid #3d3530;
    border-radius: 8px;
    padding: 12px;
}
.stat-item-label {
    display: block;
    font-size: 11px;
    color: #6b6055;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 6px;
}
.stat-item-val {
    display: block;
    font-size: 15px;
    font-weight: 600;
    color: #f0ebe3;
    font-family: 'JetBrains Mono', monospace;
}

/* Server */
.server-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 7px 0;
    border-bottom: 1px solid #3d353044;
}
.server-row:last-child { border-bottom: none; }
.server-region-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 4px;
    background: #e8750a22;
    border: 1px solid #e8750a44;
    color: #e8750a;
    font-family: 'JetBrains Mono', monospace;
    flex-shrink: 0;
}
.server-name { font-size: 13px; color: #c4a882; }

/* Clan history */
.clan-history-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #3d353044;
}
.clan-history-row:last-child { border-bottom: none; }
.clan-history-row.past { opacity: 0.6; }
.clan-hist-avatar {
    width: 44px; height: 44px;
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid #3d3530;
    flex-shrink: 0;
}
.clan-hist-info { flex: 1; }
.clan-hist-name {
    font-size: 14px;
    font-weight: 600;
    color: #f0ebe3;
    text-decoration: none;
    display: block;
}
.clan-hist-name:hover { color: #e8750a; }
.clan-hist-meta { font-size: 12px; color: #6b6055; margin-top: 2px; display: block; }
.clan-hist-status {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 12px;
    flex-shrink: 0;
}
.clan-hist-status.active { background: #4caf5022; color: #4caf50; border: 1px solid #4caf5044; }
.clan-hist-status.past   { background: #6b605522; color: #6b6055; border: 1px solid #6b605544; }

/* Screenshots */
.screenshot-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 12px;
}
.screenshot-item {
    cursor: pointer;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid #3d3530;
    transition: border-color 0.2s, transform 0.2s;
}
.screenshot-item:hover { border-color: #e8750a; transform: scale(1.02); }
.screenshot-img { width: 100%; height: 140px; object-fit: cover; display: block; }
.screenshot-caption {
    padding: 6px 10px;
    font-size: 12px;
    color: #6b6055;
    background: #1a1714;
}

/* Feed list */
.feed-list { display: flex; flex-direction: column; gap: 12px; }

/* Empty state */
.empty-state {
    text-align: center;
    padding: 48px;
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 12px;
    color: #6b6055;
    font-size: 14px;
}
.empty-icon { font-size: 36px; margin-bottom: 10px; }

/* ── Lightbox ─────────────────────────────────────────── */
.lightbox {
    position: fixed;
    inset: 0;
    background: #000000cc;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    cursor: zoom-out;
}
.lightbox-img {
    max-width: 90vw;
    max-height: 90vh;
    border-radius: 8px;
    object-fit: contain;
}

/* ── Modal ────────────────────────────────────────────── */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: #000000aa;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}
.modal {
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 12px;
    width: 100%;
    max-width: 440px;
    overflow: hidden;
}
.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    border-bottom: 1px solid #3d3530;
}
.modal-title { font-size: 15px; font-weight: 600; color: #f0ebe3; }
.modal-close {
    background: none;
    border: none;
    color: #6b6055;
    cursor: pointer;
    font-size: 16px;
    padding: 4px;
    border-radius: 4px;
    transition: color 0.15s;
}
.modal-close:hover { color: #f0ebe3; }
.modal-body { padding: 20px; display: flex; flex-direction: column; gap: 16px; }
.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 16px 20px;
    border-top: 1px solid #3d3530;
}

.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-label { font-size: 12px; font-weight: 500; color: #c4a882; text-transform: uppercase; letter-spacing: 0.05em; }
.form-select, .form-textarea {
    background: #1a1714;
    border: 1px solid #3d3530;
    border-radius: 8px;
    padding: 10px 12px;
    color: #f0ebe3;
    font-size: 14px;
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: border-color 0.2s;
    width: 100%;
}
.form-select:focus, .form-textarea:focus { border-color: #e8750a44; }
.form-select option { background: #2a2520; }
.form-textarea { resize: vertical; }
.form-error { font-size: 12px; color: #e05555; }

.btn-danger {
    padding: 8px 20px;
    background: #e05555;
    border: none;
    border-radius: 8px;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    font-family: 'Inter', sans-serif;
    transition: background 0.2s;
}
.btn-danger:hover:not(:disabled) { background: #c44; }
.btn-danger:disabled { opacity: 0.5; cursor: not-allowed; }
</style>