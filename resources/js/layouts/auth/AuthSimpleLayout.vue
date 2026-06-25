<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{ title?: string; description?: string }>();
</script>

<template>
    <div class="flex min-h-svh font-sans">
        <!-- Left: form panel -->
        <div class="relative flex w-full max-w-[460px] flex-shrink-0 flex-col overflow-hidden border-r border-[#3d3530] bg-gradient-to-b from-[#1a1714] to-[#100e0c] p-10">
            <!-- Ambient glow -->
            <div class="pointer-events-none absolute -left-32 -top-32 h-72 w-72 rounded-full bg-[#ff7b1a] opacity-[0.08] blur-3xl" />

            <Link href="/" class="relative z-10 mb-12 flex items-center gap-2.5 no-underline">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[#ff9438] to-[#e8650a] text-lg shadow-lg shadow-[#ff7b1a44]">☢</span>
                <span class="font-display text-xl font-semibold tracking-wide">
                    <span class="text-gradient-fire">RUST</span><span class="text-[#f5f0e8]">STREET</span>
                </span>
            </Link>

            <div class="relative z-10 mb-8">
                <h1 class="font-display text-3xl font-bold leading-tight text-[#f5f0e8]">{{ title }}</h1>
                <p v-if="description" class="mt-2 text-sm leading-relaxed text-[#8a7e72]">{{ description }}</p>
            </div>

            <div class="relative z-10">
                <slot />
            </div>
        </div>

        <!-- Right: hero -->
        <div class="relative hidden flex-1 items-center justify-center overflow-hidden bg-gradient-to-br from-[#1a1714] via-[#100e0c] to-[#2a1a0c] lg:flex">
            <img
                src="/images/auth-bg.jpg"
                alt=""
                class="absolute inset-0 h-full w-full object-cover opacity-50"
                @error="($event.target as HTMLImageElement).style.display = 'none'"
            />
            <div class="absolute inset-0 bg-gradient-to-br from-[#100e0cee] via-[#100e0c99] to-[#ff7b1a18]" />
            <div class="absolute inset-0 bg-gradient-to-t from-[#100e0c] via-transparent to-transparent" />

            <!-- Floating glow orb -->
            <div class="animate-float pointer-events-none absolute right-20 top-24 h-40 w-40 rounded-full bg-[#ff7b1a] opacity-20 blur-3xl" />

            <div class="relative z-10 max-w-lg px-12">
                <span class="mb-4 inline-block rounded-full border border-[#ff7b1a55] bg-[#ff7b1a14] px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#ff9438]">
                    ☢ Survive. Build. Dominate.
                </span>
                <h2 class="font-display text-5xl font-bold leading-[1.1] text-[#f5f0e8]">
                    The Ultimate<br />
                    <span class="text-gradient-fire">Rust Community</span><br />
                    Hub
                </h2>
                <p class="mt-6 text-lg leading-relaxed text-[#d4b896]">
                    Connect with Rust players worldwide. Build your profile, join clans, share your raids, and dominate every server.
                </p>
                <!-- <div class="mt-10 flex gap-10">
                    <div>
                        <p class="font-mono-rs text-3xl font-bold text-gradient-fire">10K+</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-[#8a7e72]">Players</p>
                    </div>
                    <div>
                        <p class="font-mono-rs text-3xl font-bold text-gradient-fire">2K+</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-[#8a7e72]">Clans</p>
                    </div>
                    <div>
                        <p class="font-mono-rs text-3xl font-bold text-gradient-fire">50K+</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-[#8a7e72]">Posts</p>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</template>

<style scoped>
.font-display { font-family: 'Oswald', sans-serif; }
.font-mono-rs { font-family: 'JetBrains Mono', monospace; }
.text-gradient-fire {
    background: linear-gradient(120deg, #ff9438, #ff7b1a 60%, #d4520a);
    -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
}
.animate-float { animation: float 5s ease-in-out infinite; }
@keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-14px)} }
</style>