<script setup lang="ts">
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

const props = defineProps<{ user: any }>()

const expanded = ref(false)
const mediaPreview = ref<string | null>(null)

const form = useForm({
    content: '',
    type: 'general',
    clan_id: null as number | null,
    media: null as File | null,
})

const postTypes = [
    { value: 'general',          label: '💬 General',          color: '#6b6055' },
    { value: 'experience',       label: '⚔️ Experience',        color: '#e8750a' },
    { value: 'recruiting',       label: '📢 Recruiting',        color: '#4caf50' },
    { value: 'looking_for_clan', label: '🔍 Looking for Clan',  color: '#2196f3' },
]

function onFileChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0]
    if (!file) return
    form.media = file
    mediaPreview.value = URL.createObjectURL(file)
}

function removeMedia() {
    form.media = null
    mediaPreview.value = null
}

function submit() {
    form.post(route('posts.store'), {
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
    <div class="create-post">
        <div class="create-post-header" @click="expanded = true">
            <img
                :src="user?.avatar_url ?? '/images/default-avatar.png'"
                :alt="user?.name"
                class="cp-avatar"
            />
            <div class="cp-input-fake" :class="{ active: expanded }">
                What's on your mind, {{ user?.name?.split(' ')[0] }}?
            </div>
        </div>

        <transition name="expand">
            <div v-if="expanded" class="create-post-body">
                <textarea
                    v-model="form.content"
                    class="cp-textarea"
                    placeholder="Share your experience, recruit players, or find a clan..."
                    rows="3"
                    autofocus
                />

                <!-- Media preview -->
                <div v-if="mediaPreview" class="media-preview">
                    <img :src="mediaPreview" alt="preview" class="media-thumb" />
                    <button class="media-remove" @click="removeMedia">✕</button>
                </div>

                <!-- Post type selector -->
                <div class="cp-types">
                    <button
                        v-for="t in postTypes"
                        :key="t.value"
                        class="type-btn"
                        :class="{ selected: form.type === t.value }"
                        :style="form.type === t.value ? { borderColor: t.color, color: t.color } : {}"
                        @click="form.type = t.value"
                    >
                        {{ t.label }}
                    </button>
                </div>

                <!-- Actions -->
                <div class="cp-actions">
                    <label class="cp-media-btn">
                        📷 Photo / Video
                        <input type="file" accept="image/*" class="hidden" @change="onFileChange" />
                    </label>

                    <div class="cp-right-actions">
                        <button class="btn-cancel" @click="expanded = false; form.reset()">
                            Cancel
                        </button>
                        <button
                            class="btn-post"
                            :disabled="!form.content.trim() || form.processing"
                            @click="submit"
                        >
                            {{ form.processing ? 'Posting...' : 'Post' }}
                        </button>
                    </div>
                </div>

                <p v-if="form.errors.content" class="cp-error">{{ form.errors.content }}</p>
            </div>
        </transition>
    </div>
</template>

<style scoped>
.create-post {
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 12px;
    padding: 16px;
    transition: border-color 0.2s;
}
.create-post:focus-within { border-color: #e8750a44; }

.create-post-header {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: text;
}
.cp-avatar {
    width: 38px; height: 38px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #3d3530;
    flex-shrink: 0;
}
.cp-input-fake {
    flex: 1;
    background: #1a1714;
    border: 1px solid #3d3530;
    border-radius: 20px;
    padding: 9px 16px;
    font-size: 14px;
    color: #6b6055;
    transition: border-color 0.2s;
}
.cp-input-fake.active { border-color: #e8750a44; }

.create-post-body { margin-top: 14px; display: flex; flex-direction: column; gap: 12px; }

.cp-textarea {
    width: 100%;
    background: #1a1714;
    border: 1px solid #3d3530;
    border-radius: 8px;
    padding: 12px;
    color: #f0ebe3;
    font-size: 14px;
    font-family: 'Inter', sans-serif;
    resize: vertical;
    outline: none;
    transition: border-color 0.2s;
    line-height: 1.6;
}
.cp-textarea:focus { border-color: #e8750a44; }

.media-preview { position: relative; display: inline-block; }
.media-thumb {
    max-height: 200px;
    border-radius: 8px;
    border: 1px solid #3d3530;
    object-fit: cover;
}
.media-remove {
    position: absolute;
    top: 6px; right: 6px;
    background: #1a1714cc;
    border: none;
    color: #f0ebe3;
    width: 24px; height: 24px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 12px;
    display: flex; align-items: center; justify-content: center;
}

.cp-types {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.type-btn {
    padding: 5px 12px;
    border-radius: 20px;
    border: 1px solid #3d3530;
    background: none;
    color: #6b6055;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.15s;
    font-family: 'Inter', sans-serif;
}
.type-btn:hover { border-color: #6b6055; color: #c4a882; }
.type-btn.selected { font-weight: 500; }

.cp-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-top: 1px solid #3d3530;
    padding-top: 12px;
}
.cp-media-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #6b6055;
    cursor: pointer;
    padding: 6px 10px;
    border-radius: 6px;
    transition: background 0.15s, color 0.15s;
}
.cp-media-btn:hover { background: #3d3530; color: #c4a882; }
.hidden { display: none; }
.cp-right-actions { display: flex; gap: 8px; }

.btn-cancel {
    padding: 7px 16px;
    border-radius: 7px;
    border: 1px solid #3d3530;
    background: none;
    color: #6b6055;
    font-size: 13px;
    cursor: pointer;
    font-family: 'Inter', sans-serif;
    transition: background 0.15s;
}
.btn-cancel:hover { background: #3d3530; color: #f0ebe3; }

.btn-post {
    padding: 7px 20px;
    border-radius: 7px;
    border: none;
    background: #e8750a;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    font-family: 'Inter', sans-serif;
    transition: background 0.2s;
}
.btn-post:hover:not(:disabled) { background: #cf6608; }
.btn-post:disabled { opacity: 0.5; cursor: not-allowed; }
.cp-error { font-size: 12px; color: #e05555; }

.expand-enter-active, .expand-leave-active { transition: opacity 0.2s; }
.expand-enter-from, .expand-leave-to { opacity: 0; }
</style>