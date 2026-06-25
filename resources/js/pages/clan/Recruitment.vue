<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ArrowLeft, UserPlus, Check, X, MessageSquare, Clock } from '@lucide/vue'
import RsAvatar from '@/components/RsAvatar.vue'
import RsButton from '@/components/RsButton.vue'
import { show as clanShow } from '@/routes/clans'

const props = defineProps<{
    clan: any
    applications: { data: any[]; next_page_url: string | null; total: number }
    myRole: string
}>()

function approve(id: number) {
    router.post(`/applications/${id}/approve`, {}, { preserveScroll: true })
}

function reject(id: number) {
    if (!confirm('Reject this application?')) return
    router.post(`/applications/${id}/reject`, {}, { preserveScroll: true })
}

function timeAgo(date: string): string {
    const s = Math.floor((Date.now() - new Date(date).getTime()) / 1000)
    if (s < 3600)  return `${Math.floor(s / 60)}m ago`
    if (s < 86400) return `${Math.floor(s / 3600)}h ago`
    return `${Math.floor(s / 86400)}d ago`
}

const hoursLabel: Record<string, string> = {
    under_100: '<100h', '100_500': '100-500h', '500_1000': '500-1k h',
    '1000_2000': '1-2k h', '2000_5000': '2-5k h', '5000_plus': '5k+ h',
}
</script>

<template>
    <Head title="Clan Recruitment" />

    <div class="mx-auto max-w-3xl">
        <Link :href="clanShow(clan.slug).url" class="mb-4 flex items-center gap-1.5 text-sm text-[#8a7e72] transition hover:text-[#ff9438]">
            <ArrowLeft :size="15" /> Back to {{ clan.name }}
        </Link>

        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#ff9438] to-[#e8650a] shadow-lg shadow-[#ff7b1a44]">
                <UserPlus :size="22" class="text-white" />
            </div>
            <div>
                <h1 class="font-display text-2xl font-bold text-[#f5f0e8]">Recruitment</h1>
                <p class="text-sm text-[#8a7e72]">{{ applications.total }} pending applications</p>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            <template v-if="applications.data.length">
                <div
                    v-for="app in applications.data"
                    :key="app.id"
                    class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5"
                >
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex items-start gap-3">
                            <RsAvatar :src="app.user.avatar_url" :alt="app.user.name" size="lg" ring />
                            <div>
                                <p class="font-semibold text-[#f5f0e8]">{{ app.user.name }}</p>
                                <p class="font-mono-rs text-xs text-[#8a7e72]">{{ app.user.ruststreet_uid }}</p>

                                <div class="mt-2 flex flex-wrap gap-x-3 gap-y-1 text-xs text-[#d4b896]">
                                    <span v-if="app.user.player_stat?.hours_played" class="flex items-center gap-1">
                                        <Clock :size="12" /> {{ hoursLabel[app.user.player_stat.hours_played] }}
                                    </span>
                                    <span v-if="app.user.profile?.game_tag">{{ app.user.profile.game_tag }}</span>
                                </div>

                                <div v-if="app.user.profile?.roles?.length" class="mt-2 flex flex-wrap gap-1">
                                    <span
                                        v-for="role in app.user.profile.roles.slice(0, 4)"
                                        :key="role"
                                        class="rounded-full bg-[#3d3530] px-2 py-0.5 text-[10px] font-medium capitalize text-[#d4b896]"
                                    >{{ role }}</span>
                                </div>

                                <div v-if="app.message" class="mt-3 flex items-start gap-2 rounded-xl bg-[#100e0c] p-3">
                                    <MessageSquare :size="13" class="mt-0.5 flex-shrink-0 text-[#5c5249]" />
                                    <p class="text-sm leading-relaxed text-[#d4b896]">{{ app.message }}</p>
                                </div>

                                <p class="mt-2 text-xs text-[#5c5249]">Applied {{ timeAgo(app.created_at) }}</p>
                            </div>
                        </div>

                        <div class="flex gap-2 sm:flex-col">
                            <RsButton variant="primary" size="sm" class="flex-1" @click="approve(app.id)">
                                <Check :size="14" /> Approve
                            </RsButton>
                            <RsButton variant="ghost" size="sm" class="flex-1" @click="reject(app.id)">
                                <X :size="14" /> Reject
                            </RsButton>
                        </div>
                    </div>
                </div>
            </template>

            <div v-else class="flex flex-col items-center gap-2 rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] py-16 text-center">
                <UserPlus :size="32" class="text-[#524740]" />
                <p class="font-semibold text-[#f5f0e8]">No pending applications</p>
                <p class="text-sm text-[#8a7e72]">New applications will show up here.</p>
            </div>
        </div>

        <div v-if="applications.next_page_url" class="mt-4 flex justify-center">
            <Link
                :href="applications.next_page_url"
                class="rounded-xl border border-[#3d3530] px-6 py-2.5 text-sm text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]"
            >
                Load more
            </Link>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
.font-mono-rs { font-family: 'JetBrains Mono', monospace; }
</style>