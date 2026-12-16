<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

type Author = {
    id: number;
    name: string;
    email: string;
    books_count: number;
    created_at: string;
};

defineProps<{
    authors: Author[];
}>();
</script>

<template>
    <Head title="Authors" />
    <div>
        <p
            class="text-sm font-semibold tracking-wide text-indigo-700 uppercase dark:text-indigo-300"
        >
            Directory
        </p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight">Authors</h1>
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
            Authors registered on the platform and their published book counts.
        </p>

        <div
            v-if="authors.length"
            class="mt-8 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900"
        >
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead
                    class="border-b border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400"
                >
                    <tr>
                        <th class="px-5 py-3.5 font-medium">Author</th>
                        <th class="px-5 py-3.5 font-medium">Email</th>
                        <th class="px-5 py-3.5 font-medium">Books</th>
                        <th class="px-5 py-3.5 font-medium">Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="author in authors"
                        :key="author.id"
                        class="border-b border-slate-100 last:border-0 dark:border-slate-800"
                    >
                        <td
                            class="px-5 py-4 font-medium text-slate-900 dark:text-slate-100"
                        >
                            {{ author.name }}
                        </td>
                        <td
                            class="px-5 py-4 text-slate-600 dark:text-slate-300"
                        >
                            {{ author.email }}
                        </td>
                        <td
                            class="px-5 py-4 text-slate-600 dark:text-slate-300"
                        >
                            {{ author.books_count }}
                        </td>
                        <td
                            class="px-5 py-4 text-slate-600 dark:text-slate-300"
                        >
                            {{
                                new Date(author.created_at).toLocaleDateString(
                                    'en-IN',
                                )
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
            No authors have registered yet.
        </p>
    </div>
</template>
