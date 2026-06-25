<script setup lang="ts">
defineProps<{
    variant?: 'primary' | 'outline' | 'ghost' | 'danger'
    size?: 'sm' | 'md' | 'lg'
    loading?: boolean
    disabled?: boolean
    type?: 'button' | 'submit' | 'reset'
}>()
</script>

<template>
    <button
        :type="type ?? 'button'"
        :disabled="disabled || loading"
        class="rs-btn group relative overflow-hidden"
        :class="[
            `rs-btn--${variant ?? 'primary'}`,
            `rs-btn--${size ?? 'md'}`,
        ]"
    >
        <span v-if="variant !== 'ghost' && variant !== 'outline'" class="shimmer" />
        <span v-if="loading" class="relative z-10">
            <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
        </span>
        <span class="relative z-10 flex items-center gap-2"><slot /></span>
    </button>
</template>

<style scoped>
.rs-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Inter', sans-serif; font-weight: 600; border-radius: 10px;
    border: none; cursor: pointer; transition: all 0.25s cubic-bezier(.2,.8,.2,1);
    white-space: nowrap; text-decoration: none; position: relative;
}
.rs-btn:disabled { opacity: 0.45; cursor: not-allowed; }

.rs-btn--sm { padding: 7px 16px; font-size: 12.5px; }
.rs-btn--md { padding: 11px 22px; font-size: 14px; }
.rs-btn--lg { padding: 14px 32px; font-size: 15.5px; }

.rs-btn--primary {
    background: linear-gradient(135deg, #ff9438, #ff7b1a 55%, #e8650a);
    color: #fff;
    box-shadow: 0 4px 14px -2px #ff7b1a55, inset 0 1px 0 #ffffff33;
}
.rs-btn--primary:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 8px 24px -4px #ff7b1a77, inset 0 1px 0 #ffffff44;
}
.rs-btn--primary:active:not(:disabled) { transform: translateY(0); }

.rs-btn--outline {
    background: #ff7b1a0d; color: #ff9438; border: 1.5px solid #ff7b1a55;
}
.rs-btn--outline:hover:not(:disabled) { background: #ff7b1a1f; border-color: #ff7b1a; box-shadow: 0 0 20px -6px #ff7b1a55; }

.rs-btn--ghost { background: #ffffff08; color: #d4b896; border: 1px solid #3d3530; }
.rs-btn--ghost:hover:not(:disabled) { border-color: #524740; color: #f5f0e8; background: #ffffff10; }

.rs-btn--danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff; box-shadow: 0 4px 14px -2px #dc262655;
}
.rs-btn--danger:hover:not(:disabled) { box-shadow: 0 8px 22px -4px #dc262677; transform: translateY(-1px); }

.shimmer {
    position: absolute; inset: 0; z-index: 1;
    background: linear-gradient(110deg, transparent 30%, #ffffff33 50%, transparent 70%);
    transform: translateX(-100%);
    transition: none;
}
.group:hover .shimmer { animation: shimmer-sweep 1.1s ease; }
@keyframes shimmer-sweep { to { transform: translateX(100%); } }
</style>