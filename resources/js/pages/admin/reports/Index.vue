<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ArrowLeft, Flag, Check, X, Clock } from '@lucide/vue'
import RsAvatar from '@/components/RsAvatar.vue'
import RsButton from '@/components/RsButton.vue'
import { resolve as resolveReport, dismiss as dismissReport } from '@/routes/admin/reports'
import { dashboard } from '@/routes/admin'

const props = defineProps<{
    reports: { data: any[]; next_page_url: string | null; total: number }
}>()

function resolveAction(id: number) {
    if (!confirm('Resolve this report and soft-delete the content?')) return
    router.post(resolveReport(id).url, {}, { preserveScroll: true })
}

function dismissAction(id: number) {
    router.post(dismissReport(id).url, {}, { preserveScroll: true })
}

function timeAgo(date: string): string {
    const s = Math.floor((Date.now() - new Date(date).getTime()) / 1000)
    if (s < 3600)  return `${Math.floor(s / 60)}m ago`
    if (s < 86400) return `${Math.floor(s / 3600)}h ago`
    return `${Math.floor(s / 86400)}d ago`
}

const reasonColors: Record<string, string> = {
    inappropriate_content: '#ef4444',
    harassment:            '#ef4444',
    spam:                  '#f59e0b',
    hate_speech:           '#ef4444',
    fake_profile:          '#8b5cf6',
    other:                 '#8a7e72',
}

function reportableType(type: string) {
    return type?.split('\\').pop()?.toLowerCase() ?? 'content'
}
</script>

<template>
    <Head title="Admin — Reports" />

    <div class="mx-auto max-w-4xl">
        <Link :href="dashboard().url" class="mb-4 flex items-center gap-1.5 text-sm text-[#8a7e72] transition hover:text-[#ff9438]">
            <ArrowLeft :size="15" /> Dashboard
        </Link>

        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#ef44441a]">
                <Flag :size="22" class="text-[#ef4444]" />
            </div>
            <div>
                <h1 class="font-display text-3xl font-bold text-[#f5f0e8]">Reports</h1>
                <p class="text-sm text-[#8a7e72]">{{ reports.total }} pending reports</p>
            </div>
        </div>

        <div class="flex flex-col gap-3">
            <template v-if="reports.data.length">
                <div
                    v-for="report in reports.data"
                    :key="report.id"
                    class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-5"
                >
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex items-start gap-3">
                            <RsAvatar :src="report.reporter?.avatar_url" size="sm" />
                            <div>
                                <p class="text-sm">
                                    <span class="font-semibold text-[#f5f0e8]">{{ report.reporter?.name }}</span>
                                    <span class="text-[#8a7e72]"> reported a </span>
                                    <span class="font-medium capitalize text-[#ff9438]">{{ reportableType(report.reportable_type) }}</span>
                                </p>
                                <div class="mt-1.5 flex flex-wrap items-center gap-2">
                                    <span
                                        class="rounded-full border px-2 py-0.5 text-[11px] font-semibold capitalize"
                                        :style="{ color: reasonColors[report.reason], borderColor: reasonColors[report.reason] + '44', background: reasonColors[report.reason] + '14' }"
                                    >
                                        {{ report.reason?.replace(/_/g, ' ') }}
                                    </span>
                                    <span class="flex items-center gap-1 text-xs text-[#5c5249]">
                                        <Clock :size="11" /> {{ timeAgo(report.created_at) }}
                                    </span>
                                </div>
                                <p v-if="report.notes" class="mt-2 rounded-lg bg-[#100e0c] p-2.5 text-xs italic leading-relaxed text-[#d4b896]">
                                    "{{ report.notes }}"
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <RsButton variant="danger" size="sm" @click="resolveAction(report.id)">
                                <Check :size="13" /> Resolve & Delete
                            </RsButton>
                            <RsButton variant="ghost" size="sm" @click="dismissAction(report.id)">
                                <X :size="13" /> Dismiss
                            </RsButton>
                        </div>
                    </div>
                </div>
            </template>

            <div v-else class="flex flex-col items-center gap-2 rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] py-16 text-center">
                <Check :size="32" class="text-[#22c55e]" />
                <p class="font-semibold text-[#f5f0e8]">No pending reports</p>
                <p class="text-sm text-[#8a7e72]">The community is clean!</p>
            </div>
        </div>

        <div v-if="reports.next_page_url" class="mt-4 flex justify-center">
            <Link :href="reports.next_page_url" class="rounded-xl border border-[#3d3530] px-6 py-2.5 text-sm text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]">
                Load more
            </Link>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
</style>