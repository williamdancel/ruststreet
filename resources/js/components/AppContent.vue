<script setup lang="ts">
import { computed } from 'vue';
import { SidebarInset } from '@/components/ui/sidebar';
import type { AppVariant } from '@/types';

type Props = {
    variant?: AppVariant;
    class?: string;
};

const props = withDefaults(defineProps<Props>(), {
    variant: 'sidebar',
});
const className = computed(() => props.class);
</script>

<template>
    <SidebarInset
        v-if="props.variant === 'sidebar'"
        :class="className"
        class="!bg-transparent rs-page-surface"
    >
        <slot />
    </SidebarInset>
    <main
        v-else
        class="mx-auto flex h-full w-full max-w-7xl flex-1 flex-col gap-4 rounded-xl rs-page-surface"
        :class="className"
    >
        <slot />
    </main>
</template>

<style scoped>
.rs-page-surface {
    background:
        radial-gradient(ellipse 70% 50% at 30% 0%, #ff7b1a14, transparent 60%),
        radial-gradient(ellipse 50% 40% at 100% 100%, #ff7b1a0c, transparent 60%),
        var(--rs-bg);
    min-height: 100vh;
}
</style>