<script setup lang="ts">
import { ref } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'

const props = defineProps<{
    post: any
    authUser: any
}>()

const showComments = ref(false)
const commentForm = useForm({ content: '' })

const reactionTypes = [
    { type: 'like', emoji: '👍' },
    { type: 'hype', emoji: '🔥' },
    { type: 'gg',   emoji: '🎉' },
    { type: 'rip',  emoji: '💀' },
]

const postTypeColors: Record<string, string> = {
    general:          '#6b6055',
    experience:       '#e8750a',
    recruiting:       '#4caf50',
    looking_for_clan: '#2196f3',
}

const postTypeLabels: Record<string, string> = {
    general:          'General',
    experience:       'Experience',
    recruiting:       'Recruiting',
    looking_for_clan: 'Looking for Clan',
}

function react(type: string) {
    router.post(route('reactions.toggle', { post: props.post.id }), { type }, {
        preserveScroll: true,
    })
}

function submitComment() {
    commentForm.post(route('comments.store', { post: props.post.id }), {
        preserveScroll: true,
        onSuccess: () => commentForm.reset(),
    })
}

function deletePost() {
    if (!confirm('Delete this post?')) return
    router.delete(route('posts.destroy', { post: props.post.id }), {
        preserveScroll: true,
    })
}

function deleteComment(commentId: number) {
    if (!confirm('Delete this comment?')) return
    router.delete(route('comments.destroy', { comment: commentId }), {
        preserveScroll: true,
    })
}

function timeAgo(date: string): string {
    const seconds = Math.floor((Date.now() - new Date(date).getTime()) / 1000)
    if (seconds < 60)    return `${seconds}s ago`
    if (seconds < 3600)  return `${Math.floor(seconds / 60)}m ago`
    if (seconds < 86400) return `${Math.floor(seconds / 3600)}h ago`
    return `${Math.floor(seconds / 86400)}d ago`
}
</script>

<template>
    <article class="post-card">
        <!-- Post header -->
        <div class="post-header">
            <a :href="route('users.show', { name: post.user.name })" class="post-user">
                <img
                    :src="post.user.avatar_url ?? '/images/default-avatar.png'"
                    :alt="post.user.name"
                    class="post-avatar"
                />
                <div>
                    <p class="post-username">{{ post.user.name }}</p>
                    <p class="post-meta">
                        {{ timeAgo(post.created_at) }}
                        <span v-if="post.clan" class="post-clan">
                            · in
                            <a :href="route('clans.show', { clan: post.clan.slug })" class="clan-link">
                                {{ post.clan.name }}
                            </a>
                        </span>
                    </p>
                </div>
            </a>

            <div class="post-header-right">
                <!-- Post type badge -->
                <span
                    class="type-badge"
                    :style="{ color: postTypeColors[post.type], borderColor: postTypeColors[post.type] + '44', background: postTypeColors[post.type] + '11' }"
                >
                    {{ postTypeLabels[post.type] }}
                </span>

                <!-- Delete (own post) -->
                <button
                    v-if="authUser?.id === post.user_id"
                    class="post-delete-btn"
                    @click="deletePost"
                    title="Delete post"
                >
                    🗑
                </button>

                <!-- Report -->
                
                    v-else
                    :href="route('report.post', { post: post.id })"
                    class="post-report-btn"
                    title="Report post"
                >
                    ⚑
                </a>
            </div>
        </div>

        <!-- Content -->
        <div class="post-content">{{ post.content }}</div>

        <!-- Media -->
        <div v-if="post.media_url" class="post-media">
            <img :src="post.media_url" alt="post media" class="post-img" />
        </div>

        <!-- Reactions -->
        <div class="post-reactions">
            <div class="reaction-buttons">
                <button
                    v-for="r in reactionTypes"
                    :key="r.type"
                    class="reaction-btn"
                    :class="{ reacted: post.user_reaction?.type === r.type }"
                    @click="react(r.type)"
                >
                    {{ r.emoji }}
                </button>
            </div>

            <div class="reaction-counts">
                <span class="count-item">
                    {{ post.reactions_count }} reactions
                </span>
                <button class="count-item comment-toggle" @click="showComments = !showComments">
                    {{ post.comments_count }} comments
                </button>
            </div>
        </div>

        <!-- Comments -->
        <transition name="fade">
            <div v-if="showComments" class="post-comments">
                <!-- Comment list -->
                <div
                    v-for="comment in post.comments"
                    :key="comment.id"
                    class="comment"
                >
                    <img
                        :src="comment.user.avatar_url ?? '/images/default-avatar.png'"
                        :alt="comment.user.name"
                        class="comment-avatar"
                    />
                    <div class="comment-body">
                        <div class="comment-header">
                            <a :href="route('users.show', { name: comment.user.name })" class="comment-username">
                                {{ comment.user.name }}
                            </a>
                            <span class="comment-time">{{ timeAgo(comment.created_at) }}</span>
                            <button
                                v-if="authUser?.id === comment.user_id"
                                class="comment-delete"
                                @click="deleteComment(comment.id)"
                            >✕</button>
                        </div>
                        <p class="comment-content">{{ comment.content }}</p>
                    </div>
                </div>

                <!-- Add comment -->
                <div class="comment-form">
                    <img
                        :src="authUser?.avatar_url ?? '/images/default-avatar.png'"
                        :alt="authUser?.name"
                        class="comment-avatar"
                    />
                    <div class="comment-input-wrap">
                        <input
                            v-model="commentForm.content"
                            type="text"
                            placeholder="Write a comment..."
                            class="comment-input"
                            @keyup.enter="submitComment"
                        />
                        <button
                            class="comment-submit"
                            :disabled="!commentForm.content.trim()"
                            @click="submitComment"
                        >↵</button>
                    </div>
                </div>
            </div>
        </transition>
    </article>
</template>

<style scoped>
.post-card {
    background: #2a2520;
    border: 1px solid #3d3530;
    border-radius: 12px;
    overflow: hidden;
    transition: border-color 0.2s;
}
.post-card:hover { border-color: #4d4540; }

.post-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 16px 16px 0;
}
.post-user {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}
.post-avatar {
    width: 40px; height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #3d3530;
    flex-shrink: 0;
}
.post-username { font-size: 14px; font-weight: 600; color: #f0ebe3; }
.post-meta { font-size: 12px; color: #6b6055; margin-top: 2px; }
.post-clan { }
.clan-link { color: #e8750a; text-decoration: none; }
.clan-link:hover { text-decoration: underline; }

.post-header-right { display: flex; align-items: center; gap: 8px; }
.type-badge {
    font-size: 11px;
    font-weight: 500;
    padding: 3px 8px;
    border-radius: 12px;
    border: 1px solid;
}
.post-delete-btn, .post-report-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 14px;
    color: #6b6055;
    padding: 4px;
    border-radius: 4px;
    text-decoration: none;
    transition: color 0.15s;
}
.post-delete-btn:hover { color: #e05555; }
.post-report-btn:hover { color: #e8750a; }

.post-content {
    padding: 14px 16px;
    font-size: 14px;
    line-height: 1.7;
    color: #d4cfc8;
    white-space: pre-wrap;
    word-break: break-word;
}

.post-media { padding: 0 16px 14px; }
.post-img {
    width: 100%;
    max-height: 400px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #3d3530;
}

.post-reactions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 16px;
    border-top: 1px solid #3d3530;
}
.reaction-buttons { display: flex; gap: 4px; }
.reaction-btn {
    background: none;
    border: 1px solid transparent;
    border-radius: 6px;
    padding: 5px 10px;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.15s;
}
.reaction-btn:hover { background: #3d3530; }
.reaction-btn.reacted { background: #e8750a22; border-color: #e8750a44; }

.reaction-counts { display: flex; gap: 16px; }
.count-item {
    font-size: 12px;
    color: #6b6055;
}
.comment-toggle {
    background: none;
    border: none;
    cursor: pointer;
    font-family: 'Inter', sans-serif;
    transition: color 0.15s;
}
.comment-toggle:hover { color: #e8750a; }

/* Comments */
.post-comments {
    border-top: 1px solid #3d3530;
    padding: 14px 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.comment {
    display: flex;
    gap: 10px;
    align-items: flex-start;
}
.comment-avatar {
    width: 30px; height: 30px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid #3d3530;
    flex-shrink: 0;
}
.comment-body { flex: 1; }
.comment-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 3px;
}
.comment-username {
    font-size: 13px;
    font-weight: 600;
    color: #f0ebe3;
    text-decoration: none;
}
.comment-username:hover { color: #e8750a; }
.comment-time { font-size: 11px; color: #6b6055; }
.comment-delete {
    background: none;
    border: none;
    color: #6b6055;
    cursor: pointer;
    font-size: 10px;
    margin-left: auto;
    padding: 2px 4px;
}
.comment-delete:hover { color: #e05555; }
.comment-content { font-size: 13px; color: #d4cfc8; line-height: 1.5; }

.comment-form {
    display: flex;
    gap: 10px;
    align-items: center;
    border-top: 1px solid #3d3530;
    padding-top: 12px;
}
.comment-input-wrap {
    flex: 1;
    display: flex;
    background: #1a1714;
    border: 1px solid #3d3530;
    border-radius: 20px;
    overflow: hidden;
    transition: border-color 0.2s;
}
.comment-input-wrap:focus-within { border-color: #e8750a44; }
.comment-input {
    flex: 1;
    background: none;
    border: none;
    padding: 8px 14px;
    color: #f0ebe3;
    font-size: 13px;
    font-family: 'Inter', sans-serif;
    outline: none;
}
.comment-input::placeholder { color: #6b6055; }
.comment-submit {
    background: none;
    border: none;
    color: #e8750a;
    padding: 8px 14px;
    cursor: pointer;
    font-size: 16px;
    transition: color 0.15s;
}
.comment-submit:hover:not(:disabled) { color: #cf6608; }
.comment-submit:disabled { opacity: 0.3; cursor: not-allowed; }

.fade-enter-active, .fade-leave-active { transition: opacity 0.2s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>