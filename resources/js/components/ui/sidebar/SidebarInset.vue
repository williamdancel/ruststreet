<script setup lang="ts">
import type { HTMLAttributes } from "vue"
import { cn } from "@/lib/utils"

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <main
    data-slot="sidebar-inset"
    :class="cn(
      'relative flex w-full flex-1 flex-col rs-canvas',
      'md:peer-data-[variant=inset]:m-2 md:peer-data-[variant=inset]:ml-0 md:peer-data-[variant=inset]:rounded-xl md:peer-data-[variant=inset]:shadow-sm md:peer-data-[variant=inset]:peer-data-[state=collapsed]:ml-2',
      props.class,
    )"
  >
    <slot />
  </main>
</template>

<style>
.rs-canvas {
    background-color: #100e0c;
    background-image:
        radial-gradient(ellipse 70% 50% at 25% 0%, rgba(255, 123, 26, 0.10), transparent 60%),
        radial-gradient(ellipse 50% 40% at 100% 100%, rgba(255, 123, 26, 0.06), transparent 60%);
    background-attachment: fixed;
    min-height: 100vh;
}
</style>