<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
</script>

<template>
    <Head title="About RustStreet" />

    <div class="mx-auto max-w-3xl">
        <div class="mb-8">
            <h1 class="font-oswald text-4xl font-bold text-[#f0ebe3]">About <span class="text-[#e8750a]">RustStreet</span></h1>
            <p class="mt-2 text-[#6b6055]">The community hub built by Rust players, for Rust players.</p>
        </div>

        <div class="flex flex-col gap-6">
            <div class="rounded-xl border border-[#3d3530] bg-[#2a2520] p-6">
                <div class="mb-3 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#e8750a22] text-xl">☢</span>
                    <h2 class="font-oswald text-xl font-semibold text-[#f0ebe3]">What is RustStreet?</h2>
                </div>
                <p class="text-sm leading-relaxed text-[#c4a882]">
                    RustStreet is an independent community platform for players of the survival game Rust. It provides a space where players can build profiles, showcase their skills, find clans, recruit members, and share their in-game experiences with the broader Rust community.
                </p>
            </div>

            <div class="rounded-xl border border-[#3d3530] bg-[#2a2520] p-6">
                <div class="mb-3 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#e8750a22] text-xl">⚠️</span>
                    <h2 class="font-oswald text-xl font-semibold text-[#f0ebe3]">Not Affiliated with Facepunch</h2>
                </div>
                <p class="text-sm leading-relaxed text-[#c4a882]">
                    RustStreet is not affiliated with, endorsed by, or in any way officially connected to Facepunch Studios, the creators of Rust. All game-related trademarks and copyrights belong to Facepunch Studios. This is a fan-made community platform created independently by Rust enthusiasts.
                </p>
            </div>

            <div class="rounded-xl border border-[#3d3530] bg-[#2a2520] p-6">
                <div class="mb-3 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#e8750a22] text-xl">🎯</span>
                    <h2 class="font-oswald text-xl font-semibold text-[#f0ebe3]">Our Mission</h2>
                </div>
                <p class="text-sm leading-relaxed text-[#c4a882]">
                    We built RustStreet to solve a simple problem — the Rust community is massive and passionate, but scattered. Finding teammates, clans, or just sharing your best raid story shouldn't be hard. RustStreet brings it all together in one place.
                </p>
            </div>

            <div class="rounded-xl border border-[#3d3530] bg-[#2a2520] p-6">
                <div class="mb-3 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#e8750a22] text-xl">🔧</span>
                    <h2 class="font-oswald text-xl font-semibold text-[#f0ebe3]">Features</h2>
                </div>
                <ul class="flex flex-col gap-2 text-sm text-[#c4a882]">
                    <li class="flex items-start gap-2"><span class="mt-0.5 text-[#e8750a]">→</span> Player profiles with Rust-specific stats, skills, and screenshots</li>
                    <li class="flex items-start gap-2"><span class="mt-0.5 text-[#e8750a]">→</span> Clan profiles, recruitment pages, and member management</li>
                    <li class="flex items-start gap-2"><span class="mt-0.5 text-[#e8750a]">→</span> Community feed for sharing experiences, recruiting, and finding clans</li>
                    <li class="flex items-start gap-2"><span class="mt-0.5 text-[#e8750a]">→</span> Follow system to stay connected with other players</li>
                    <li class="flex items-start gap-2"><span class="mt-0.5 text-[#e8750a]">→</span> Content moderation and reporting tools for a safe community</li>
                </ul>
            </div>
        </div>
    </div>
</template>

<style scoped>
.font-oswald { font-family: 'Oswald', sans-serif; }
</style>