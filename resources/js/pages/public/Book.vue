<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { formatCurrency } from '@/lib/formatCurrency';
import { index as booksIndex } from '@/routes/books';

type BookDetails = {
    id: number;
    title: string;
    description: string;
    author: string;
    price: number;
    coverImageUrl: string | null;
};

defineProps<{
    book: BookDetails;
}>();
</script>

<template>
    <Head :title="book.title" />
    <article class="mx-auto max-w-5xl px-4 py-10 sm:py-14">
        <Link
            :href="booksIndex.url()"
            class="text-sm text-muted-foreground underline underline-offset-4 hover:text-foreground"
        >
            Back to all books
        </Link>

        <div
            class="mt-7 grid gap-8 md:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] md:gap-12"
        >
            <img
                v-if="book.coverImageUrl"
                :src="book.coverImageUrl"
                :alt="`${book.title} cover`"
                class="max-h-[34rem] w-full rounded-xl border object-cover"
            />
            <div
                v-else
                class="flex min-h-80 items-center justify-center rounded-xl border bg-muted text-sm text-muted-foreground"
            >
                No cover image
            </div>

            <div class="py-2">
                <p
                    class="text-sm font-medium tracking-wide text-muted-foreground uppercase"
                >
                    Book details
                </p>
                <h1
                    class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl"
                >
                    {{ book.title }}
                </h1>
                <p class="mt-3 text-muted-foreground">
                    By
                    <span class="font-medium text-foreground">{{
                        book.author
                    }}</span>
                </p>
                <p
                    class="mt-7 text-sm leading-7 whitespace-pre-wrap text-muted-foreground"
                >
                    {{ book.description }}
                </p>
                <p class="mt-7 text-xl font-semibold">
                    {{ formatCurrency(book.price) }}
                </p>
            </div>
        </div>
    </article>
</template>
