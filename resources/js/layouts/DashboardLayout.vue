<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { dashboard as adminDashboard } from '@/routes/admin';
import {
    dashboard as authorDashboard,
    promotions as authorPromotions,
} from '@/routes/author';
import { home } from '@/routes';
import { logout } from '@/routes';

const page = usePage();
const isAdmin = page.props.auth.user?.role === 'admin';
</script>

<template>
    <div class="min-h-screen bg-muted/30">
        <header class="border-b bg-background">
            <div
                class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-4 py-4"
            >
                <Link :href="home.url()" class="font-semibold"
                    >Book Promotion</Link
                >
                <nav class="flex items-center gap-4 text-sm">
                    <template v-if="isAdmin">
                        <Link
                            :href="adminDashboard.url()"
                            class="hover:underline"
                            >Admin dashboard</Link
                        >
                    </template>
                    <template v-else>
                        <Link
                            :href="authorDashboard.url()"
                            class="hover:underline"
                            >My books</Link
                        >
                        <Link
                            :href="authorPromotions.url()"
                            class="hover:underline"
                            >Promotions</Link
                        >
                    </template>
                    <span class="hidden text-muted-foreground sm:inline">{{
                        page.props.auth.user?.name
                    }}</span>
                    <Link
                        :href="logout.url()"
                        method="post"
                        as="button"
                        class="rounded-md border px-3 py-1.5 hover:bg-muted"
                    >
                        Log out
                    </Link>
                </nav>
            </div>
        </header>
        <main class="mx-auto max-w-6xl px-4 py-8">
            <p
                v-if="page.props.flash?.success"
                class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"
                role="status"
            >
                {{ page.props.flash.success }}
            </p>
            <slot />
        </main>
    </div>
</template>
