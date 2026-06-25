<script setup lang="ts">
import { ref, computed } from 'vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import {
    ThumbsUp, Flame, PartyPopper, Skull, MessageCircle,
    Trash2, Flag, Send, X,Pencil, Check as CheckIcon
} from '@lucide/vue'
import RsAvatar from '@/components/RsAvatar.vue'
import RsModal from '@/components/RsModal.vue'
import RsButton from '@/components/RsButton.vue'
import { store as commentStore, destroy as commentDestroy } from '@/routes/comments'
import { toggle as reactionToggle } from '@/routes/reactions'
import { destroy as postDestroy } from '@/routes/posts'
import { post as reportPost } from '@/routes/report'
import { show as userShow } from '@/routes/users'
import { show as clanShow } from '@/routes/clans'
import { update as postUpdate } from '@/routes/posts'
import { update as commentUpdate } from '@/routes/comments'

const props = defineProps<{
    post: any
    authUser: any
}>()

const showComments = ref(false)
const showReportModal = ref(false)
const showDeleteConfirm = ref(false)

const commentForm = useForm({ content: '' })
const reportForm = useForm({ reason: '', notes: '' })

const postTypeConfig: Record<string, { label: string; color: string }> = {
    general:          { label: 'General',         color: '#8a7e72' },
    experience:       { label: 'Experience',       color: '#ff7b1a' },
    recruiting:       { label: 'Recruiting',        color: '#22c55e' },
    looking_for_clan: { label: 'Looking for Clan',  color: '#3b82f6' },
}

const reactionConfig = [
    { type: 'like', icon: ThumbsUp, label: 'Like' },
    { type: 'hype', icon: Flame,    label: 'Hype' },
    { type: 'gg',   icon: PartyPopper, label: 'GG' },
    { type: 'rip',  icon: Skull,    label: 'RIP' },
]

const reportReasons = [
    { value: 'inappropriate_content', label: 'Inappropriate Content' },
    { value: 'harassment',            label: 'Harassment' },
    { value: 'spam',                  label: 'Spam' },
    { value: 'hate_speech',           label: 'Hate Speech' },
    { value: 'other',                 label: 'Other' },
]

const typeConfig = computed(() => postTypeConfig[props.post.type] ?? postTypeConfig.general)
const isOwn = computed(() => props.authUser?.id === props.post.user_id)
const userReaction = computed(() => props.post.user_reaction?.type ?? null)

const editingPost = ref(false)
const editPostForm = useForm({ content: props.post.content })

function startEditPost() {
    editPostForm.content = props.post.content
    editingPost.value = true
}

function saveEditPost() {
    editPostForm.patch(postUpdate(props.post.id).url, {
        preserveScroll: true,
        onSuccess: () => { editingPost.value = false },
    })
}

const editingCommentId = ref<number | null>(null)
const editCommentForm = useForm({ content: '' })

function timeAgo(date: string): string {
    const s = Math.floor((Date.now() - new Date(date).getTime()) / 1000)
    if (s < 60)    return `${s}s`
    if (s < 3600)  return `${Math.floor(s / 60)}m`
    if (s < 86400) return `${Math.floor(s / 3600)}h`
    return `${Math.floor(s / 86400)}d`
}

function react(type: string) {
    if (!props.authUser) { router.visit('/login'); return }
    router.post(reactionToggle(props.post.id).url, { type }, { preserveScroll: true })
}

function submitComment() {
    if (!props.authUser) { router.visit('/login'); return }
    commentForm.post(commentStore(props.post.id).url, {
        preserveScroll: true,
        onSuccess: () => commentForm.reset(),
    })
}

function deletePost() {
    router.delete(postDestroy(props.post.id).url, { preserveScroll: true })
    showDeleteConfirm.value = false
}

function deleteComment(commentId: number) {
    router.delete(commentDestroy(commentId).url, { preserveScroll: true })
}

function submitReport() {
    reportForm.post(reportPost(props.post.id).url, {
        onSuccess: () => { showReportModal.value = false; reportForm.reset() },
    })
}

function startEditComment(comment: any) {
    editCommentForm.content = comment.content
    editingCommentId.value = comment.id
}
function saveEditComment(commentId: number) {
    editCommentForm.patch(commentUpdate(commentId).url, {
        preserveScroll: true,
        onSuccess: () => { editingCommentId.value = null },
    })
}
</script>

<template>
    <article class="overflow-hidden rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] transition-colors hover:border-[#524740]">
        <!-- Header -->
        <div class="flex items-start justify-between gap-2 p-3 sm:p-4">
            <Link :href="userShow(post.user.name).url" class="flex min-w-0 items-center gap-2.5 no-underline sm:gap-3">
                <RsAvatar :src="post.user.avatar_url" :alt="post.user.name" size="md" ring />
                <div class="min-w-0">
                    <p class="truncate font-semibold text-[#f5f0e8] hover:text-[#ff9438] transition-colors">
                        {{ post.user.name }}
                    </p>
                    <div class="flex items-center gap-1.5 text-xs text-[#8a7e72]">
                        <span>{{ timeAgo(post.created_at) }} ago</span>
                        <span v-if="post.clan" class="truncate">
                            · in
                            <Link :href="clanShow(post.clan.slug).url" class="text-[#ff9438] hover:underline">
                                {{ post.clan.name }}
                            </Link>
                        </span>
                    </div>
                </div>
            </Link>

            <div class="flex flex-shrink-0 items-center gap-1.5 sm:gap-2">
                <span
                    class="hidden rounded-full border px-2.5 py-0.5 text-[11px] font-semibold sm:inline-block"
                    :style="{ color: typeConfig.color, borderColor: typeConfig.color + '44', background: typeConfig.color + '14' }"
                >
                    {{ typeConfig.label }}
                </span>
                <span
                    class="inline-block h-2 w-2 rounded-full sm:hidden"
                    :style="{ background: typeConfig.color }"
                    :title="typeConfig.label"
                />

                <button
                    v-if="isOwn"
                    class="rounded-lg p-1.5 text-[#8a7e72] transition hover:bg-[#3d3530] hover:text-[#ff9438]"
                    title="Edit post"
                    @click="startEditPost"
                >
                    <Pencil :size="15" />
                </button>
                <button
                    v-if="isOwn"
                    class="rounded-lg p-1.5 text-[#8a7e72] transition hover:bg-[#3d3530] hover:text-[#ef4444]"
                    title="Delete post"
                    @click="showDeleteConfirm = true"
                >
                    <Trash2 :size="15" />
                </button>
                <button
                    v-else-if="authUser"
                    class="rounded-lg p-1.5 text-[#8a7e72] transition hover:bg-[#3d3530] hover:text-[#ff9438]"
                    title="Report post"
                    @click="showReportModal = true"
                >
                    <Flag :size="15" />
                </button>
            </div>
        </div>

        <!-- Content -->
        <div v-if="!editingPost" class="whitespace-pre-wrap px-3 pb-3 text-sm leading-relaxed text-[#d8d0c4] sm:px-4">
            {{ post.content }}
        </div>
        <div v-else class="px-3 pb-3 sm:px-4">
            <textarea
                v-model="editPostForm.content"
                rows="3"
                class="w-full resize-none rounded-xl border border-[#ff7b1a44] bg-[#100e0c] p-3 text-sm text-[#f5f0e8] outline-none"
            />
            <div class="mt-2 flex justify-end gap-2">
                <RsButton variant="ghost" size="sm" @click="editingPost = false">Cancel</RsButton>
                <RsButton variant="primary" size="sm" :loading="editPostForm.processing" @click="saveEditPost">
                    <CheckIcon :size="13" /> Save
                </RsButton>
            </div>
        </div>
        
        <!-- Media (image) -->
        <div v-if="post.media_url" class="px-3 pb-3 sm:px-4">
            <img :src="post.media_url" alt="Post media" class="w-full rounded-xl border border-[#3d3530] object-cover" style="max-height: 420px" />
        </div>

        <!-- YouTube embed -->
        <div v-if="post.youtube_embed_url" class="px-3 pb-3 sm:px-4">
            <div class="aspect-video w-full overflow-hidden rounded-xl border border-[#3d3530]">
                <iframe :src="post.youtube_embed_url" class="h-full w-full" allow="encrypted-media" frameborder="0" />
            </div>
        </div>

        <!-- Reactions bar -->
        <div class="flex items-center justify-between gap-2 border-t border-[#3d3530] px-3 py-2 sm:px-4">
            <div class="flex items-center gap-0.5 sm:gap-1">
                <button
                    v-for="r in reactionConfig"
                    :key="r.type"
                    class="flex items-center gap-1 rounded-lg border px-2 py-1.5 text-sm transition sm:px-2.5"
                    :class="userReaction === r.type
                        ? 'border-[#ff7b1a44] bg-[#ff7b1a1f] text-[#ff9438]'
                        : 'border-transparent text-[#8a7e72] hover:bg-[#3d3530]'"
                    :title="r.label"
                    @click="react(r.type)"
                >
                    <component :is="r.icon" :size="15" />
                </button>
            </div>
            <div class="flex items-center gap-3 text-xs text-[#8a7e72] sm:gap-4">
                <span class="hidden sm:inline">{{ post.reactions_count }} reactions</span>
                <span class="sm:hidden">{{ post.reactions_count }}</span>
                <button
                    class="flex items-center gap-1 transition hover:text-[#ff9438]"
                    @click="showComments = !showComments"
                >
                    <MessageCircle :size="14" />
                    {{ post.comments_count }}
                </button>
            </div>
        </div>

        <!-- Comments -->
        <Transition name="slide">
            <div v-if="showComments" class="border-t border-[#3d3530]">
                <div class="max-h-64 overflow-y-auto">
                    <div
                        v-for="comment in post.comments"
                        :key="comment.id"
                        class="flex gap-2.5 border-b border-[#3d353044] px-3 py-3 last:border-0 sm:gap-3 sm:px-4"
                    >
                        <RsAvatar :src="comment.user.avatar_url" size="sm" />
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <Link :href="userShow(comment.user.name).url" class="truncate text-xs font-semibold text-[#f5f0e8] hover:text-[#ff9438] transition-colors">
                                    {{ comment.user.name }}
                                </Link>
                                <div class="flex flex-shrink-0 items-center gap-2">
                                    <span class="text-[10px] text-[#8a7e72]">{{ timeAgo(comment.created_at) }}</span>
                                    <button
                                        v-if="authUser?.id === comment.user_id && editingCommentId !== comment.id"
                                        class="text-[#8a7e72] hover:text-[#ff9438] transition-colors"
                                        @click="startEditComment(comment)"
                                    >
                                        <Pencil :size="11" />
                                    </button>
                                    <button
                                        v-if="authUser?.id === comment.user_id"
                                        class="text-[#8a7e72] hover:text-[#ef4444] transition-colors"
                                        @click="deleteComment(comment.id)"
                                    >
                                        <X :size="11" />
                                    </button>
                                </div>
                            </div>

                            <p v-if="editingCommentId !== comment.id" class="mt-0.5 whitespace-pre-wrap text-xs leading-relaxed text-[#d4b896]">
                                {{ comment.content }}
                            </p>
                            <div v-else class="mt-1.5 flex flex-col gap-1.5">
                                <textarea
                                    v-model="editCommentForm.content"
                                    rows="2"
                                    class="w-full resize-none rounded-lg border border-[#ff7b1a44] bg-[#100e0c] p-2 text-xs text-[#f5f0e8] outline-none"
                                />
                                <div class="flex justify-end gap-1.5">
                                    <button class="text-[10px] text-[#8a7e72] hover:text-[#f5f0e8]" @click="editingCommentId = null">Cancel</button>
                                    <button class="text-[10px] font-semibold text-[#ff9438] hover:underline" @click="saveEditComment(comment.id)">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="!post.comments?.length" class="px-4 py-6 text-center text-xs text-[#8a7e72]">
                        No comments yet. Be the first!
                    </div>
                </div>

                <div class="flex gap-2.5 border-t border-[#3d3530] p-3 sm:gap-3">
                    <RsAvatar :src="authUser?.avatar_url" size="sm" />
                    <div class="flex flex-1 items-center gap-2 rounded-full border border-[#3d3530] bg-[#100e0c] px-3 transition-colors focus-within:border-[#ff7b1a55] sm:px-4">
                        <input
                            v-model="commentForm.content"
                            type="text"
                            placeholder="Write a comment..."
                            class="flex-1 bg-transparent py-2 text-sm text-[#f5f0e8] placeholder-[#5c5249] outline-none"
                            @keyup.enter="submitComment"
                        />
                        <button
                            class="text-[#ff7b1a] transition hover:text-[#ff9438] disabled:opacity-30"
                            :disabled="!commentForm.content.trim() || commentForm.processing"
                            @click="submitComment"
                        >
                            <Send :size="15" />
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </article>

    <RsModal title="Delete Post" :show="showDeleteConfirm" @close="showDeleteConfirm = false">
        <p class="text-sm text-[#d4b896]">Are you sure you want to delete this post? This cannot be undone.</p>
        <template #footer>
            <RsButton variant="ghost" size="sm" @click="showDeleteConfirm = false">Cancel</RsButton>
            <RsButton variant="danger" size="sm" @click="deletePost">Delete</RsButton>
        </template>
    </RsModal>

    <RsModal title="Report Post" :show="showReportModal" @close="showReportModal = false">
        <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Reason</label>
                <select
                    v-model="reportForm.reason"
                    class="rounded-xl border border-[#3d3530] bg-[#100e0c] px-3 py-2.5 text-sm text-[#f5f0e8] outline-none transition-colors focus:border-[#ff7b1a]"
                >
                    <option value="">Select a reason...</option>
                    <option v-for="r in reportReasons" :key="r.value" :value="r.value">{{ r.label }}</option>
                </select>
                <p v-if="reportForm.errors.reason" class="text-xs text-red-400">{{ reportForm.errors.reason }}</p>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Notes (optional)</label>
                <textarea
                    v-model="reportForm.notes"
                    rows="3"
                    placeholder="Describe the issue..."
                    class="resize-none rounded-xl border border-[#3d3530] bg-[#100e0c] px-3 py-2.5 text-sm text-[#f5f0e8] placeholder-[#5c5249] outline-none transition-colors focus:border-[#ff7b1a]"
                />
            </div>
        </div>
        <template #footer>
            <RsButton variant="ghost" size="sm" @click="showReportModal = false">Cancel</RsButton>
            <RsButton variant="danger" size="sm" :loading="reportForm.processing" :disabled="!reportForm.reason" @click="submitReport">
                Submit Report
            </RsButton>
        </template>
    </RsModal>
</template>

<style scoped>
.slide-enter-active, .slide-leave-active { transition: all 0.2s ease; }
.slide-enter-from, .slide-leave-to { opacity: 0; transform: translateY(-8px); }
</style>