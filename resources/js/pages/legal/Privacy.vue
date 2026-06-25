<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
</script>

<template>
    <Head title="Privacy Policy" />

    <div class="mx-auto max-w-3xl">
        <div class="mb-8">
            <h1 class="font-oswald text-4xl font-bold text-[#f0ebe3]">Privacy <span class="text-[#e8750a]">Policy</span></h1>
            <p class="mt-2 text-sm text-[#6b6055]">Last updated: January 2026</p>
        </div>

        <div class="flex flex-col gap-4">
            <div class="rounded-xl border border-[#e8750a44] bg-[#e8750a11] p-4">
                <p class="text-sm font-medium text-[#e8750a]">
                    ℹ️ Important: All data on RustStreet is manually inputted by users. We do not collect or import data from Steam, Rust game servers, or any third-party services automatically.
                </p>
            </div>

            <div v-for="section in sections" :key="section.title" class="rounded-xl border border-[#3d3530] bg-[#2a2520] p-6">
                <h2 class="font-oswald mb-3 text-lg font-semibold text-[#f0ebe3]">{{ section.title }}</h2>
                <p class="text-sm leading-relaxed text-[#c4a882]">{{ section.content }}</p>
            </div>
        </div>
    </div>
</template>

<script lang="ts">
const sections = [
    {
        title: '1. Information We Collect',
        content: 'RustStreet collects only the information you voluntarily provide when creating an account or updating your profile. This includes your name, email address, username, and any profile information you choose to add such as bio, location, game tags, skills, screenshots, and social media links. We do not automatically collect any data from Rust game servers, Steam, or any external gaming platforms.',
    },
    {
        title: '2. How We Use Your Information',
        content: 'Your information is used solely to operate and improve the RustStreet platform. This includes displaying your profile to other users, enabling community features like posts, comments, and clan membership, and sending account-related emails such as email verification and password reset links. We do not sell, rent, or share your personal information with third parties for marketing purposes.',
    },
    {
        title: '3. User-Generated Content',
        content: 'All content on RustStreet — including posts, comments, profile information, clan descriptions, and screenshots — is created and submitted by users themselves. You are responsible for the accuracy of the information you provide. RustStreet does not verify or validate user-submitted data.',
    },
    {
        title: '4. Data Security',
        content: 'We implement reasonable security measures to protect your personal information from unauthorized access, alteration, or disclosure. Your password is encrypted and never stored in plain text. However, no internet transmission is completely secure, and we cannot guarantee absolute security.',
    },
    {
        title: '5. Cookies',
        content: 'RustStreet uses essential cookies to maintain your login session and ensure the platform functions correctly. We do not use advertising cookies or third-party tracking cookies.',
    },
    {
        title: '6. Data Retention',
        content: 'Your account data is retained as long as your account is active. If your account is deleted or banned, your data may be retained for a reasonable period for moderation and legal compliance purposes before permanent deletion.',
    },
    {
        title: '7. Your Rights',
        content: 'You have the right to access, update, or delete your personal information at any time through your profile settings. For account deletion requests or data inquiries, please contact us at the email listed on our Contact page.',
    },
    {
        title: '8. Changes to This Policy',
        content: 'We may update this Privacy Policy from time to time. Any significant changes will be communicated to users via email or a prominent notice on the platform.',
    },
]
</script>

<style scoped>
.font-oswald { font-family: 'Oswald', sans-serif; }
</style>