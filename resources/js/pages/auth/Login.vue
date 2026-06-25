<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import RsButton from '@/components/RsButton.vue';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request as passwordRequest } from '@/routes/password';

defineOptions({
    layout: { title: 'Welcome Back', description: 'Sign in to your RustStreet account to continue your journey.' },
});

defineProps<{ status?: string; canResetPassword: boolean }>();

const form = useForm({ email: '', password: '', remember: false });

function submit() {
    form.post(store().url, { onFinish: () => form.reset('password') });
}
</script>

<template>
    <Head title="Log in" />

    <div v-if="status" class="mb-5 animate-fade-up rounded-xl border border-green-700/50 bg-green-950/60 px-4 py-3 text-sm font-medium text-green-400">
        {{ status }}
    </div>

    <form @submit.prevent="submit" class="flex flex-col gap-5">
        <div class="flex flex-col gap-2">
            <Label for="email" class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Email Address</Label>
            <Input id="email" v-model="form.email" type="email" required autofocus :tabindex="1" autocomplete="email" placeholder="you@example.com" class="rs-input" />
            <InputError :message="form.errors.email" />
        </div>

        <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between">
                <Label for="password" class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Password</Label>
                <TextLink v-if="canResetPassword" :href="passwordRequest().url" class="text-xs font-medium text-[#ff9438] hover:underline" :tabindex="5">
                    Forgot password?
                </TextLink>
            </div>
            <PasswordInput id="password" v-model="form.password" required :tabindex="2" autocomplete="current-password" placeholder="••••••••" class="rs-input" />
            <InputError :message="form.errors.password" />
        </div>

        <Label for="remember" class="flex cursor-pointer items-center gap-3">
            <Checkbox id="remember" v-model:checked="form.remember" :tabindex="3" class="rs-checkbox" />
            <span class="text-sm text-[#8a7e72]">Remember me</span>
        </Label>

        <RsButton type="submit" variant="primary" size="lg" :loading="form.processing" class="mt-2 w-full">
            {{ form.processing ? 'Signing in...' : 'Sign In →' }}
        </RsButton>

        <p class="text-center text-sm text-[#8a7e72]">
            Don't have an account?
            <TextLink :href="register().url" :tabindex="6" class="font-semibold text-[#ff9438] hover:underline">Create one</TextLink>
        </p>
    </form>
</template>

<style scoped>
:deep(.rs-input) {
    background: #ffffff08 !important;
    border: 1.5px solid #3d3530 !important;
    color: #f5f0e8 !important;
    border-radius: 10px !important;
    padding: 11px 14px !important;
    transition: all 0.2s !important;
}
:deep(.rs-input:focus) {
    border-color: #ff7b1a !important;
    box-shadow: 0 0 0 4px #ff7b1a1f !important;
    background: #ffffff0d !important;
}
:deep(.rs-input::placeholder) { color: #5c5249 !important; }
:deep(.rs-checkbox) { border-color: #524740 !important; }
:deep(.rs-checkbox[data-state="checked"]) { background: #ff7b1a !important; border-color: #ff7b1a !important; }
.animate-fade-up { animation: fade-up 0.4s ease-out; }
@keyframes fade-up { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
</style>