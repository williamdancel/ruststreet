<script setup lang="ts">
defineProps<{ label: string }>()
const model = defineModel<number | null>()

function setRating(val: number) {
    model.value = model.value === val ? null : val
}
</script>

<template>
    <div class="flex items-center justify-between gap-3">
        <span class="text-sm text-[#d4b896]">{{ label }}</span>
        <div class="flex gap-0.5">
            <button
                v-for="i in 5"
                :key="i"
                type="button"
                class="text-lg leading-none transition-colors hover:scale-110"
                :class="(model ?? 0) >= i ? 'text-[#ff9438]' : 'text-[#3d3530] hover:text-[#524740]'"
                @click="setRating(i)"
            >★</button>
        </div>
    </div>
</template>