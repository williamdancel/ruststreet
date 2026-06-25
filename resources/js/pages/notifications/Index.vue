<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { Link } from '@inertiajs/vue3'
import RsAvatar from '@/components/RsAvatar.vue'
import RsButton from '@/components/RsButton.vue'
import { readAll } from '@/routes/notifications'
import { show as userShow } from '@/routes/users'

const props = defineProps<{
    notifications: { data: any[]; next_page_url: string | null }
}>()

const typeLabel: Record<string, string> = {
    followed_you:      'followed you',
    reacted_to_post:   'reacted to your post',
    commented_on_post: 'commented on your post',
    joined_clan:       'joined your clan',
    invited_to_clan:   'invited you to a clan',
    post_in_clan:      'posted in your clan',
}

const typeIcon: Record<string, string> = {
    followed_you:      '👤',
    reacted_to_post:   '🔥',
    commented_on_post: '💬',
    joined_clan:       '🛡',
    invited_to_clan:   '📨',
    post_in_clan:      '📝',
}

function markAllRead() {
    router.post(readAll().url, {}, { preserveScroll: true })
}

function timeAgo(date: string): string {
    const s = Math.floor((Date.now() - new Date(date).getTime()) / 1000)
    if (s < 60)    return `${s}s ago`
    if (s < 3600)  return `${Math.floor(s / 60)}m ago`
    if (s < 86400) return `${Math.floor(s / 3600)}h ago`
    return `${Math.floor(s / 86400)}d ago`
}
</script>

<template>
    <Head title="Notifications" />

    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="font-oswald text-3xl font-bold text-[#f0ebe3]">Notifications</h1>
            <RsButton variant="ghost" size="sm" @click="markAllRead">
                Mark all read
            </RsButton>
        </div>

        <div class="rounded-xl border border-[#3d3530] bg-[#2a2520] overflow-hidden">
            <template v-if="notifications.data.length">
                <div
                    v-for="notif in notifications.data"
                    :key="notif.id"
                    class="flex items-start gap-4 border-b border-[#3d3530] p-4 last:border-0 transition-colors"
                    :class="!notif.is_read ? 'bg-[#e8750a08]' : ''"
                >
                    <!-- Unread dot -->
                    <div class="mt-1 flex-shrink-0">
                        <div
                            class="h-2 w-2 rounded-full"
                            :class="!notif.is_read ? 'bg-[#e8750a]' : 'bg-transparent'"
                        />
                    </div>

                    <!-- Actor avatar -->
                    <RsAvatar :src="notif.actor?.avatar_url" size="sm" />

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-[#f0ebe3]">
                            <span class="mr-1">{{ typeIcon[notif.type] }}</span>
                            <Link
                                :href="userShow(notif.actor?.name).url"
                                class="font-semibold text-[#e8750a] hover:underline"
                            >
                                {{ notif.actor?.name }}
                            </Link>
                            {{ typeLabel[notif.type] ?? notif.type }}
                        </p>
                        <p class="mt-0.5 text-xs text-[#6b6055]">{{ timeAgo(notif.created_at) }}</p>
                    </div>
                </div>
            </template>

            <div v-else class="py-16 text-center">
                <p class="text-3xl">🔔</p>
                <p class="mt-3 font-semibold text-[#f0ebe3]">No notifications yet</p>
                <p class="mt-1 text-sm text-[#6b6055]">When players interact with you, you'll see it here.</p>
            </div>
        </div>

        <div v-if="notifications.next_page_url" class="mt-4 flex justify-center">
            <Link
                :href="notifications.next_page_url"
                class="rounded-lg border border-[#3d3530] bg-[#2a2520] px-6 py-2.5 text-sm text-[#c4a882] transition hover:border-[#e8750a] hover:text-[#e8750a]"
            >
                Load more
            </Link>
        </div>
    </div>
</template>

<style scoped>
.font-oswald { font-family: 'Oswald', sans-serif; }
</style>