<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { reply as replyToInquiry } from '@/routes/admin/inquiries';

type Inquiry = {
    id: number;
    name: string;
    email: string;
    subject: string;
    message: string;
    reply: string | null;
    status: string;
    created_at: string;
};

defineProps<{
    inquiries: Inquiry[];
}>();

const openInquiryId = ref<number | null>(null);

function toggleInquiry(inquiryId: number): void {
    openInquiryId.value = openInquiryId.value === inquiryId ? null : inquiryId;
}
</script>

<template>
    <Head title="Contact inquiries" />
    <div>
        <p
            class="text-sm font-semibold tracking-wide text-indigo-700 uppercase dark:text-indigo-300"
        >
            Inbox
        </p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight">
            Contact inquiries
        </h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
            Open an inquiry to read the message and send a reply.
        </p>

        <div
            v-if="inquiries.length"
            class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900"
        >
            <article
                v-for="(inquiry, index) in inquiries"
                :key="inquiry.id"
                :class="
                    index
                        ? 'border-t border-slate-200 dark:border-slate-800'
                        : ''
                "
            >
                <button
                    type="button"
                    class="flex w-full flex-wrap items-center gap-x-5 gap-y-2 px-5 py-4 text-left transition hover:bg-slate-50 dark:hover:bg-slate-800/70"
                    :aria-expanded="openInquiryId === inquiry.id"
                    @click="toggleInquiry(inquiry.id)"
                >
                    <span
                        class="min-w-0 flex-1 basis-64 truncate font-medium text-slate-900 dark:text-slate-100"
                    >
                        {{ inquiry.subject }}
                    </span>
                    <span
                        class="min-w-48 flex-1 text-sm text-slate-600 dark:text-slate-300"
                    >
                        {{ inquiry.name }}
                        <span class="text-slate-400 dark:text-slate-500"
                            >·</span
                        >
                        {{ inquiry.email }}
                    </span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">
                        {{
                            new Date(inquiry.created_at).toLocaleDateString(
                                'en-IN',
                            )
                        }}
                    </span>
                    <span
                        :class="
                            inquiry.status === 'replied'
                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300'
                                : 'bg-amber-50 text-amber-800 dark:bg-amber-950 dark:text-amber-200'
                        "
                        class="rounded-full px-2.5 py-1 text-xs font-medium capitalize"
                    >
                        {{ inquiry.status }}
                    </span>
                </button>

                <div
                    v-if="openInquiryId === inquiry.id"
                    class="border-t border-slate-100 bg-slate-50/70 px-5 py-5 dark:border-slate-800 dark:bg-slate-800/40"
                >
                    <p
                        class="text-sm leading-6 whitespace-pre-wrap text-slate-700 dark:text-slate-300"
                    >
                        {{ inquiry.message }}
                    </p>

                    <div
                        v-if="inquiry.status === 'replied'"
                        class="mt-5 rounded-xl border border-emerald-100 bg-white p-4 dark:border-emerald-900 dark:bg-slate-900"
                    >
                        <p
                            class="text-xs font-semibold tracking-wide text-emerald-700 uppercase dark:text-emerald-300"
                        >
                            Reply sent
                        </p>
                        <p
                            class="mt-2 text-sm leading-6 whitespace-pre-wrap text-slate-700 dark:text-slate-300"
                        >
                            {{ inquiry.reply }}
                        </p>
                    </div>
                    <Form
                        v-else
                        v-bind="replyToInquiry.form(inquiry.id)"
                        v-slot="{ errors, processing }"
                        class="mt-5 grid max-w-2xl gap-3"
                    >
                        <label
                            :for="`reply-${inquiry.id}`"
                            class="text-sm font-medium text-slate-700 dark:text-slate-200"
                        >
                            Reply to {{ inquiry.name }}
                        </label>
                        <textarea
                            :id="`reply-${inquiry.id}`"
                            name="reply"
                            required
                            rows="4"
                            placeholder="Write your response..."
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-indigo-500 dark:focus:ring-indigo-950"
                        />
                        <p
                            v-if="errors.reply"
                            class="text-sm text-red-600 dark:text-red-400"
                        >
                            {{ errors.reply }}
                        </p>
                        <button
                            type="submit"
                            :disabled="processing"
                            class="w-fit rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700 disabled:opacity-50"
                        >
                            {{ processing ? 'Sending...' : 'Send reply' }}
                        </button>
                    </Form>
                </div>
            </article>
        </div>
        <p
            v-else
            class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400"
        >
            Your inbox is empty. New contact messages will appear here.
        </p>
    </div>
</template>
