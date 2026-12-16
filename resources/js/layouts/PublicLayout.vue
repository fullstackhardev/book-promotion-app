<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AppearanceMenu from '@/components/AppearanceMenu.vue';
import { home, contact, register } from '@/routes';
import { login as authorLogin } from '@/routes/author';
import { index as booksIndex } from '@/routes/books';

const page = usePage();
</script>

<template>
    <div class="flex min-h-screen flex-col bg-background">
        <header class="border-b bg-background">
            <div
                class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-4 py-4"
            >
                <Link :href="home.url()" class="shrink-0 text-lg font-semibold">
                    Book Promotion
                </Link>
                <nav
                    aria-label="Public navigation"
                    class="flex items-center gap-3 text-sm sm:gap-5"
                >
                    <Link
                        :href="booksIndex.url()"
                        class="hidden hover:underline sm:inline"
                    >
                        Books
                    </Link>
                    <Link
                        :href="contact.url()"
                        class="hidden hover:underline sm:inline"
                    >
                        Contact
                    </Link>
                    <AppearanceMenu />
                    <Link
                        :href="authorLogin.url()"
                        class="hidden hover:underline sm:inline"
                    >
                        Author login
                    </Link>
                    <Link
                        :href="register.url()"
                        v-if="page.props.auth.user?.role !== 'author'"
                        class="hidden hover:underline sm:inline"
                    >
                        Sign up as author
                    </Link>
                </nav>
            </div>
        </header>
        <main class="flex-1">
            <slot />
        </main>
        <footer class="border-t">
            <div
                class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-6 text-sm text-muted-foreground"
            >
                <span>Book Promotion</span>
                <nav aria-label="Footer navigation" class="flex gap-4">
                    <Link :href="booksIndex.url()" class="hover:underline">
                        Browse books
                    </Link>
                    <Link :href="contact.url()" class="hover:underline">
                        Contact us
                    </Link>
                </nav>
            </div>
        </footer>
    </div>
</template>
