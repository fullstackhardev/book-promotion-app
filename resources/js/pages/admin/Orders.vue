<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { formatCurrency } from '@/lib/formatCurrency';

type Order = {
    id: number;
    user: { name: string; email: string };
    book_title: string;
    plan_name: string;
    amount: number;
    status: string;
    created_at: string;
    start_date: string | null;
    end_date: string | null;
};

defineProps<{
    orders: Order[];
}>();
</script>

<template>
    <Head title="Promotion orders" />
    <div>
        <p
            class="text-sm font-semibold tracking-wide text-indigo-700 uppercase dark:text-indigo-300"
        >
            Commerce
        </p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight">
            Promotion orders
        </h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
            Review promotion purchases, scheduled dates and payment status.
        </p>

        <div
            v-if="orders.length"
            class="mt-8 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900"
        >
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead
                    class="border-b border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400"
                >
                    <tr>
                        <th class="px-5 py-3.5 font-medium">Author</th>
                        <th class="px-5 py-3.5 font-medium">Book</th>
                        <th class="px-5 py-3.5 font-medium">Plan</th>
                        <th class="px-5 py-3.5 font-medium">Ordered</th>
                        <th class="px-5 py-3.5 font-medium">Promotion dates</th>
                        <th class="px-5 py-3.5 font-medium">Amount</th>
                        <th class="px-5 py-3.5 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="order in orders"
                        :key="order.id"
                        class="border-b border-slate-100 last:border-0 dark:border-slate-800"
                    >
                        <td class="px-5 py-4">
                            <span
                                class="font-medium text-slate-900 dark:text-slate-100"
                                >{{ order.user.name }}</span
                            >
                            <span
                                class="mt-0.5 block text-xs text-slate-500 dark:text-slate-400"
                            >
                                {{ order.user.email }}
                            </span>
                        </td>
                        <td
                            class="px-5 py-4 text-slate-700 dark:text-slate-300"
                        >
                            {{ order.book_title }}
                        </td>
                        <td
                            class="px-5 py-4 text-slate-700 dark:text-slate-300"
                        >
                            {{ order.plan_name }}
                        </td>
                        <td
                            class="px-5 py-4 text-slate-600 dark:text-slate-400"
                        >
                            {{
                                new Date(order.created_at).toLocaleDateString(
                                    'en-IN',
                                )
                            }}
                        </td>
                        <td
                            class="px-5 py-4 text-slate-600 dark:text-slate-400"
                        >
                            <span v-if="order.start_date && order.end_date">
                                {{ order.start_date.slice(0, 10) }} –
                                {{ order.end_date.slice(0, 10) }}
                            </span>
                            <span v-else>Not scheduled</span>
                        </td>
                        <td
                            class="px-5 py-4 font-medium text-slate-900 dark:text-slate-100"
                        >
                            {{ formatCurrency(order.amount) }}
                        </td>
                        <td class="px-5 py-4">
                            <span
                                class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 capitalize dark:bg-indigo-950 dark:text-indigo-200"
                            >
                                {{ order.status }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p
            v-else
            class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400"
        >
            No promotion orders yet.
        </p>
    </div>
</template>
