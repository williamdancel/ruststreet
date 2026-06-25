<script setup lang="ts">
import { ref } from 'vue'
import { Head, useForm, Link, router } from '@inertiajs/vue3'
import {
    Shield, Save, ArrowLeft, Globe2, Monitor, Gamepad2,
    Upload, Music, Trash2,
} from '@lucide/vue'
import RsButton from '@/components/RsButton.vue'
import { REGION_OPTIONS } from '@/constants/rust-options'
import {
    update as updateClan, show as clanShow,
    avatar as avatarRoute, backgroundImage as bgImageRoute, backgroundMusic as bgMusicRoute,
    destroy as destroyClan,
} from '@/routes/clans'

const props = defineProps<{ clan: any }>()

const detailsForm = useForm({
    name: props.clan.name ?? '',
    description: props.clan.description ?? '',
    discord: props.clan.discord ?? '',
    region: props.clan.region ?? '',
    platforms: props.clan.platforms ?? [] as string[],
})

const platformOptions = [
    { value: 'pc',   label: 'PC',   icon: Monitor },
    { value: 'xbox', label: 'Xbox', icon: Gamepad2 },
    { value: 'ps5',  label: 'PS5',  icon: Gamepad2 },
]

function togglePlatform(p: string) {
    const idx = detailsForm.platforms.indexOf(p)
    if (idx >= 0) detailsForm.platforms.splice(idx, 1)
    else detailsForm.platforms.push(p)
}

function submitDetails() {
    detailsForm.patch(updateClan(props.clan.slug).url, { preserveScroll: true })
}

// Avatar
const avatarForm = useForm({ avatar: null as File | null })
const avatarPreview = ref<string | null>(null)
function onAvatarChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0]
    if (!file) return
    avatarForm.avatar = file
    avatarPreview.value = URL.createObjectURL(file)
    avatarForm.post(avatarRoute(props.clan.slug).url, { preserveScroll: true, forceFormData: true })
}

// Background
const bgForm = useForm({ background_image: null as File | null })
const bgPreview = ref<string | null>(null)
function onBgChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0]
    if (!file) return
    bgForm.background_image = file
    bgPreview.value = URL.createObjectURL(file)
    bgForm.post(bgImageRoute(props.clan.slug).url, { preserveScroll: true, forceFormData: true })
}

// Music
const musicForm = useForm({ background_music: props.clan.background_music ?? '' })
function submitMusic() {
    musicForm.patch(bgMusicRoute(props.clan.slug).url, { preserveScroll: true })
}

// Delete clan
function deleteClan() {
    if (!confirm('Permanently delete this clan? This cannot be undone.')) return
    router.delete(destroyClan(props.clan.slug).url)
}
</script>

<template>
    <Head title="Manage Clan" />

    <div class="mx-auto max-w-2xl">
        <Link :href="clanShow(clan.slug).url" class="mb-4 flex items-center gap-1.5 text-sm text-[#8a7e72] transition hover:text-[#ff9438]">
            <ArrowLeft :size="15" /> Back to {{ clan.name }}
        </Link>

        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#ff9438] to-[#e8650a] shadow-lg shadow-[#ff7b1a44]">
                <Shield :size="22" class="text-white" />
            </div>
            <h1 class="font-display text-2xl font-bold text-[#f5f0e8]">Manage {{ clan.name }}</h1>
        </div>

        <div class="flex flex-col gap-5">
            <!-- Details -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Clan Details</p>
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Name</label>
                        <input v-model="detailsForm.name" type="text" class="rs-field" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Description</label>
                        <textarea v-model="detailsForm.description" rows="4" class="rs-field resize-none" />
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <label class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#d4b896]">
                                <Globe2 :size="13" /> Region
                            </label>
                            <select v-model="detailsForm.region" class="rs-field">
                                <option value="">Select region...</option>
                                <option v-for="r in REGION_OPTIONS" :key="r.value" :value="r.value">{{ r.label }}</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-[#5865f2]">Discord</label>
                            <input v-model="detailsForm.discord" type="text" class="rs-field" />
                        </div>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Platforms</label>
                        <div class="flex flex-wrap gap-2">
                            <button
                                v-for="p in platformOptions"
                                :key="p.value"
                                type="button"
                                class="flex items-center gap-1.5 rounded-full border px-3.5 py-2 text-sm font-medium transition-all"
                                :class="detailsForm.platforms.includes(p.value)
                                    ? 'border-[#ff7b1a] bg-[#ff7b1a1a] text-[#ff9438]'
                                    : 'border-[#3d3530] text-[#8a7e72] hover:border-[#524740]'"
                                @click="togglePlatform(p.value)"
                            >
                                <component :is="p.icon" :size="15" /> {{ p.label }}
                            </button>
                        </div>
                    </div>
                </div>
                <RsButton variant="primary" size="md" :loading="detailsForm.processing" class="mt-4" @click="submitDetails">
                    <Save :size="15" /> Save Details
                </RsButton>
            </div>

            <!-- Avatar -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Clan Avatar</p>
                <div class="flex items-center gap-4">
                    <img :src="avatarPreview ?? clan.avatar_url ?? '/images/default-clan-avatar.png'" class="h-20 w-20 rounded-2xl border-2 border-[#ff7b1a] object-cover" />
                    <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#3d3530] px-4 py-2.5 text-sm text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]">
                        <Upload :size="15" /> Upload New
                        <input type="file" accept="image/*" class="hidden" @change="onAvatarChange" />
                    </label>
                    <p class="mt-1.5 text-xs text-[#5c5249]">Recommended: 400×400px square, PNG/JPG/WEBP, max 2MB</p>
                </div>
            </div>

            <!-- Background -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">Clan Banner</p>
                <div class="mb-3 h-32 w-full rounded-xl border border-[#3d3530] bg-cover bg-center" :style="`background-image: url(${bgPreview ?? clan.background_url ?? ''})`" />
                <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-[#3d3530] px-4 py-2.5 text-sm text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]">
                    <Upload :size="15" /> Upload Banner Image
                    <input type="file" accept="image/*" class="hidden" @change="onBgChange" />
                </label>
                <p class="mt-1.5 text-xs text-[#5c5249]">Recommended: 1600×500px banner, PNG/JPG/WEBP, max 5MB</p>
            </div>

            <!-- Music -->
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <p class="mb-4 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#8a7e72]">
                    <Music :size="13" /> Clan Anthem (YouTube)
                </p>
                <div class="flex gap-2">
                    <input v-model="musicForm.background_music" type="text" placeholder="https://youtube.com/watch?v=..." class="rs-field flex-1" />
                    <RsButton variant="primary" size="md" :loading="musicForm.processing" @click="submitMusic">Save</RsButton>
                </div>
            </div>

            <!-- Danger zone -->
            <div class="rounded-2xl border border-[#ef444444] bg-gradient-to-br from-[#ef44440d] to-[#221e1a] p-5">
                <p class="mb-2 text-[10px] font-bold uppercase tracking-[0.12em] text-[#ef4444]">Danger Zone</p>
                <p class="mb-3 text-sm text-[#8a7e72]">Deleting your clan is permanent and will remove all members.</p>
                <RsButton variant="danger" size="sm" @click="deleteClan">
                    <Trash2 :size="14" /> Delete Clan
                </RsButton>
            </div>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
.rs-field {
    background: #100e0c; border: 1.5px solid #3d3530; color: #f5f0e8;
    border-radius: 10px; padding: 10px 14px; font-size: 14px; outline: none;
    transition: all 0.2s; width: 100%;
}
.rs-field:focus { border-color: #ff7b1a; box-shadow: 0 0 0 4px #ff7b1a1f; }
.rs-field::placeholder { color: #5c5249; }
select.rs-field option { background: #1a1714; }
</style>