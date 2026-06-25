<script setup lang="ts">
defineProps<{ value: number; showEmpty?: boolean }>()
</script>

<template>
    <div class="flex gap-0.5">
        <span
            v-for="i in 5"
            :key="i"
            class="text-base leading-none transition-colors"
            :class="i <= value ? 'text-[#e8750a]' : 'text-[#3d3530]'"
        >★</span>
    </div>
</template>