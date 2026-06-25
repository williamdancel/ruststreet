<script setup lang="ts">
import { Head } from '@inertiajs/vue3'

const sections = [
    {
        title: '1. Acceptance of Terms',
        content: 'By creating an account or using RustStreet, you agree to these Terms and Conditions. If you do not agree, please do not use the platform.',
    },
    {
        title: '2. Eligibility',
        content: 'You must be at least 13 years old to use RustStreet. By registering, you confirm that you meet this age requirement.',
    },
    {
        title: '3. User Accounts',
        content: 'You are responsible for maintaining the confidentiality of your account credentials. You are responsible for all activity that occurs under your account. Please notify us immediately of any unauthorized use of your account.',
    },
    {
        title: '4. User Content',
        content: 'All content you post on RustStreet — including profile information, posts, comments, screenshots, and clan information — must be accurate, lawful, and respectful. You are solely responsible for the content you submit. By posting content, you grant RustStreet a non-exclusive license to display that content on the platform.',
    },
    {
        title: '5. Prohibited Conduct',
        content: 'You agree not to: post false, misleading, or defamatory content; harass, threaten, or abuse other users; post illegal content or content that violates others\' rights; attempt to gain unauthorized access to other accounts or the platform; use the platform to spam or advertise without permission; impersonate other players, clans, or individuals.',
    },
    {
        title: '6. Clans',
        content: 'Each user may own only one clan at a time. Clan leaders are responsible for managing their clan\'s content and members. RustStreet reserves the right to remove clans that violate these terms.',
    },
    {
        title: '7. Content Moderation',
        content: 'RustStreet reserves the right to remove any content that violates these terms, at our sole discretion. Repeated violations may result in account suspension or permanent ban. Users can report inappropriate content using the built-in reporting tools.',
    },
    {
        title: '8. Not Affiliated with Facepunch',
        content: 'RustStreet is an independent community platform and is not affiliated with, endorsed by, or officially connected to Facepunch Studios or the Rust game. All Rust-related trademarks belong to their respective owners.',
    },
    {
        title: '9. Limitation of Liability',
        content: 'RustStreet is provided as-is without warranties of any kind. We are not liable for any damages arising from your use of the platform, including but not limited to loss of data, account access, or community standing.',
    },
    {
        title: '10. Changes to Terms',
        content: 'We reserve the right to update these Terms at any time. Continued use of RustStreet after changes are posted constitutes acceptance of the updated Terms.',
    },
]
</script>

<template>
    <Head title="Terms & Conditions" />

    <div class="mx-auto max-w-3xl">
        <div class="mb-8">
            <h1 class="font-oswald text-4xl font-bold text-[#f0ebe3]">Terms & <span class="text-[#e8750a]">Conditions</span></h1>
            <p class="mt-2 text-sm text-[#6b6055]">Last updated: January 2026</p>
        </div>

        <div class="flex flex-col gap-4">
            <div v-for="section in sections" :key="section.title" class="rounded-xl border border-[#3d3530] bg-[#2a2520] p-6">
                <h2 class="font-oswald mb-3 text-lg font-semibold text-[#f0ebe3]">{{ section.title }}</h2>
                <p class="text-sm leading-relaxed text-[#c4a882]">{{ section.content }}</p>
            </div>
        </div>
    </div>
</template>

<style scoped>
.font-oswald { font-family: 'Oswald', sans-serif; }
</style>