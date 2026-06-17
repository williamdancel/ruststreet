<script setup lang="ts">
defineProps<{
    value: number
    showEmpty?: boolean
}>()
</script>

<template>
    <div class="skill-stars">
        <span
            v-for="i in 5"
            :key="i"
            class="star"
            :class="{ filled: i <= value, empty: i > value }"
        >★</span>
    </div>
</template>

<style scoped>
.skill-stars { display: flex; gap: 3px; }
.star { font-size: 16px; transition: color 0.15s; }
.star.filled { color: #e8750a; }
.star.empty  { color: #3d3530; }
</style>