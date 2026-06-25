<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { ArrowLeft, RotateCcw, Trash2, FileText } from '@lucide/vue'
import RsButton from '@/components/RsButton.vue'
import { index as adminPostsIndex, restore, destroy } from '@/routes/admin/posts'
import { dashboard } from '@/routes/admin'

const props = defineProps<{
    posts: { data: any[]; next_page_url: string | null; total: number }
    tab: string
}>()

function switchTab(tab: string) {
    router.get(adminPostsIndex().url, { tab }, { preserveState: true })
}
function restorePost(id: number) {
    router.post(restore(id).url, {}, { preserveScroll: true })
}
function deletePost(id: number) {
    if (!confirm('Permanently delete this post?')) return
    router.delete(destroy(id).url, { preserveScroll: true })
}
</script>

<template>
    <Head title="Admin — Posts" />

    <div class="mx-auto max-w-4xl">
        <Link :href="dashboard().url" class="mb-4 flex items-center gap-1.5 text-sm text-[#8a7e72] transition hover:text-[#ff9438]">
            <ArrowLeft :size="15" /> Dashboard
        </Link>

        <div class="mb-6 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#ff7b1a1a]">
                <FileText :size="22" class="text-[#ff7b1a]" />
            </div>
            <h1 class="font-display text-3xl font-bold text-[#f5f0e8]">Posts <span class="text-[#8a7e72] text-xl">({{ posts.total }})</span></h1>
        </div>

        <div class="mb-5 flex gap-2 border-b border-[#3d3530]">
            <button class="border-b-2 px-4 py-2.5 text-sm font-medium transition-all" :class="tab === 'active' ? 'border-[#ff7b1a] text-[#ff9438]' : 'border-transparent text-[#8a7e72]'" @click="switchTab('active')">Active</button>
            <button class="border-b-2 px-4 py-2.5 text-sm font-medium transition-all" :class="tab === 'deleted' ? 'border-[#ff7b1a] text-[#ff9438]' : 'border-transparent text-[#8a7e72]'" @click="switchTab('deleted')">Deleted</button>
        </div>

        <div class="flex flex-col gap-3">
            <div v-for="post in posts.data" :key="post.id" class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-[#f5f0e8]">{{ post.user?.name }}</p>
                        <p class="mt-1 line-clamp-2 text-sm text-[#d4b896]">{{ post.content }}</p>
                        <p class="mt-2 text-xs text-[#5c5249]">{{ new Date(post.created_at).toLocaleString() }}</p>
                    </div>
                    <div class="flex flex-shrink-0 gap-2">
                        <RsButton v-if="tab === 'deleted'" variant="outline" size="sm" @click="restorePost(post.id)"><RotateCcw :size="13" /></RsButton>
                        <RsButton variant="ghost" size="sm" @click="deletePost(post.id)"><Trash2 :size="13" /></RsButton>
                    </div>
                </div>
            </div>
            <div v-if="!posts.data.length" class="rounded-2xl border border-[#3d3530] bg-gradient-to-br from-[#2a2520] to-[#221e1a] py-16 text-center text-[#8a7e72]">
                No posts found.
            </div>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
</style>