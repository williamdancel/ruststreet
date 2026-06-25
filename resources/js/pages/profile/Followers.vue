<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ArrowLeft, Users, UserMinus, UserPlus } from '@lucide/vue'
import RsAvatar from '@/components/RsAvatar.vue'
import { show as userShow, follow, unfollow } from '@/routes/users'

const props = defineProps<{
    profileUser: any
    followers: { data: any[]; next_page_url: string | null; total: number }
    followingIds: number[]
}>()

</script>

<template>
    <Head :title="`${profileUser.name}'s Followers`" />

    <div class="mx-auto max-w-2xl">
        <Link :href="userShow(profileUser.name).url" class="mb-4 flex items-center gap-1.5 text-sm text-[#8a7e72] transition hover:text-[#ff9438]">
            <ArrowLeft :size="15" /> Back to {{ profileUser.name }}
        </Link>

        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#3b82f61a]">
                <Users :size="22" class="text-[#3b82f6]" />
            </div>
            <h1 class="font-display text-2xl font-bold text-[#f5f0e8]">
                {{ profileUser.name }}'s Followers <span class="text-[#8a7e72] text-lg">({{ followers.total }})</span>
            </h1>
        </div>

        <div class="flex flex-col gap-2">
            <template v-if="followers.data.length">
                <div
                    v-for="follower in followers.data"
                    :key="follower.id"
                    class="flex items-center gap-3 rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-4"
                >
                    <Link :href="userShow(follower.name).url" class="flex flex-1 items-center gap-3 no-underline">
                        <RsAvatar :src="follower.avatar_url" :alt="follower.name" size="md" />
                        <div>
                            <p class="font-semibold text-[#f5f0e8] hover:text-[#ff9438] transition-colors">{{ follower.name }}</p>
                            <p v-if="follower.profile?.game_tag" class="text-xs text-[#8a7e72]">{{ follower.profile.game_tag }}</p>
                        </div>
                    </Link>
                </div>
            </template>

            <div v-else class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] py-16 text-center text-[#8a7e72]">
                No followers yet.
            </div>
        </div>

        <div v-if="followers.next_page_url" class="mt-4 flex justify-center">
            <Link :href="followers.next_page_url" class="rounded-xl border border-[#3d3530] px-6 py-2.5 text-sm text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]">
                Load more
            </Link>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
</style>