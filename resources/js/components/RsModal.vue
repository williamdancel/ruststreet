<script setup lang="ts">
defineProps<{ title: string; show: boolean }>()
defineEmits(['close'])
</script>

<template>
    <Teleport to="body">
        <Transition name="modal">
            <div
                v-if="show"
                class="fixed inset-0 z-50 flex items-center justify-center p-4"
                @click.self="$emit('close')"
            >
                <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="$emit('close')" />
                <div class="relative z-10 w-full max-w-md rounded-2xl border border-[#3d3530] bg-[#1a1714] shadow-2xl">
                    <div class="flex items-center justify-between border-b border-[#3d3530] px-6 py-4">
                        <h3 class="font-oswald text-lg font-semibold text-[#f0ebe3]">{{ title }}</h3>
                        <button
                            class="flex h-8 w-8 items-center justify-center rounded-lg text-[#6b6055] transition hover:bg-[#3d3530] hover:text-[#f0ebe3]"
                            @click="$emit('close')"
                        >✕</button>
                    </div>
                    <div class="p-6">
                        <slot />
                    </div>
                    <div v-if="$slots.footer" class="flex justify-end gap-3 border-t border-[#3d3530] px-6 py-4">
                        <slot name="footer" />
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
.modal-enter-active, .modal-leave-active { transition: opacity 0.2s; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.font-oswald { font-family: 'Oswald', sans-serif; }
</style>