<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import RsAvatar from '@/components/RsAvatar.vue'
import { show as userShow } from '@/routes/users'
import { index as playersIndex } from '@/routes/players'

const props = defineProps<{
    players: { data: any[]; next_page_url: string | null; total: number }
    query: string | null
}>()

const search = ref(props.query ?? '')

function doSearch() {
    router.get(playersIndex().url, { q: search.value }, { preserveState: true, replace: true })
}

const hoursLabel: Record<string, string> = {
    under_100: '<100h', '100_500': '100-500h', '500_1000': '500-1k h',
    '1000_2000': '1-2k h', '2000_5000': '2-5k h', '5000_plus': '5k+ h',
}
</script>

<template>
    <Head title="Players" />

    <div class="mx-auto max-w-6xl">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="font-oswald text-3xl font-bold text-[#f0ebe3]">Players</h1>
                <p class="mt-1 text-sm text-[#6b6055]">{{ players.total }} players on RustStreet</p>
            </div>
            <div class="relative">
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search by name, UID, tag..."
                    class="w-72 rounded-xl border border-[#3d3530] bg-[#2a2520] py-2.5 pl-10 pr-4 text-sm text-[#f0ebe3] placeholder-[#6b6055] outline-none transition focus:border-[#e8750a]"
                    @keyup.enter="doSearch"
                />
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#6b6055]">⌕</span>
            </div>
        </div>

        <!-- Grid -->
        <div v-if="players.data.length" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <Link
                v-for="player in players.data"
                :key="player.id"
                :href="userShow(player.name).url"
                class="group relative overflow-hidden rounded-xl border border-[#3d3530] bg-[#2a2520] p-5 no-underline transition-all hover:border-[#e8750a44] hover:shadow-lg hover:shadow-[#e8750a08]"
            >
                <!-- Background glow on hover -->
                <div class="absolute inset-0 bg-gradient-to-br from-[#e8750a08] to-transparent opacity-0 transition-opacity group-hover:opacity-100" />

                <div class="relative flex flex-col items-center gap-3 text-center">
                    <RsAvatar
                        :src="player.avatar_url"
                        :alt="player.name"
                        size="xl"
                        ring
                    />

                    <div>
                        <p class="font-oswald text-lg font-semibold text-[#f0ebe3] group-hover:text-[#e8750a] transition-colors">
                            {{ player.name }}
                        </p>
                        <p class="font-mono text-xs text-[#6b6055]">{{ player.ruststreet_uid }}</p>
                        <p v-if="player.profile?.game_tag" class="mt-1 text-xs text-[#c4a882]">
                            {{ player.profile.game_tag }}
                        </p>
                    </div>

                    <!-- Role tags -->
                    <div v-if="player.profile?.roles?.length" class="flex flex-wrap justify-center gap-1">
                        <span
                            v-for="role in player.profile.roles.slice(0, 3)"
                            :key="role"
                            class="rounded-full bg-[#3d3530] px-2 py-0.5 text-[10px] font-medium capitalize text-[#c4a882]"
                        >
                            {{ role }}
                        </span>
                    </div>

                    <!-- Stats row -->
                    <div class="flex w-full items-center justify-around border-t border-[#3d3530] pt-3">
                        <div class="text-center">
                            <p class="font-mono text-sm font-bold text-[#e8750a]">
                                {{ player.profile?.total_followers ?? 0 }}
                            </p>
                            <p class="text-[10px] text-[#6b6055]">Followers</p>
                        </div>
                        <div class="text-center">
                            <p class="font-mono text-sm font-bold text-[#e8750a]">
                                {{ player.profile?.total_posts ?? 0 }}
                            </p>
                            <p class="text-[10px] text-[#6b6055]">Posts</p>
                        </div>
                        <div v-if="player.player_stat?.hours_played" class="text-center">
                            <p class="font-mono text-sm font-bold text-[#e8750a]">
                                {{ hoursLabel[player.player_stat.hours_played] ?? '?' }}
                            </p>
                            <p class="text-[10px] text-[#6b6055]">Hours</p>
                        </div>
                    </div>
                </div>
            </Link>
        </div>

        <!-- Empty -->
        <div v-else class="rounded-xl border border-[#3d3530] bg-[#2a2520] py-20 text-center">
            <p class="text-4xl">👥</p>
            <p class="mt-3 font-semibold text-[#f0ebe3]">No players found</p>
            <p class="mt-1 text-sm text-[#6b6055]">Try a different search term.</p>
        </div>

        <!-- Load more -->
        <div v-if="players.next_page_url" class="mt-6 flex justify-center">
            <Link
                :href="players.next_page_url"
                class="rounded-lg border border-[#3d3530] bg-[#2a2520] px-6 py-2.5 text-sm text-[#c4a882] transition hover:border-[#e8750a] hover:text-[#e8750a]"
            >
                Load more players
            </Link>
        </div>
    </div>
</template>

<style scoped>
.font-oswald { font-family: 'Oswald', sans-serif; }
</style>