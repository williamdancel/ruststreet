<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ArrowLeft, Ban, RotateCcw, Trash2, Users } from '@lucide/vue'
import RsAvatar from '@/components/RsAvatar.vue'
import RsButton from '@/components/RsButton.vue'
import { ban, unban, destroy, index as adminUsersIndex } from '@/routes/admin/users'
import { dashboard } from '@/routes/admin'

const props = defineProps<{
    users: { data: any[]; next_page_url: string | null; total: number }
    tab: string
}>()

function switchTab(tab: string) {
    router.get(adminUsersIndex().url, { tab }, { preserveState: true })
}

function banUser(id: number) {
    if (!confirm('Ban this user?')) return
    router.post(ban(id).url, {}, { preserveScroll: true })
}
function unbanUser(id: number) {
    router.post(unban(id).url, {}, { preserveScroll: true })
}
function deleteUser(id: number) {
    if (!confirm('Permanently delete this user? This cannot be undone.')) return
    router.delete(destroy(id).url, { preserveScroll: true })
}
</script>

<template>
    <Head title="Admin — Players" />

    <div class="mx-auto max-w-5xl">
        <Link :href="dashboard().url" class="mb-4 flex items-center gap-1.5 text-sm text-[#8a7e72] transition hover:text-[#ff9438]">
            <ArrowLeft :size="15" /> Dashboard
        </Link>

        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#3b82f61a]">
                <Users :size="22" class="text-[#3b82f6]" />
            </div>
            <h1 class="font-display text-3xl font-bold text-[#f5f0e8]">Players <span class="text-[#8a7e72] text-xl">({{ users.total }})</span></h1>
        </div>

        <!-- Tabs -->
        <div class="mb-5 flex gap-2 border-b border-[#3d3530]">
            <button
                class="border-b-2 px-4 py-2.5 text-sm font-medium transition-all"
                :class="tab === 'active' ? 'border-[#ff7b1a] text-[#ff9438]' : 'border-transparent text-[#8a7e72]'"
                @click="switchTab('active')"
            >Active</button>
            <button
                class="border-b-2 px-4 py-2.5 text-sm font-medium transition-all"
                :class="tab === 'deleted' ? 'border-[#ff7b1a] text-[#ff9438]' : 'border-transparent text-[#8a7e72]'"
                @click="switchTab('deleted')"
            >Deleted</button>
        </div>

        <div class="overflow-hidden rounded-2xl border border-[#3d3530]">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#3d3530] bg-[#100e0c]">
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#8a7e72]">Player</th>
                        <th class="hidden px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#8a7e72] sm:table-cell">UID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#8a7e72]">Status</th>
                        <th class="hidden px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#8a7e72] sm:table-cell">Joined</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-[#8a7e72]">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="user in users.data" :key="user.id" class="border-b border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] last:border-0 hover:bg-[#3d3530]/30 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <RsAvatar :src="user.avatar_url" size="sm" />
                                <div>
                                    <p class="font-semibold text-[#f5f0e8]">{{ user.name }}</p>
                                    <p class="text-xs text-[#8a7e72]">{{ user.email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="hidden px-4 py-3 font-mono-rs text-xs text-[#8a7e72] sm:table-cell">{{ user.ruststreet_uid }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold" :class="tab === 'deleted' || user.status === 'banned' ? 'bg-[#ef444414] text-[#ef4444] border border-[#ef444444]' : 'bg-[#22c55e14] text-[#22c55e] border border-[#22c55e44]'">
                                {{ tab === 'deleted' ? 'Deleted' : user.status }}
                            </span>
                        </td>
                        <td class="hidden px-4 py-3 text-xs text-[#8a7e72] sm:table-cell">{{ new Date(user.created_at).toLocaleDateString() }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <RsButton v-if="tab === 'active' && user.status !== 'banned'" variant="danger" size="sm" @click="banUser(user.id)">
                                    <Ban :size="13" /> Ban
                                </RsButton>
                                <RsButton v-if="tab === 'deleted'" variant="outline" size="sm" @click="unbanUser(user.id)">
                                    <RotateCcw :size="13" /> Restore
                                </RsButton>
                                <RsButton variant="ghost" size="sm" @click="deleteUser(user.id)">
                                    <Trash2 :size="13" />
                                </RsButton>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div v-if="!users.data.length" class="py-16 text-center text-[#8a7e72]">No users found.</div>
        </div>

        <div v-if="users.next_page_url" class="mt-4 flex justify-center">
            <Link :href="users.next_page_url" class="rounded-xl border border-[#3d3530] px-6 py-2.5 text-sm text-[#d4b896] transition hover:border-[#ff7b1a66] hover:text-[#ff9438]">
                Load more
            </Link>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
.font-mono-rs { font-family: 'JetBrains Mono', monospace; }
</style>