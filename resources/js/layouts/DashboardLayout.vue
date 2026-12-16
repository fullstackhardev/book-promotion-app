<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    BookOpen,
    LayoutDashboard,
    Mail,
    Megaphone,
    MessageSquareText,
    ShieldCheck,
    ShoppingBag,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AppearanceMenu from '@/components/AppearanceMenu.vue';
import {
    authors as adminAuthors,
    dashboard as adminDashboard,
    inquiries as adminInquiries,
    orders as adminOrders,
    subscribers as adminSubscribers,
} from '@/routes/admin';
import {
    dashboard as authorDashboard,
    promotions as authorPromotions,
} from '@/routes/author';
import { home, logout } from '@/routes';

const page = usePage();
const isAdmin = computed(() => page.props.auth.user?.role === 'admin');
const currentPath = computed(() => page.url.split('?')[0]);
const adminNavigation = [
    { label: 'Overview', href: adminDashboard.url(), icon: LayoutDashboard },
    { label: 'Authors', href: adminAuthors.url(), icon: Users },
    { label: 'Orders', href: adminOrders.url(), icon: ShoppingBag },
    {
        label: 'Contact inquiries',
        href: adminInquiries.url(),
        icon: MessageSquareText,
    },
    {
        label: 'Newsletter subscribers',
        href: adminSubscribers.url(),
        icon: Mail,
    },
];
const authorNavigation = [
    { label: 'My books', href: authorDashboard.url(), icon: BookOpen },
    { label: 'Promotions', href: authorPromotions.url(), icon: Megaphone },
];

const navigation = computed(() =>
    isAdmin.value ? adminNavigation : authorNavigation,
);

function isActive(href: string): boolean {
    return currentPath.value === href;
}
</script>

<template>
    <div
        class="min-h-screen bg-slate-50 text-slate-950 dark:bg-slate-950 dark:text-slate-100"
    >
        <div class="min-h-screen md:flex">
            <aside
                :class="
                    isAdmin
                        ? 'bg-slate-950 text-slate-100'
                        : 'bg-blue-950 text-blue-50'
                "
                class="w-full shrink-0 px-4 py-5 md:flex md:min-h-screen md:w-64 md:flex-col md:px-5"
            >
                <Link
                    :href="home.url()"
                    class="flex items-center gap-3 px-2 py-1"
                >
                    <span
                        :class="
                            isAdmin
                                ? 'bg-indigo-400/15 text-indigo-300'
                                : 'bg-sky-400/15 text-sky-200'
                        "
                        class="flex size-10 items-center justify-center rounded-xl"
                    >
                        <ShieldCheck class="size-5" />
                    </span>
                    <span>
                        <span class="block font-semibold text-white"
                            >Book Promotion</span
                        >
                        <span
                            :class="
                                isAdmin ? 'text-indigo-200' : 'text-sky-200'
                            "
                            class="mt-0.5 block text-xs"
                        >
                            {{ isAdmin ? 'ADMIN CONSOLE' : 'AUTHOR STUDIO' }}
                        </span>
                    </span>
                </Link>

                <p
                    class="mt-8 mb-2 hidden px-3 text-xs font-semibold tracking-widest text-white/45 uppercase md:block"
                >
                    Workspace
                </p>
                <nav
                    aria-label="Workspace navigation"
                    class="mt-6 flex gap-2 overflow-x-auto md:mt-0 md:flex-col"
                >
                    <Link
                        v-for="item in navigation"
                        :key="item.href"
                        :href="item.href"
                        :aria-current="isActive(item.href) ? 'page' : undefined"
                        :class="
                            isActive(item.href)
                                ? isAdmin
                                    ? 'bg-indigo-500 text-white shadow-lg shadow-indigo-950/30'
                                    : 'bg-sky-500 text-white shadow-lg shadow-blue-950/30'
                                : 'text-white/70 hover:bg-white/10 hover:text-white'
                        "
                        class="flex shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors"
                    >
                        <component :is="item.icon" class="size-4 shrink-0" />
                        <span>{{ item.label }}</span>
                    </Link>
                </nav>

                <div
                    class="mt-auto hidden border-t border-white/10 pt-5 md:block"
                >
                    <div class="rounded-xl bg-white/5 px-3 py-3">
                        <p class="text-sm font-medium text-white">
                            {{ isAdmin ? 'Administrator' : 'Author account' }}
                        </p>
                    </div>
                    <Link
                        :href="logout.url()"
                        method="post"
                        as="button"
                        class="mt-3 w-full rounded-lg px-3 py-2 text-left text-sm text-white/70 transition-colors hover:bg-white/10 hover:text-white"
                    >
                        Sign out
                    </Link>
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                <header
                    class="sticky top-0 z-10 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white/90 px-5 py-3 backdrop-blur md:px-8 dark:border-slate-800 dark:bg-slate-900/90"
                >
                    <span
                        v-if="isAdmin"
                        class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-200"
                    >
                        Admin panel
                    </span>
                    <div
                        class="ml-auto flex flex-wrap items-center justify-end gap-2 sm:gap-3"
                    >
                        <AppearanceMenu />
                        <Link
                            :href="logout.url()"
                            method="post"
                            as="button"
                            class="rounded-lg border border-slate-200 px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-50 md:hidden dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                        >
                            Sign out
                        </Link>
                    </div>
                </header>
                <main class="mx-auto max-w-7xl px-4 py-6 md:px-8 md:py-9">
                    <p
                        v-if="page.props.flash?.success"
                        class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950/50 dark:text-green-200"
                        role="status"
                    >
                        {{ page.props.flash.success }}
                    </p>
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>
