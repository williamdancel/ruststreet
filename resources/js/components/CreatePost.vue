<script setup lang="ts">
import { ref, nextTick } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { MessageSquare, Swords, Megaphone, Search, ImagePlus, X, TvMinimalPlay, Globe, Users as UsersIcon } from '@lucide/vue'
import RsAvatar from '@/components/RsAvatar.vue'
import RsButton from '@/components/RsButton.vue'
import { store as postStore } from '@/routes/posts'

defineProps<{ user: any }>()

const expanded = ref(false)
const textareaRef = ref<HTMLTextAreaElement | null>(null)
const mediaPreview = ref<string | null>(null)
const mediaError = ref<string | null>(null)

const form = useForm({
    content: '',
    type: 'general',
    visibility: 'global',
    clan_id: null as number | null,
    media: null as File | null,
    youtube_url: '',
})

const postTypes = [
    { value: 'general',          label: 'General',          icon: MessageSquare, color: '#8a7e72' },
    { value: 'experience',       label: 'Experience',        icon: Swords,        color: '#ff7b1a' },
    { value: 'recruiting',       label: 'Recruiting',        icon: Megaphone,     color: '#22c55e' },
    { value: 'looking_for_clan', label: 'Looking for Clan',  icon: Search,        color: '#3b82f6' },
]

const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif']
const MAX_SIZE_MB = 5

function expandAndFocus() {
    expanded.value = true
    nextTick(() => textareaRef.value?.focus())
}

function onFileChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0]
    if (!file) return

    mediaError.value = null

    if (!ALLOWED_TYPES.includes(file.type)) {
        mediaError.value = 'Only PNG, JPG, WEBP, or GIF images are allowed.'
        return
    }
    if (file.size > MAX_SIZE_MB * 1024 * 1024) {
        mediaError.value = `Image must be under ${MAX_SIZE_MB}MB.`
        return
    }

    form.media = file
    mediaPreview.value = URL.createObjectURL(file)
}

function removeMedia() {
    form.media = null
    mediaPreview.value = null
    mediaError.value = null
}

function cancel() {
    expanded.value = false
    form.reset()
    mediaPreview.value = null
    mediaError.value = null
}

function submit() {
    form.post(postStore().url, {
        forceFormData: true,
        onSuccess: () => {
            form.reset()
            mediaPreview.value = null
            expanded.value = false
        },
    })
}
</script>

<template>
    <div
        class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-3 transition-colors sm:p-4"
        :class="{ 'border-[#ff7b1a44]': expanded }"
    >
        <div class="flex items-start gap-3">
            <RsAvatar :src="user?.avatar_url" size="md" ring class="mt-0.5" />

            <div class="flex-1">
                
                <textarea
                    ref="textareaRef"
                    v-model="form.content"
                    rows="3"
                    :placeholder="`What's on your mind, ${user?.name?.split(' ')[0]}?`"
                    class="w-full resize-none rounded-xl border border-[#3d3530] bg-[#100e0c] p-3 text-sm text-[#f5f0e8] placeholder-[#5c5249] outline-none transition-colors focus:border-[#ff7b1a44]"
                    :class="expanded
                        ? 'rounded-xl border-[#ff7b1a44] p-3'
                        : 'border-[#3d3530] cursor-text'"
                    @focus="expandAndFocus"
                    @input="(e) => { if (!expanded) expanded = true }"
                />
                <p v-if="form.errors.content" class="mt-1 text-xs text-red-400">{{ form.errors.content }}</p>
            </div>
        </div>

        <Transition name="expand">
            <div v-if="expanded" class="mt-4 flex flex-col gap-3">
                <!-- Image preview -->
                <div v-if="mediaPreview" class="relative inline-block">
                    <img :src="mediaPreview" class="max-h-48 rounded-xl border border-[#3d3530] object-cover" />
                    <button
                        class="absolute right-2 top-2 flex h-6 w-6 items-center justify-center rounded-full bg-[#100e0ccc] text-[#f5f0e8] transition-colors hover:bg-[#ef4444]"
                        @click="removeMedia"
                    >
                        <X :size="13" />
                    </button>
                </div>

                <!-- YouTube preview -->
                <div v-if="form.youtube_url" class="flex items-center gap-2 rounded-xl border border-[#ff000033] bg-[#ff00000d] px-3 py-2">
                    <TvMinimalPlay :size="16" class="text-[#ff5c5c]" />
                    <span class="truncate text-xs text-[#d4b896]">{{ form.youtube_url }}</span>
                    <button class="ml-auto text-[#8a7e72] hover:text-[#ef4444]" @click="form.youtube_url = ''">
                        <X :size="13" />
                    </button>
                </div>

                <!-- Post type pills -->
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="t in postTypes"
                        :key="t.value"
                        type="button"
                        class="flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition-all"
                        :style="form.type === t.value
                            ? { borderColor: t.color, color: t.color, background: t.color + '1a' }
                            : { borderColor: '#3d3530', color: '#8a7e72' }"
                        @click="form.type = t.value"
                    >
                        <component :is="t.icon" :size="13" />
                        {{ t.label }}
                    </button>
                </div>

                <!-- Visibility toggle -->
                <div class="flex items-center gap-2">
                    <span class="text-xs text-[#8a7e72]">Visible to:</span>
                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition-all"
                        :class="form.visibility === 'global' ? 'border-[#ff7b1a] bg-[#ff7b1a1a] text-[#ff9438]' : 'border-[#3d3530] text-[#8a7e72]'"
                        @click="form.visibility = 'global'"
                    >
                        <Globe :size="13" /> Everyone
                    </button>
                    <button
                        type="button"
                        class="flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition-all"
                        :class="form.visibility === 'followers' ? 'border-[#3b82f6] bg-[#3b82f61a] text-[#3b82f6]' : 'border-[#3d3530] text-[#8a7e72]'"
                        @click="form.visibility = 'followers'"
                    >
                        <UsersIcon :size="13" /> Followers Only
                    </button>
                </div>

                <!-- Attachment row -->
                <div class="flex flex-col gap-2 rounded-xl bg-[#100e0c] p-3 sm:flex-row sm:items-center">
                    <label class="flex flex-1 cursor-pointer items-center gap-2 rounded-lg px-3 py-2 text-xs text-[#8a7e72] transition hover:bg-[#3d3530] hover:text-[#d4b896]">
                        <ImagePlus :size="15" />
                        <span>Attach Image <span class="text-[#5c5249]">(1280×720 recommended, max 5MB)</span></span>
                        <input type="file" accept="image/png, image/jpeg, image/webp, image/gif" class="hidden" @change="onFileChange" />
                    </label>
                    <div class="flex flex-1 items-center gap-2">
                        <Youtube :size="15" class="flex-shrink-0 text-[#8a7e72]" />
                        <input
                            v-model="form.youtube_url"
                            type="text"
                            placeholder="Paste YouTube link instead..."
                            class="flex-1 rounded-lg border border-[#3d3530] bg-[#1a1714] px-3 py-1.5 text-xs text-[#f5f0e8] placeholder-[#5c5249] outline-none transition-colors focus:border-[#ff7b1a44]"
                        />
                    </div>
                </div>
                <p v-if="mediaError" class="text-xs text-red-400">{{ mediaError }}</p>
                <p v-if="form.errors.media" class="text-xs text-red-400">{{ form.errors.media }}</p>
                <p v-if="form.errors.youtube_url" class="text-xs text-red-400">{{ form.errors.youtube_url }}</p>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-2 border-t border-[#3d3530] pt-3">
                    <RsButton variant="ghost" size="sm" @click="cancel">Cancel</RsButton>
                    <RsButton variant="primary" size="sm" :loading="form.processing" :disabled="!form.content.trim()" @click="submit">
                        Post
                    </RsButton>
                </div>
            </div>
        </Transition>
    </div>
</template>

<style scoped>
.expand-enter-active, .expand-leave-active { transition: all 0.2s ease; }
.expand-enter-from, .expand-leave-to { opacity: 0; transform: translateY(-6px); }
</style>