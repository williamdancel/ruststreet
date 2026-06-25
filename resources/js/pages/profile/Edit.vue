<script setup lang="ts">
import { ref, computed,  } from 'vue'
import { Head, useForm, router } from '@inertiajs/vue3'
import {
    User as UserIcon, BarChart3, Image as ImageIcon, Upload,
    Plus, X, Trash2, Save, Music, Tag,
} from '@lucide/vue'
import RsButton from '@/components/RsButton.vue'
import StarRatingInput from '@/components/StarRatingInput.vue'
import {
    HOURS_PLAYED_OPTIONS, GROUP_PREFERENCE_OPTIONS, REGION_OPTIONS,
    ROLE_TAGS, SKILL_DEFS, FAVORITE_WEAPON_OPTIONS, FAVORITE_MONUMENT_OPTIONS, COUNTRIES,
} from '@/constants/rust-options'
import { update as updateProfile, avatar as avatarRoute, backgroundImage as bgImageRoute, backgroundMusic as bgMusicRoute } from '@/routes/profile'
import { update as updateStats } from '@/routes/player-stats'
import { sync as syncServersRoute } from '@/routes/player-stats/servers'
import { store as storeScreenshotRoute, destroy as destroyScreenshotRoute } from '@/routes/player-stats/screenshots'

const props = defineProps<{ user: any }>()

const activeTab = ref('basic')
const tabs = [
    { key: 'basic', label: 'Basic Info', icon: UserIcon },
    { key: 'stats', label: 'Stats',      icon: BarChart3 },
    { key: 'media', label: 'Media',      icon: ImageIcon },
]

// ── Basic Info Form ──────────────────────────────────────
const basicForm = useForm({
    name:          props.user.name ?? '',
    bio:           props.user.bio ?? '',
    display_name:  props.user.profile?.display_name ?? '',
    location:      props.user.profile?.location ?? '',
    game_tag:      props.user.profile?.game_tag ?? '',
    roles:         props.user.profile?.roles ?? [] as string[],
    discord:       props.user.profile?.discord ?? '',
    youtube:       props.user.profile?.youtube ?? '',
    steam:         props.user.profile?.steam ?? '',
})

function toggleRole(role: string) {
    const idx = basicForm.roles.indexOf(role)
    if (idx >= 0) basicForm.roles.splice(idx, 1)
    else basicForm.roles.push(role)
}

function submitBasic() {
    basicForm.patch(updateProfile().url, { preserveScroll: true })
}

// ── Stats Form ────────────────────────────────────────────
const stat = props.user.player_stat ?? {}
const statsForm = useForm({
    hours_played:      stat.hours_played ?? '',
    group_preference:  stat.group_preference ?? '',
    favorite_weapon:   stat.favorite_weapon ?? '',
    favorite_monument: stat.favorite_monument ?? '',
    ...Object.fromEntries(SKILL_DEFS.map(s => [s.key, stat[s.key] ?? null])),
})

function submitStats() {
    statsForm.patch(updateStats().url, { preserveScroll: true })
}

// ── Servers ───────────────────────────────────────────────
interface ServerEntry {
    server_name: string
    region: string
}

const servers = ref<ServerEntry[]>(
    props.user.player_servers?.length
        ? props.user.player_servers.map((s: any) => ({ server_name: s.server_name, region: s.region }))
        : [{ server_name: '', region: '' }]
)
const serversForm = useForm({ servers: [] as ServerEntry[] })

function addServerRow() {
    if (servers.value.length >= 10) return
    servers.value.push({ server_name: '', region: '' })
}

function removeServerRow(i: number) {
    servers.value.splice(i, 1)
}
function submitServers() {
    serversForm.servers = servers.value.filter(s => s.server_name.trim())
    serversForm.post(syncServersRoute().url, { preserveScroll: true })
}

// ── Media ─────────────────────────────────────────────────
const avatarForm = useForm({ avatar: null as File | null })
const avatarPreview = ref<string | null>(null)
function onAvatarChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0]
    if (!file) return
    avatarForm.avatar = file
    avatarPreview.value = URL.createObjectURL(file)
    avatarForm.post(avatarRoute().url, { preserveScroll: true, forceFormData: true })
}

const bgForm = useForm({ background_image: null as File | null })
const bgPreview = ref<string | null>(null)
function onBgChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0]
    if (!file) return
    bgForm.background_image = file
    bgPreview.value = URL.createObjectURL(file)
    bgForm.post(bgImageRoute().url, { preserveScroll: true, forceFormData: true })
}

const musicForm = useForm({ background_music: props.user.background_music ?? '' })
function submitMusic() {
    musicForm.patch(bgMusicRoute().url, { preserveScroll: true })
}

const screenshotForm = useForm({ screenshot: null as File | null, type: 'general', caption: '' })
const totalScreenshots = computed(() => props.user.player_screenshots?.length ?? 0)
function onScreenshotChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0]
    if (!file) return
    screenshotForm.screenshot = file
}
function submitScreenshot() {
    screenshotForm.post(storeScreenshotRoute().url, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => screenshotForm.reset(),
    })
}
function deleteScreenshot(id: number) {
    if (!confirm('Delete this screenshot?')) return
    router.delete(destroyScreenshotRoute(id).url, { preserveScroll: true })
}

</script>

<template>
    <Head title="Edit Profile" />

    <div class="mx-auto max-w-4xl">
        <div class="mb-6">
            <h1 class="font-display text-3xl font-bold text-[#f5f0e8]">Edit Profile</h1>
            <p class="mt-1 text-sm text-[#8a7e72]">Customize how other players see you on RustStreet.</p>
        </div>

        <!-- Tabs -->
        <div class="mb-6 flex gap-2 overflow-x-auto border-b border-[#3d3530]">
            <button
                v-for="tab in tabs"
                :key="tab.key"
                class="flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-3 text-sm font-medium transition-all"
                :class="activeTab === tab.key ? 'border-[#ff7b1a] text-[#ff9438]' : 'border-transparent text-[#8a7e72] hover:text-[#d4b896]'"
                @click="activeTab = tab.key"
            >
                <component :is="tab.icon" :size="15" /> {{ tab.label }}
            </button>
        </div>

        <!-- BASIC INFO TAB -->
        <div v-if="activeTab === 'basic'" class="flex flex-col gap-5">
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Identity</p>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Username</label>
                        <input v-model="basicForm.name" type="text" class="rs-field" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Display Name</label>
                        <input v-model="basicForm.display_name" type="text" placeholder="Optional alias" class="rs-field" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Game Tag</label>
                        <input v-model="basicForm.game_tag" type="text" placeholder="e.g. [RS] YourName" class="rs-field" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Location</label>
                        <select v-model="basicForm.location" class="rs-field">
                            <option value="">Select country...</option>
                            <option v-for="c in COUNTRIES" :key="c.code" :value="c.code">{{ c.name }}</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4 flex flex-col gap-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Bio</label>
                    <textarea v-model="basicForm.bio" rows="3" placeholder="Tell other players about yourself..." class="rs-field resize-none" />
                </div>
            </div>

            <!-- Role tags -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                    <Tag :size="13" /> Playstyle Tags
                </p>
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="role in ROLE_TAGS"
                        :key="role"
                        type="button"
                        class="rounded-full border px-3 py-1.5 text-xs font-medium capitalize transition-all"
                        :class="basicForm.roles.includes(role)
                            ? 'border-[#ff7b1a] bg-[#ff7b1a1a] text-[#ff9438]'
                            : 'border-[#3d3530] text-[#8a7e72] hover:border-[#524740]'"
                        @click="toggleRole(role)"
                    >
                        {{ role.replace('_', ' ') }}
                    </button>
                </div>
            </div>

            <!-- Social links -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Social Links</p>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#5865f2]">Discord</label>
                        <input v-model="basicForm.discord" type="text" placeholder="username#0000" class="rs-field" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#ff5c5c]">YouTube</label>
                        <input v-model="basicForm.youtube" type="text" placeholder="https://youtube.com/@you" class="rs-field" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#c6d4df]">Steam</label>
                        <input v-model="basicForm.steam" type="text" placeholder="https://steamcommunity.com/id/you" class="rs-field" />
                    </div>
                </div>
            </div>

            <RsButton variant="primary" size="lg" :loading="basicForm.processing" class="self-end" @click="submitBasic">
                <Save :size="16" /> Save Changes
            </RsButton>
        </div>

        <!-- STATS TAB -->
        <div v-if="activeTab === 'stats'" class="flex flex-col gap-5">
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Player Info</p>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Hours Played</label>
                        <select v-model="statsForm.hours_played" class="rs-field">
                            <option value="">Select...</option>
                            <option v-for="o in HOURS_PLAYED_OPTIONS" :key="o.value" :value="o.value">{{ o.label }}</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Group Preference</label>
                        <select v-model="statsForm.group_preference" class="rs-field">
                            <option value="">Select...</option>
                            <option v-for="o in GROUP_PREFERENCE_OPTIONS" :key="o.value" :value="o.value">{{ o.label }}</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Favorite Weapon</label>
                        <select v-model="statsForm.favorite_weapon" class="rs-field">
                            <option value="">Select...</option>
                            <option v-for="w in FAVORITE_WEAPON_OPTIONS" :key="w" :value="w">{{ w }}</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Favorite Monument</label>
                        <select v-model="statsForm.favorite_monument" class="rs-field">
                            <option value="">Select...</option>
                            <option v-for="m in FAVORITE_MONUMENT_OPTIONS" :key="m.value" :value="m.value">{{ m.label }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Skill Ratings — rate yourself 1 to 5 stars</p>
                <div class="flex flex-col gap-3">
                    <StarRatingInput
                        v-for="skill in SKILL_DEFS"
                        :key="skill.key"
                        v-model="(statsForm as any)[skill.key]"
                        :label="skill.label"
                    />
                </div>
            </div>

            <RsButton variant="primary" size="lg" :loading="statsForm.processing" class="self-end" @click="submitStats">
                <Save :size="16" /> Save Stats
            </RsButton>

            <!-- Servers -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Servers Playing</p>
                <div v-for="(server, i) in servers" :key="i" class="flex gap-2">
                    <select v-model="server.region" class="rs-field w-28 flex-shrink-0" style="width:6rem;">
                        <option value="">Region</option>
                        <option v-for="r in REGION_OPTIONS" :key="r.value" :value="r.value">{{ r.value }}</option>
                    </select>
                    <input v-model="server.server_name" type="text" placeholder="Server name" class="rs-field flex-1" />
                    <button type="button" class="flex-shrink-0 rounded-xl border border-[#3d3530] p-2.5 text-[#8a7e72] transition hover:border-[#ef444466] hover:text-[#ef4444]" @click="removeServerRow(i)">
                        <X :size="15" />
                    </button>
                </div>
                <div class="mt-3 flex items-center justify-between">
                    <button type="button" class="flex items-center gap-1.5 text-xs font-semibold text-[#ff9438] hover:underline" @click="addServerRow" :disabled="servers.length >= 10">
                        <Plus :size="13" /> Add Server
                    </button>
                    <RsButton variant="primary" size="sm" :loading="serversForm.processing" @click="submitServers">Save Servers</RsButton>
                </div>
            </div>
        </div>

        <!-- MEDIA TAB -->
        <div v-if="activeTab === 'media'" class="flex flex-col gap-5">
            <!-- Avatar -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Profile Avatar</p>
                <div class="flex items-center gap-4">
                    <img :src="avatarPreview ?? user.avatar_url ?? '/images/default-avatar.png'" class="h-20 w-20 rounded-full border-2 border-[#ff7b1a] object-cover" />
                    <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#3d3530] px-4 py-2.5 text-sm text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]">
                        <Upload :size="15" /> Upload New
                        <input type="file" accept="image/*" class="hidden" @change="onAvatarChange" />
                    </label>
                    <p class="mt-1.5 text-xs text-[#5c5249]">Recommended: 400×400px square, PNG/JPG/WEBP, max 2MB</p>
                </div>
            </div>

            <!-- Background -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Profile Background</p>
                <div
                    class="mb-3 h-32 w-full rounded-xl border border-[#3d3530] bg-cover bg-center"
                    :style="`background-image: url(${bgPreview ?? user.background_url ?? ''})`"
                />
                <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#3d3530] px-4 py-2.5 text-sm text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]">
                    <Upload :size="15" /> Upload Background Image
                    <input type="file" accept="image/*" class="hidden" @change="onBgChange" />
                </label>
                <p class="mt-1.5 text-xs text-[#5c5249]">Recommended: 1600×500px banner, PNG/JPG/WEBP, max 5MB</p>
            </div>

            <!-- Music -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                    <Music :size="13" /> Profile Anthem (YouTube)
                </p>
                <div class="flex gap-2">
                    <input v-model="musicForm.background_music" type="text" placeholder="https://youtube.com/watch?v=..." class="rs-field flex-1" />
                    <RsButton variant="primary" size="md" :loading="musicForm.processing" @click="submitMusic">Save</RsButton>
                </div>
                <p v-if="musicForm.errors.background_music" class="mt-1.5 text-xs text-red-400">{{ musicForm.errors.background_music }}</p>
            </div>

            <!-- Screenshots -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <div class="mb-4 flex items-center justify-between">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Screenshots</p>
                    <span class="font-mono-rs text-xs text-[#8a7e72]">{{ totalScreenshots }} / 5</span>
                </div>

                <div v-if="user.player_screenshots?.length" class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <div v-for="shot in user.player_screenshots" :key="shot.id" class="group relative overflow-hidden rounded-xl border border-[#3d3530]">
                        <img :src="shot.url" class="aspect-video w-full object-cover" />
                        <button
                            class="absolute right-2 top-2 flex h-7 w-7 items-center justify-center rounded-full bg-[#100e0ccc] text-[#f5f0e8] opacity-0 transition group-hover:opacity-100 hover:bg-[#ef4444]"
                            @click="deleteScreenshot(shot.id)"
                        >
                            <Trash2 :size="13" />
                        </button>
                    </div>
                </div>

                <div v-if="totalScreenshots < 5" class="flex flex-col gap-3 rounded-xl bg-[#100e0c] p-4">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <select v-model="screenshotForm.type" class="rs-field">
                            <option value="general">General</option>
                            <option value="base_build">Base Build</option>
                            <option value="pvp_stats">PVP Stats</option>
                        </select>
                        <input v-model="screenshotForm.caption" type="text" placeholder="Caption (optional)" class="rs-field" />
                    </div>
                    <input type="file" accept="image/*" class="rs-field" @change="onScreenshotChange" />
                    <RsButton variant="primary" size="sm" :loading="screenshotForm.processing" :disabled="!screenshotForm.screenshot" class="self-start" @click="submitScreenshot">
                        Upload Screenshot
                    </RsButton>
                </div>
                <p v-else class="text-sm italic text-[#5c5249]">Maximum of 5 screenshots reached. Delete one to add more.</p>
            </div>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
.font-mono-rs { font-family: 'JetBrains Mono', monospace; }
:deep(.rs-field) {
    background: #100e0c;
    border: 1.5px solid #3d3530;
    color: #f5f0e8;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 14px;
    outline: none;
    transition: all 0.2s;
    width: 100%;
}
.rs-field {
    background: #100e0c;
    border: 1.5px solid #3d3530;
    color: #f5f0e8;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 14px;
    outline: none;
    transition: all 0.2s;
    width: 100%;
}
.rs-field:focus { border-color: #ff7b1a; box-shadow: 0 0 0 4px #ff7b1a1f; }
.rs-field::placeholder { color: #5c5249; }
select.rs-field option { background: #1a1714; }
</style>