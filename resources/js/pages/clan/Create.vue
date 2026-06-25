<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3'
import { Shield, Save, ArrowLeft, Globe2, Monitor, Gamepad2 } from '@lucide/vue'
import RsButton from '@/components/RsButton.vue'
import { REGION_OPTIONS } from '@/constants/rust-options'
import { store as clanStore, index as clansIndex } from '@/routes/clans'

const form = useForm({
    name: '',
    description: '',
    discord: '',
    region: '',
    platforms: [] as string[],
})

const platformOptions = [
    { value: 'pc',   label: 'PC',   icon: Monitor },
    { value: 'xbox', label: 'Xbox', icon: Gamepad2 },
    { value: 'ps5',  label: 'PS5',  icon: Gamepad2 },
]

function togglePlatform(p: string) {
    const idx = form.platforms.indexOf(p)
    if (idx >= 0) form.platforms.splice(idx, 1)
    else form.platforms.push(p)
}

function submit() {
    form.post(clanStore().url)
}
</script>

<template>
    <Head title="Create Clan" />

    <div class="mx-auto max-w-2xl">
        <Link :href="clansIndex().url" class="mb-4 flex items-center gap-1.5 text-sm text-[#8a7e72] transition hover:text-[#ff9438]">
            <ArrowLeft :size="15" /> Back to Clans
        </Link>

        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#ff9438] to-[#e8650a] shadow-lg shadow-[#ff7b1a44]">
                <Shield :size="22" class="text-white" />
            </div>
            <div>
                <h1 class="font-display text-2xl font-bold text-[#f5f0e8]">Create Your Clan</h1>
                <p class="text-sm text-[#8a7e72]">You can only own one clan at a time.</p>
            </div>
        </div>

        <div class="flex flex-col gap-5">
            <div class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5">
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Clan Name</label>
                        <input v-model="form.name" type="text" placeholder="e.g. RustStreet Warriors" class="rs-field" />
                        <p v-if="form.errors.name" class="text-xs text-red-400">{{ form.errors.name }}</p>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Description</label>
                        <textarea v-model="form.description" rows="4" placeholder="What's your clan about? What are you looking for?" class="rs-field resize-none" />
                        <p v-if="form.errors.description" class="text-xs text-red-400">{{ form.errors.description }}</p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <label class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#d4b896]">
                                <Globe2 :size="13" /> Region
                            </label>
                            <select v-model="form.region" class="rs-field">
                                <option value="">Select region...</option>
                                <option v-for="r in REGION_OPTIONS" :key="r.value" :value="r.value">{{ r.label }}</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-[#5865f2]">Discord</label>
                            <input v-model="form.discord" type="text" placeholder="Invite link or tag" class="rs-field" />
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
                                :class="form.platforms.includes(p.value)
                                    ? 'border-[#ff7b1a] bg-[#ff7b1a1a] text-[#ff9438]'
                                    : 'border-[#3d3530] text-[#8a7e72] hover:border-[#524740]'"
                                @click="togglePlatform(p.value)"
                            >
                                <component :is="p.icon" :size="15" /> {{ p.label }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <RsButton variant="primary" size="lg" :loading="form.processing" class="self-end" @click="submit">
                <Save :size="16" /> Create Clan
            </RsButton>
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