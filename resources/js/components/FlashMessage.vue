<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()
const flash = computed(() => page.props.flash as any)
const visible = ref(true)

watch(flash, () => { visible.value = true })
</script>

<template>
    <Transition name="flash">
        <div
            v-if="visible && (flash?.success || flash?.error)"
            class="fixed right-5 top-20 z-[200] max-w-sm"
        >
            <div
                class="flex items-start gap-3 rounded-xl border px-4 py-3 shadow-2xl"
                :class="flash?.success
                    ? 'border-green-800 bg-green-950 text-green-400'
                    : 'border-red-800 bg-red-950 text-red-400'"
            >
                <span class="mt-0.5 text-lg">{{ flash?.success ? '✓' : '✕' }}</span>
                <div class="flex-1">
                    <p class="text-sm font-medium">{{ flash?.success ?? flash?.error }}</p>
                </div>
                <button
                    class="ml-2 text-xs opacity-60 hover:opacity-100"
                    @click="visible = false"
                >✕</button>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.flash-enter-active { transition: all 0.3s ease; }
.flash-leave-active { transition: all 0.3s ease; }
.flash-enter-from { opacity: 0; transform: translateX(20px); }
.flash-leave-to   { opacity: 0; transform: translateX(20px); }
</style>