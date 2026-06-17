<script setup lang="ts">
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()
const flash = computed(() => page.props.flash as any)
</script>

<template>
    <div v-if="flash?.success" class="flash flash-success">
        ✓ {{ flash.success }}
    </div>
    <div v-if="flash?.error" class="flash flash-error">
        ✕ {{ flash.error }}
    </div>
</template>

<style scoped>
.flash {
    position: fixed;
    top: 80px; right: 20px;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    z-index: 500;
    animation: slideIn 0.3s ease;
    box-shadow: 0 4px 16px #0006;
}
.flash-success {
    background: #1a3a1a;
    border: 1px solid #4caf50;
    color: #81c784;
}
.flash-error {
    background: #3a1a1a;
    border: 1px solid #e05555;
    color: #ef9a9a;
}
@keyframes slideIn {
    from { opacity: 0; transform: translateX(20px); }
    to   { opacity: 1; transform: translateX(0); }
}
</style>