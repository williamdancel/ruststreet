<script setup lang="ts">
defineProps<{
    src?: string | null
    alt?: string
    size?: 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl'
    ring?: boolean
}>()

const sizes = {
    xs:  'h-6 w-6',
    sm:  'h-8 w-8',
    md:  'h-10 w-10',
    lg:  'h-14 w-14',
    xl:  'h-20 w-20',
    '2xl': 'h-28 w-28',
}
</script>

<template>
    <img
        :src="src ?? '/images/default-avatar.png'"
        :alt="alt ?? 'Avatar'"
        :class="[
            sizes[size ?? 'md'],
            'rounded-full object-cover flex-shrink-0',
            ring ? 'ring-2 ring-[#e8750a] ring-offset-2 ring-offset-[#1a1714]' : 'border border-[#3d3530]'
        ]"
    />
</template>