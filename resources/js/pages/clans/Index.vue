<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import { show as clanShow, create as clanCreate,index as clansIndex } from '@/routes/clans'

const props = defineProps<{
    clans: { data: any[]; next_page_url: string | null; total: number }
    query: string | null
}>()

const page = usePage()
const auth = computed(() => (page.props.auth as any)?.user)
const search = ref(props.query ?? '')

function doSearch() {
    router.get(clansIndex().url, { q: search.value }, { preserveState: true, replace: true })
}
</script>

<template>
    <Head title="Clans" />

    <div class="mx-auto max-w-6xl">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="font-oswald text-3xl font-bold text-[#f0ebe3]">Clans</h1>
                <p class="mt-1 text-sm text-[#6b6055]">{{ clans.total }} clans on RustStreet</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search clans..."
                        class="w-64 rounded-xl border border-[#3d3530] bg-[#2a2520] py-2.5 pl-10 pr-4 text-sm text-[#f0ebe3] placeholder-[#6b6055] outline-none transition focus:border-[#e8750a]"
                        @keyup.enter="doSearch"
                    />
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#6b6055]">⌕</span>
                </div>
                <Link
                    v-if="auth"
                    :href="clanCreate().url"
                    class="rounded-xl bg-[#e8750a] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#cf6608]"
                >
                    + Create Clan
                </Link>
            </div>
        </div>

        <!-- Grid -->
        <div v-if="clans.data.length" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <Link
                v-for="clan in clans.data"
                :key="clan.id"
                :href="clanShow(clan.slug).url"
                class="group overflow-hidden rounded-xl border border-[#3d3530] bg-[#2a2520] no-underline transition-all hover:border-[#e8750a44] hover:shadow-lg hover:shadow-[#e8750a08]"
            >
                <!-- Banner -->
                <div
                    class="relative h-28 bg-[#1a1714] bg-cover bg-center"
                    :style="clan.background_url ? `background-image: url(${clan.background_url})` : ''"
                >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#2a2520] to-transparent" />
                    <!-- Avatar -->
                    <div class="absolute -bottom-6 left-4">
                        <img
                            :src="clan.avatar_url ?? '/images/default-clan-avatar.png'"
                            :alt="clan.name"
                            class="h-14 w-14 rounded-xl border-2 border-[#e8750a] object-cover shadow-lg"
                        />
                    </div>
                </div>

                <div class="px-4 pb-4 pt-8">
                    <p class="font-oswald text-lg font-semibold text-[#f0ebe3] group-hover:text-[#e8750a] transition-colors">
                        {{ clan.name }}
                    </p>
                    <p v-if="clan.description" class="mt-1 line-clamp-2 text-xs text-[#6b6055]">
                        {{ clan.description }}
                    </p>

                    <div class="mt-3 flex items-center justify-between border-t border-[#3d3530] pt-3">
                        <div class="flex items-center gap-1 text-xs text-[#6b6055]">
                            <span class="text-[#e8750a]">👥</span>
                            {{ clan.active_members_count ?? 0 }} members
                        </div>
                        <div class="flex items-center gap-1 text-xs text-[#c4a882]">
                            by {{ clan.owner?.name }}
                        </div>
                    </div>
                </div>
            </Link>
        </div>

        <!-- Empty -->
        <div v-else class="rounded-xl border border-[#3d3530] bg-[#2a2520] py-20 text-center">
            <p class="text-4xl">🛡</p>
            <p class="mt-3 font-semibold text-[#f0ebe3]">No clans found</p>
            <p class="mt-1 text-sm text-[#6b6055]">Be the first to create one!</p>
        </div>

        <!-- Load more -->
        <div v-if="clans.next_page_url" class="mt-6 flex justify-center">
            <Link
                :href="clans.next_page_url"
                class="rounded-lg border border-[#3d3530] bg-[#2a2520] px-6 py-2.5 text-sm text-[#c4a882] transition hover:border-[#e8750a] hover:text-[#e8750a]"
            >
                Load more clans
            </Link>
        </div>
    </div>
</template>

<style scoped>
.font-oswald { font-family: 'Oswald', sans-serif; }
</style>