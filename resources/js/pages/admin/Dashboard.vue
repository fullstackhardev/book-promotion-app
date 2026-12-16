<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    authors as adminAuthors,
    inquiries as adminInquiries,
    orders as adminOrders,
    subscribers as adminSubscribers,
} from '@/routes/admin';

defineProps<{
    stats: {
        authors: number;
        orders: number;
        openInquiries: number;
        subscribers: number;
    };
}>();
</script>

<template>
    <Head title="Admin overview" />
    <div>
        <p
            class="text-sm font-semibold tracking-wide text-indigo-700 uppercase dark:text-indigo-300"
        >
            Administration
        </p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight">Overview</h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
            A quick view of your authors, promotion activity and audience.
        </p>

        <section
            aria-label="Platform summary"
            class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
        >
            <Link
                :href="adminAuthors.url()"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-indigo-500"
            >
                <p
                    class="text-sm font-medium text-slate-500 dark:text-slate-400"
                >
                    Authors
                </p>
                <p class="mt-3 text-3xl font-semibold">{{ stats.authors }}</p>
                <p class="mt-2 text-sm text-indigo-700 dark:text-indigo-300">
                    View authors →
                </p>
            </Link>
            <Link
                :href="adminOrders.url()"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-indigo-500"
            >
                <p
                    class="text-sm font-medium text-slate-500 dark:text-slate-400"
                >
                    Promotion orders
                </p>
                <p class="mt-3 text-3xl font-semibold">{{ stats.orders }}</p>
                <p class="mt-2 text-sm text-indigo-700 dark:text-indigo-300">
                    View orders →
                </p>
            </Link>
            <Link
                :href="adminInquiries.url()"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-indigo-500"
            >
                <p
                    class="text-sm font-medium text-slate-500 dark:text-slate-400"
                >
                    Open inquiries
                </p>
                <p class="mt-3 text-3xl font-semibold">
                    {{ stats.openInquiries }}
                </p>
                <p class="mt-2 text-sm text-indigo-700 dark:text-indigo-300">
                    View inquiries →
                </p>
            </Link>
            <Link
                :href="adminSubscribers.url()"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md dark:border-slate-700 dark:bg-slate-900 dark:hover:border-indigo-500"
            >
                <p
                    class="text-sm font-medium text-slate-500 dark:text-slate-400"
                >
                    Newsletter subscribers
                </p>
                <p class="mt-3 text-3xl font-semibold">
                    {{ stats.subscribers }}
                </p>
                <p class="mt-2 text-sm text-indigo-700 dark:text-indigo-300">
                    View subscribers →
                </p>
            </Link>
        </section>
    </div>
</template>
