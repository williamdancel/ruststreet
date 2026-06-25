<script setup lang="ts">
defineProps<{
    label: string
    error?: string
    type?: string
    placeholder?: string
    autocomplete?: string
}>()

const model = defineModel<string>()
</script>

<template>
    <div class="field">
        <label class="field-label">{{ label }}</label>
        <input
            v-bind="$attrs"
            v-model="model"
            :type="type ?? 'text'"
            :placeholder="placeholder"
            :autocomplete="autocomplete"
            class="field-input"
            :class="{ error: !!error }"
        />
        <p v-if="error" class="field-error">{{ error }}</p>
    </div>
</template>

<style scoped>
.field { display: flex; flex-direction: column; gap: 6px; }
.field-label {
    font-size: 12px;
    font-weight: 500;
    color: #c4a882;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}
.field-input {
    background: #1a1714;
    border: 1px solid #3d3530;
    border-radius: 8px;
    padding: 11px 14px;
    color: #f0ebe3;
    font-size: 14px;
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    width: 100%;
}
.field-input:focus {
    border-color: #e8750a;
    box-shadow: 0 0 0 3px #e8750a18;
}
.field-input.error { border-color: #e05555; }
.field-input::placeholder { color: #6b6055; }
.field-error { font-size: 12px; color: #e05555; }
</style>