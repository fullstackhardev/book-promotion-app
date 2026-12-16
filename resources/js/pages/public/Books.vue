<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { show as showBook } from '@/routes/books';

type BookListing = {
    id: number;
    title: string;
    author: string;
    coverImageUrl: string | null;
};

defineProps<{
    books: BookListing[];
}>();
</script>

<template>
    <Head title="Books" />
    <section class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
        <p
            class="text-sm font-medium tracking-wide text-muted-foreground uppercase"
        >
            Explore the catalog
        </p>
        <div class="mt-2 flex flex-wrap items-end justify-between gap-3">
            <h1 class="text-3xl font-semibold tracking-tight">All books</h1>
            <span class="text-sm text-muted-foreground">
                {{ books.length }} {{ books.length === 1 ? 'book' : 'books' }}
            </span>
        </div>

        <div
            v-if="books.length"
            class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
        >
            <Link
                v-for="book in books"
                :key="book.id"
                :href="showBook.url(book.id)"
                class="group overflow-hidden rounded-xl border bg-background transition hover:-translate-y-0.5 hover:shadow-md"
            >
                <img
                    v-if="book.coverImageUrl"
                    :src="book.coverImageUrl"
                    :alt="`${book.title} cover`"
                    class="h-64 w-full object-cover"
                />
                <div
                    v-else
                    class="flex h-64 items-center justify-center bg-muted text-sm text-muted-foreground"
                >
                    No cover image
                </div>
                <div class="p-5">
                    <h2 class="font-semibold group-hover:underline">
                        {{ book.title }}
                    </h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        By {{ book.author }}
                    </p>
                </div>
            </Link>
        </div>
        <p
            v-else
            class="mt-8 rounded-xl border border-dashed p-10 text-center text-sm text-muted-foreground"
        >
            No books have been published yet.
        </p>
    </section>
</template>
