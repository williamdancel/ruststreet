<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'
import { ShieldAlert, Save } from '@lucide/vue'
import InputError from '@/components/InputError.vue'
import PasswordInput from '@/components/PasswordInput.vue'
import { Label } from '@/components/ui/label'
import RsButton from '@/components/RsButton.vue'

defineOptions({
    layout: {
        title: 'Change Your Password',
        description: 'For security, you must set a new password before continuing.',
    },
})

const form = useForm({
    password: '',
    password_confirmation: '',
})

function submit() {
    form.post('/password/change', {
        onFinish: () => form.reset(),
    })
}
</script>

<template>
    <Head title="Change Password" />

    <div class="mb-5 flex items-center gap-3 rounded-xl border border-[#ff7b1a44] bg-[#ff7b1a0d] p-4">
        <ShieldAlert :size="20" class="flex-shrink-0 text-[#ff9438]" />
        <p class="text-sm text-[#d4b896]">
            You're using a default admin password. Please set a new one to secure your account.
        </p>
    </div>

    <form @submit.prevent="submit" class="flex flex-col gap-5">
        <div class="flex flex-col gap-2">
            <Label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">New Password</Label>
            <PasswordInput v-model="form.password" required autofocus autocomplete="new-password" placeholder="Min. 8 characters" class="rs-input" />
            <InputError :message="form.errors.password" />
        </div>

        <div class="flex flex-col gap-2">
            <Label class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Confirm New Password</Label>
            <PasswordInput v-model="form.password_confirmation" required autocomplete="new-password" placeholder="Repeat your new password" class="rs-input" />
            <InputError :message="form.errors.password_confirmation" />
        </div>

        <RsButton type="submit" variant="primary" size="lg" :loading="form.processing" class="mt-2 w-full">
            <Save :size="16" /> {{ form.processing ? 'Saving...' : 'Set New Password' }}
        </RsButton>
    </form>
</template>

<style scoped>
:deep(.rs-input) {
    background: #ffffff08 !important;
    border: 1.5px solid #3d3530 !important;
    color: #f5f0e8 !important;
    border-radius: 10px !important;
    padding: 11px 14px !important;
}
:deep(.rs-input:focus) {
    border-color: #ff7b1a !important;
    box-shadow: 0 0 0 4px #ff7b1a1f !important;
}
</style>