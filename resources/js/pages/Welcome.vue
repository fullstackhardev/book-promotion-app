<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { onBeforeUnmount, ref, watch } from 'vue';
import { index as booksIndex, show as showBook } from '@/routes/books';
import { store as storeNewsletterSubscriber } from '@/routes/newsletter-subscribers';

type FeaturedBook = {
    id: number;
    title: string;
    author: string;
    coverImageUrl: string | null;
};

defineProps<{
    books: FeaturedBook[];
}>();

const page = usePage();
const newsletterNotice = ref<string | null>(null);
let newsletterNoticeTimeout: ReturnType<typeof setTimeout> | undefined;

watch(
    () => page.props.flash?.newsletterSuccess,
    (message) => {
        if (!message) {
            return;
        }

        if (newsletterNoticeTimeout) {
            clearTimeout(newsletterNoticeTimeout);
        }

        newsletterNotice.value = message;
        newsletterNoticeTimeout = setTimeout(() => {
            newsletterNotice.value = null;
            newsletterNoticeTimeout = undefined;
        }, 1800);
    },
    { immediate: true },
);

onBeforeUnmount(() => {
    if (newsletterNoticeTimeout) {
        clearTimeout(newsletterNoticeTimeout);
    }
});
</script>

<template>
    <Head title="Book Promotion" />
    <section class="border-b bg-muted/30">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:py-20">
            <p
                class="text-sm font-medium tracking-wide text-muted-foreground uppercase"
            >
                For readers and authors
            </p>
            <h1
                class="mt-4 max-w-2xl text-4xl font-semibold tracking-tight sm:text-5xl"
            >
                Discover your next favorite book.
            </h1>
            <p class="mt-5 max-w-xl text-lg text-muted-foreground">
                Explore books from independent authors, or create an account to
                share and promote your own.
            </p>
            <Link
                :href="booksIndex.url()"
                class="mt-8 inline-flex rounded-md bg-primary px-5 py-3 text-sm font-medium text-primary-foreground"
            >
                Browse all books
            </Link>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-14 sm:py-16">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p
                    class="text-sm font-medium tracking-wide text-muted-foreground uppercase"
                >
                    Reader favorites
                </p>
                <h2 class="mt-2 text-2xl font-semibold">Featured books</h2>
            </div>
            <Link
                :href="booksIndex.url()"
                class="text-sm font-medium underline underline-offset-4"
            >
                View all books
            </Link>
        </div>

        <div
            v-if="books.length"
            class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-4"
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
                    class="h-56 w-full object-cover"
                />
                <div
                    v-else
                    class="flex h-56 items-center justify-center bg-muted text-sm text-muted-foreground"
                >
                    No cover image
                </div>
                <div class="p-4">
                    <h3 class="font-semibold group-hover:underline">
                        {{ book.title }}
                    </h3>
                    <p class="mt-1 text-sm text-muted-foreground">
                        By {{ book.author }}
                    </p>
                </div>
            </Link>
        </div>
        <p
            v-else
            class="mt-7 rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground"
        >
            No books have been published yet.
        </p>
    </section>

    <section class="border-y bg-muted/30">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:py-14">
            <div class="max-w-xl">
                <h2 class="text-2xl font-semibold">Stay in the loop</h2>
                <p class="mt-2 text-sm text-muted-foreground">
                    Subscribe for new book announcements from our authors.
                </p>
                <Form
                    v-bind="storeNewsletterSubscriber.form()"
                    reset-on-success
                    :options="{ preserveScroll: true }"
                    v-slot="{ errors, processing }"
                    class="mt-5 flex max-w-md gap-2"
                >
                    <div class="flex-1">
                        <input
                            type="email"
                            name="email"
                            required
                            autocomplete="email"
                            placeholder="you@example.com"
                            class="w-full rounded-md border bg-background px-3 py-2 text-sm"
                        />
                        <p
                            v-if="errors.email"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ errors.email }}
                        </p>
                    </div>
                    <button
                        type="submit"
                        :disabled="processing"
                        class="h-10 rounded-md bg-primary px-4 text-sm text-primary-foreground disabled:opacity-50"
                    >
                        Subscribe
                    </button>
                </Form>
                <p
                    v-if="newsletterNotice"
                    class="mt-3 text-sm text-green-700 dark:text-green-400"
                    role="status"
                >
                    {{ newsletterNotice }}
                </p>
            </div>
        </div>
    </section>
</template>
