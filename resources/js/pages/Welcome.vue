<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { formatCurrency } from '@/lib/formatCurrency';
import { register } from '@/routes';
import { login as authorLogin } from '@/routes/author';
import { login as adminLogin } from '@/routes/admin';
import { store as storeContactInquiry } from '@/routes/contact-inquiries';
import { store as storeNewsletterSubscriber } from '@/routes/newsletter-subscribers';

type PublicBook = {
    id: number;
    title: string;
    description: string;
    price: number;
    author: string;
    coverImageUrl: string | null;
};

defineProps<{
    books: PublicBook[];
}>();

const page = usePage();
</script>

<template>
    <Head title="Book Promotion" />
    <div class="min-h-screen bg-background">
        <header class="border-b">
            <div
                class="mx-auto flex max-w-6xl items-center justify-between px-4 py-5"
            >
                <a href="/" class="text-lg font-semibold">Book Promotion</a>
                <nav class="flex items-center gap-4 text-sm">
                    <a href="#books" class="hidden hover:underline sm:inline"
                        >Books</a
                    >
                    <a href="#contact" class="hidden hover:underline sm:inline"
                        >Contact</a
                    >
                    <Link :href="authorLogin.url()" class="hover:underline"
                        >Author login</Link
                    >
                    <Link
                        :href="adminLogin.url()"
                        class="rounded-md border px-3 py-2 hover:bg-muted"
                        >Admin login</Link
                    >
                </nav>
            </div>
        </header>

        <main>
            <section class="border-b bg-muted/30">
                <div class="mx-auto max-w-6xl px-4 py-20">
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
                        Explore books from independent authors, or create an
                        account to share and promote your own.
                    </p>
                    <Link
                        :href="register.url()"
                        class="mt-8 inline-flex rounded-md bg-primary px-5 py-3 text-sm font-medium text-primary-foreground"
                    >
                        Start promoting a book
                    </Link>
                </div>
            </section>

            <section id="books" class="mx-auto max-w-6xl px-4 py-16">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-semibold">Books</h2>
                        <p class="mt-2 text-sm text-muted-foreground">
                            Browse books published by our authors.
                        </p>
                    </div>
                    <span class="text-sm text-muted-foreground"
                        >{{ books.length }} books</span
                    >
                </div>

                <div
                    v-if="books.length"
                    class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-for="book in books"
                        :key="book.id"
                        class="overflow-hidden rounded-xl border bg-background"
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
                        <div class="p-5">
                            <h3 class="font-semibold">{{ book.title }}</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                By {{ book.author }}
                            </p>
                            <p class="mt-4 line-clamp-3 text-sm leading-6">
                                {{ book.description }}
                            </p>
                            <p class="mt-4 font-medium">
                                {{ formatCurrency(book.price) }}
                            </p>
                        </div>
                    </article>
                </div>
                <p
                    v-else
                    class="mt-8 rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground"
                >
                    No books have been published yet.
                </p>
            </section>

            <section class="border-y bg-muted/30">
                <div
                    class="mx-auto grid max-w-6xl gap-12 px-4 py-14 md:grid-cols-2"
                >
                    <div>
                        <h2 class="text-2xl font-semibold">Newsletter</h2>
                        <p class="mt-2 text-sm text-muted-foreground">
                            Get new book announcements in your inbox.
                        </p>
                        <Form
                            v-bind="storeNewsletterSubscriber.form()"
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
                    </div>

                    <div id="contact">
                        <h2 class="text-2xl font-semibold">Contact us</h2>
                        <p class="mt-2 text-sm text-muted-foreground">
                            Send a question to our team.
                        </p>
                        <Form
                            v-bind="storeContactInquiry.form()"
                            reset-on-success
                            :options="{ preserveScroll: true }"
                            v-slot="{ errors, processing }"
                            class="mt-5 grid gap-3"
                        >
                            <div class="grid gap-3 sm:grid-cols-2">
                                <input
                                    name="name"
                                    required
                                    placeholder="Your name"
                                    class="rounded-md border bg-background px-3 py-2 text-sm"
                                />
                                <input
                                    name="email"
                                    type="email"
                                    required
                                    placeholder="Email address"
                                    class="rounded-md border bg-background px-3 py-2 text-sm"
                                />
                            </div>
                            <input
                                name="subject"
                                required
                                placeholder="Subject"
                                class="rounded-md border bg-background px-3 py-2 text-sm"
                            />
                            <textarea
                                name="message"
                                required
                                rows="4"
                                placeholder="How can we help?"
                                class="rounded-md border bg-background px-3 py-2 text-sm"
                            />
                            <p
                                v-if="
                                    errors.name ||
                                    errors.email ||
                                    errors.subject ||
                                    errors.message
                                "
                                class="text-sm text-destructive"
                            >
                                Please check the contact form fields and try
                                again.
                            </p>
                            <button
                                type="submit"
                                :disabled="processing"
                                class="w-fit rounded-md bg-primary px-4 py-2 text-sm text-primary-foreground disabled:opacity-50"
                            >
                                Send message
                            </button>
                        </Form>
                    </div>
                </div>
            </section>

            <p
                v-if="page.props.flash?.success"
                class="mx-auto max-w-6xl px-4 py-4 text-sm text-green-700"
                role="status"
            >
                {{ page.props.flash.success }}
            </p>
        </main>
        <footer
            class="mx-auto max-w-6xl px-4 py-8 text-sm text-muted-foreground"
        >
            Book Promotion
        </footer>
    </div>
</template>
