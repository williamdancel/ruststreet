<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { update as passwordUpdate } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Reset Password',
        description: 'Choose a strong new password for your account.',
    },
});

const props = defineProps<{
    token: string;
    email: string;
}>();

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

function submit() {
    form.post(passwordUpdate().url, {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head title="Reset Password" />

    <form @submit.prevent="submit" class="flex flex-col gap-5">
        <div class="flex flex-col gap-2">
            <Label
                for="email"
                class="text-xs font-medium uppercase tracking-wider text-[#c4a882]"
            >
                Email Address
            </Label>
            <Input
                id="email"
                v-model="form.email"
                type="email"
                required
                autofocus
                autocomplete="email"
                class="rs-input"
            />
            <InputError :message="form.errors.email" />
        </div>

        <div class="flex flex-col gap-2">
            <Label
                for="password"
                class="text-xs font-medium uppercase tracking-wider text-[#c4a882]"
            >
                New Password
            </Label>
            <PasswordInput
                id="password"
                v-model="form.password"
                required
                autocomplete="new-password"
                placeholder="Min. 8 characters"
                class="rs-input"
            />
            <InputError :message="form.errors.password" />
        </div>

        <div class="flex flex-col gap-2">
            <Label
                for="password_confirmation"
                class="text-xs font-medium uppercase tracking-wider text-[#c4a882]"
            >
                Confirm New Password
            </Label>
            <PasswordInput
                id="password_confirmation"
                v-model="form.password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Repeat your new password"
                class="rs-input"
            />
            <InputError :message="form.errors.password_confirmation" />
        </div>

        <Button
            type="submit"
            :disabled="form.processing"
            class="rs-btn-primary mt-2 w-full"
        >
            <Spinner v-if="form.processing" class="mr-2" />
            {{ form.processing ? 'Resetting...' : 'Reset Password →' }}
        </Button>
    </form>
</template>

<style scoped>
:deep(.rs-input) {
    background: #1a1714 !important;
    border-color: #3d3530 !important;
    color: #f0ebe3 !important;
    border-radius: 8px !important;
    padding:10px;
}
:deep(.rs-input:focus) {
    border-color: #e8750a !important;
    box-shadow: 0 0 0 3px #e8750a18 !important;
}
:deep(.rs-input::placeholder) { color: #6b6055 !important; }
:deep(.rs-btn-primary) {
    background: #e8750a !important;
    color: #fff !important;
    border: none !important;
    font-weight: 600 !important;
    font-size: 15px !important;
    padding: 12px !important;
    border-radius: 8px !important;
    transition: background 0.2s !important;
}
:deep(.rs-btn-primary:hover:not(:disabled)) { background: #cf6608 !important; }
:deep(.rs-btn-primary:disabled) { opacity: 0.6 !important; }
</style>