<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { email as passwordEmail } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Forgot Password',
        description: "Enter your email and we'll send you a reset link.",
    },
});

defineProps<{ status?: string }>();

const form = useForm({ email: '' });

function submit() {
    form.post(passwordEmail().url);
}
</script>

<template>
    <Head title="Forgot Password" />

    <div
        v-if="status"
        class="mb-4 rounded-lg border border-green-800 bg-green-950 px-4 py-3 text-sm text-green-400"
    >
        ✓ {{ status }}
    </div>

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
                placeholder="you@example.com"
                class="rs-input"
            />
            <InputError :message="form.errors.email" />
        </div>

        <Button
            type="submit"
            :disabled="form.processing"
            class="rs-btn-primary mt-2 w-full"
        >
            <Spinner v-if="form.processing" class="mr-2" />
            {{ form.processing ? 'Sending link...' : 'Send Reset Link →' }}
        </Button>

        <p class="text-center text-sm text-[#6b6055]">
            Remembered it?
            <TextLink
                :href="login().url"
                class="font-medium text-[#e8750a] hover:underline"
            >
                Back to login
            </TextLink>
        </p>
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