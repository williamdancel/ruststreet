<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ArrowLeft, UserCheck, UserMinus } from '@lucide/vue'
import RsAvatar from '@/components/RsAvatar.vue'
import { show as userShow, unfollow } from '@/routes/users'

const props = defineProps<{
    profileUser: any
    following: { data: any[]; next_page_url: string | null; total: number }
    followingIds: number[]
}>()

function unfollowUser(id: number) {
    router.delete(unfollow(id).url, { preserveScroll: true })
}
</script>

<template>
    <Head :title="`${profileUser.name}'s Following`" />

    <div class="mx-auto max-w-2xl">
        <Link :href="userShow(profileUser.name).url" class="mb-4 flex items-center gap-1.5 text-sm text-[#8a7e72] transition hover:text-[#ff9438]">
            <ArrowLeft :size="15" /> Back to {{ profileUser.name }}
        </Link>

        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#22c55e1a]">
                <UserCheck :size="22" class="text-[#22c55e]" />
            </div>
            <h1 class="font-display text-2xl font-bold text-[#f5f0e8]">
                {{ profileUser.name }} Follows <span class="text-[#8a7e72] text-lg">({{ following.total }})</span>
            </h1>
        </div>

        <div class="flex flex-col gap-2">
            <template v-if="following.data.length">
                <div
                    v-for="user in following.data"
                    :key="user.id"
                    class="flex items-center gap-3 rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-4"
                >
                    <Link :href="userShow(user.name).url" class="flex flex-1 items-center gap-3 no-underline">
                        <RsAvatar :src="user.avatar_url" :alt="user.name" size="md" />
                        <div>
                            <p class="font-semibold text-[#f5f0e8] hover:text-[#ff9438] transition-colors">{{ user.name }}</p>
                            <p v-if="user.profile?.game_tag" class="text-xs text-[#8a7e72]">{{ user.profile.game_tag }}</p>
                        </div>
                    </Link>
                    <button
                        class="flex items-center gap-1.5 rounded-xl border border-[#ff7b1a] bg-[#ff7b1a14] px-3.5 py-2 text-xs font-semibold text-[#ff9438] transition hover:bg-[#ef444414] hover:border-[#ef4444] hover:text-[#ef4444]"
                        @click="unfollowUser(user.id)"
                    >
                        <UserMinus :size="13" /> Unfollow
                    </button>
                </div>
            </template>

            <div v-else class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] py-16 text-center text-[#8a7e72]">
                Not following anyone yet.
            </div>
        </div>

        <div v-if="following.next_page_url" class="mt-4 flex justify-center">
            <Link :href="following.next_page_url" class="rounded-xl border border-[#3d3530] px-6 py-2.5 text-sm text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]">
                Load more
            </Link>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
</style>