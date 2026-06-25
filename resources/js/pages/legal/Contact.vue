<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
</script>

<template>
    <Head title="Contact Us" />

    <div class="mx-auto max-w-2xl">
        <div class="mb-8">
            <h1 class="font-oswald text-4xl font-bold text-[#f0ebe3]">Contact <span class="text-[#e8750a]">Us</span></h1>
            <p class="mt-2 text-[#6b6055]">We're here to help. Reach out anytime.</p>
        </div>

        <div class="flex flex-col gap-4">
            <!-- Email card -->
            <div class="rounded-xl border border-[#3d3530] bg-[#2a2520] p-8 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-[#e8750a22] text-3xl">
                    ✉
                </div>
                <h2 class="font-oswald text-xl font-semibold text-[#f0ebe3]">Email Us</h2>
                <p class="mt-2 text-sm text-[#6b6055]">For general inquiries, support, or report concerns.</p>
                <a 
                    href="mailto:ruststreet@gmail.com"
                    class="mt-4 inline-block font-mono text-lg font-semibold text-[#e8750a] hover:underline"
                >
                    ruststreet@gmail.com
                </a>
            </div>

            <!-- Response time -->
            <div class="rounded-xl border border-[#3d3530] bg-[#2a2520] p-6">
                <h2 class="font-oswald mb-4 text-lg font-semibold text-[#f0ebe3]">What to include in your email</h2>
                <ul class="flex flex-col gap-3 text-sm text-[#c4a882]">
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 text-[#e8750a]">→</span>
                        <span><strong class="text-[#f0ebe3]">Account issues:</strong> Your RustStreet UID and a description of the problem.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 text-[#e8750a]">→</span>
                        <span><strong class="text-[#f0ebe3]">Content reports:</strong> Use the in-platform report button. For urgent issues, email us with the content link.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 text-[#e8750a]">→</span>
                        <span><strong class="text-[#f0ebe3]">Data requests:</strong> Your registered email address and what data you'd like to access or delete.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 text-[#e8750a]">→</span>
                        <span><strong class="text-[#f0ebe3]">General feedback:</strong> We genuinely love hearing from the community. Tell us what to improve.</span>
                    </li>
                </ul>
            </div>

            <!-- Disclaimer -->
            <div class="rounded-xl border border-[#3d3530] bg-[#2a2520] p-5">
                <p class="text-xs leading-relaxed text-[#6b6055]">
                    RustStreet is an independent community platform not affiliated with Facepunch Studios. For issues related to the Rust game itself, please visit
                    <a href="https://rust.facepunch.com" target="_blank" class="text-[#e8750a] hover:underline">rust.facepunch.com</a>.
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>
.font-oswald { font-family: 'Oswald', sans-serif; }
</style>