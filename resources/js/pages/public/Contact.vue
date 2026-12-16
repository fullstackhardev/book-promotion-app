<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { onBeforeUnmount, ref, watch } from 'vue';
import { store as storeContactInquiry } from '@/routes/contact-inquiries';

const page = usePage();
const successNotice = ref<string | null>(null);
let successNoticeTimeout: ReturnType<typeof setTimeout> | undefined;

watch(
    () => page.props.flash?.success,
    (message) => {
        if (!message) {
            return;
        }

        if (successNoticeTimeout) {
            clearTimeout(successNoticeTimeout);
        }

        successNotice.value = message;
        successNoticeTimeout = setTimeout(() => {
            successNotice.value = null;
            successNoticeTimeout = undefined;
        }, 1800);
    },
    { immediate: true },
);

onBeforeUnmount(() => {
    if (successNoticeTimeout) {
        clearTimeout(successNoticeTimeout);
    }
});
</script>

<template>
    <Head title="Contact us" />
    <section class="mx-auto max-w-3xl px-4 py-12 sm:py-16">
        <p
            class="text-sm font-medium tracking-wide text-muted-foreground uppercase"
        >
            We're here to help
        </p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight">Contact us</h1>
        <p class="mt-3 max-w-xl text-sm leading-6 text-muted-foreground">
            Send us a message and our team will get back to you by email.
        </p>

        <Form
            v-bind="storeContactInquiry.form()"
            reset-on-success
            :options="{ preserveScroll: true }"
            v-slot="{ errors, processing }"
            class="mt-8 grid gap-5 rounded-2xl border bg-background p-5 sm:p-7"
        >
            <label class="grid gap-2 text-sm font-medium">
                Name
                <input
                    name="name"
                    required
                    maxlength="255"
                    autocomplete="name"
                    placeholder="Your name"
                    class="rounded-md border bg-background px-3 py-2.5 font-normal"
                />
                <span v-if="errors.name" class="text-sm text-destructive">
                    {{ errors.name }}
                </span>
            </label>

            <label class="grid gap-2 text-sm font-medium">
                Email address
                <input
                    name="email"
                    type="email"
                    required
                    maxlength="255"
                    autocomplete="email"
                    placeholder="you@example.com"
                    class="rounded-md border bg-background px-3 py-2.5 font-normal"
                />
                <span v-if="errors.email" class="text-sm text-destructive">
                    {{ errors.email }}
                </span>
            </label>

            <label class="grid gap-2 text-sm font-medium">
                Message
                <textarea
                    name="message"
                    required
                    maxlength="10000"
                    rows="6"
                    placeholder="How can we help?"
                    class="rounded-md border bg-background px-3 py-2.5 font-normal"
                />
                <span v-if="errors.message" class="text-sm text-destructive">
                    {{ errors.message }}
                </span>
            </label>

            <button
                type="submit"
                :disabled="processing"
                class="w-fit rounded-md bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground disabled:opacity-50"
            >
                {{ processing ? 'Sending...' : 'Send message' }}
            </button>
        </Form>
        <p
            v-if="successNotice"
            class="mt-3 text-sm text-green-700 dark:text-green-400"
            role="status"
        >
            {{ successNotice }}
        </p>
    </section>
</template>
