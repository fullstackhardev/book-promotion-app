<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

type Subscriber = {
    id: number;
    email: string;
    created_at: string;
};

defineProps<{
    subscribers: Subscriber[];
}>();
</script>

<template>
    <Head title="Newsletter subscribers" />
    <div>
        <p
            class="text-sm font-semibold tracking-wide text-indigo-700 uppercase dark:text-indigo-300"
        >
            Audience
        </p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight">
            Newsletter subscribers
        </h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
            People who signed up for book announcements.
        </p>

        <div
            v-if="subscribers.length"
            class="mt-8 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900"
        >
            <table class="w-full min-w-[520px] text-left text-sm">
                <thead
                    class="border-b border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400"
                >
                    <tr>
                        <th class="px-5 py-3.5 font-medium">Email address</th>
                        <th class="px-5 py-3.5 font-medium">Subscribed</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="subscriber in subscribers"
                        :key="subscriber.id"
                        class="border-b border-slate-100 last:border-0 dark:border-slate-800"
                    >
                        <td
                            class="px-5 py-4 font-medium text-slate-900 dark:text-slate-100"
                        >
                            {{ subscriber.email }}
                        </td>
                        <td
                            class="px-5 py-4 text-slate-600 dark:text-slate-300"
                        >
                            {{
                                new Date(
                                    subscriber.created_at,
                                ).toLocaleDateString('en-IN')
                            }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p
            v-else
            class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400"
        >
            No newsletter subscribers yet.
        </p>
    </div>
</template>
