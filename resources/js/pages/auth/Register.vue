<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import RsButton from '@/components/RsButton.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineOptions({
    layout: { title: 'Create Account', description: "Join the RustStreet community. It's free, forever." },
});

const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });

function submit() {
    form.post(store().url, { onFinish: () => form.reset('password', 'password_confirmation') });
}
</script>

<template>
    <Head title="Register" />

    <form @submit.prevent="submit" class="flex flex-col gap-5">
        <div class="flex flex-col gap-2">
            <Label for="name" class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Username</Label>
            <Input id="name" v-model="form.name" type="text" required autofocus :tabindex="1" autocomplete="name" placeholder="YourRustName" class="rs-input" />
            <InputError :message="form.errors.name" />
        </div>

        <div class="flex flex-col gap-2">
            <Label for="email" class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Email Address</Label>
            <Input id="email" v-model="form.email" type="email" required :tabindex="2" autocomplete="email" placeholder="you@example.com" class="rs-input" />
            <InputError :message="form.errors.email" />
        </div>

        <div class="flex flex-col gap-2">
            <Label for="password" class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Password</Label>
            <PasswordInput id="password" v-model="form.password" required :tabindex="3" autocomplete="new-password" placeholder="Min. 8 characters" class="rs-input" />
            <InputError :message="form.errors.password" />
        </div>

        <div class="flex flex-col gap-2">
            <Label for="password_confirmation" class="text-xs font-bold uppercase tracking-wider text-[#d4b896]">Confirm Password</Label>
            <PasswordInput id="password_confirmation" v-model="form.password_confirmation" required :tabindex="4" autocomplete="new-password" placeholder="Repeat your password" class="rs-input" />
            <InputError :message="form.errors.password_confirmation" />
        </div>

        <p class="text-xs leading-relaxed text-[#5c5249]">
            By registering, you agree to our
            <TextLink href="/terms" class="text-[#ff9438] hover:underline">Terms of Service</TextLink>
            and
            <TextLink href="/privacy" class="text-[#ff9438] hover:underline">Privacy Policy</TextLink>.
        </p>

        <RsButton type="submit" variant="primary" size="lg" :loading="form.processing" class="mt-2 w-full" :tabindex="5">
            {{ form.processing ? 'Creating account...' : 'Create Account →' }}
        </RsButton>

        <p class="text-center text-sm text-[#8a7e72]">
            Already have an account?
            <TextLink :href="login().url" :tabindex="6" class="font-semibold text-[#ff9438] hover:underline">Sign in</TextLink>
        </p>
    </form>
</template>

<style scoped>
:deep(.rs-input) {
    background: #ffffff08 !important; border: 1.5px solid #3d3530 !important;
    color: #f5f0e8 !important; border-radius: 10px !important; padding: 11px 14px !important;
    transition: all 0.2s !important;
}
:deep(.rs-input:focus) { border-color: #ff7b1a !important; box-shadow: 0 0 0 4px #ff7b1a1f !important; background: #ffffff0d !important; }
:deep(.rs-input::placeholder) { color: #5c5249 !important; }
</style>