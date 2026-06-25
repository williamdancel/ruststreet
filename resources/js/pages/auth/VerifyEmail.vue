<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { logout } from '@/routes';
import { send as verifySend } from '@/routes/verification';

defineOptions({
    layout: {
        title: 'Verify Email',
        description: 'One more step before you enter RustStreet.',
    },
});

defineProps<{ status?: string }>();

const page = usePage();
const user = computed(() => (page.props.auth as any)?.user);

const form = useForm({});

function resend() {
    form.post(verifySend().url);
}
</script>

<template>
    <Head title="Verify Email" />

    <div class="flex flex-col items-center gap-6 text-center">
        <!-- Icon -->
        <div
            class="flex h-16 w-16 items-center justify-center rounded-full border-2 border-[#e8750a44] bg-[#e8750a22] text-3xl text-[#e8750a]"
        >
            ✉
        </div>

        <!-- Message -->
        <p class="text-sm leading-relaxed text-[#c4a882]">
            We sent a verification link to
            <strong class="text-[#f0ebe3]">{{ user?.email }}</strong>.
            Click the link in the email to activate your account.
        </p>

        <!-- Success status -->
        <div
            v-if="status === 'verification-link-sent'"
            class="w-full rounded-lg border border-green-800 bg-green-950 px-4 py-3 text-left text-sm text-green-400"
        >
            ✓ A new verification link has been sent to your email.
        </div>

        <!-- Resend button -->
        <Button
            :disabled="form.processing"
            class="rs-btn-primary w-full"
            @click="resend"
        >
            <Spinner v-if="form.processing" class="mr-2" />
            {{ form.processing ? 'Sending...' : 'Resend Verification Email' }}
        </Button>

        <!-- Divider -->
        <div class="relative w-full">
            <div class="absolute inset-0 flex items-center">
                <span class="w-full border-t border-[#3d3530]" />
            </div>
            <div class="relative flex justify-center">
                <span class="bg-[#141210] px-4 text-xs text-[#6b6055]">or</span>
            </div>
        </div>

        <!-- Logout -->
        <Link
            :href="logout().url"
            method="post"
            as="button"
            class="w-full rounded-lg border border-[#3d3530] py-3 text-sm text-[#6b6055] transition-colors hover:border-[#6b6055] hover:text-[#c4a882]"
        >
            Log out and use a different account
        </Link>
    </div>
</template>

<style scoped>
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