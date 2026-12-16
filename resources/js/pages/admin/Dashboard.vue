<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { formatCurrency } from '@/lib/formatCurrency';
import { reply as replyToInquiry } from '@/routes/admin/inquiries';

type Author = {
    id: number;
    name: string;
    email: string;
    books_count: number;
};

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

type Inquiry = {
    id: number;
    name: string;
    email: string;
    subject: string;
    message: string;
    reply: string | null;
    status: string;
    created_at: string;
};

type Subscriber = {
    id: number;
    email: string;
    created_at: string;
};

defineProps<{
    authors: Author[];
    orders: Order[];
    inquiries: Inquiry[];
    subscribers: Subscriber[];
}>();
</script>

<template>
    <Head title="Admin dashboard" />
    <div>
        <h1 class="text-3xl font-semibold">Admin dashboard</h1>
        <p class="mt-2 text-sm text-muted-foreground">
            Manage authors, promotion orders, contact messages and subscribers.
        </p>

        <section class="mt-9">
            <h2 class="text-xl font-semibold">Authors</h2>
            <div
                v-if="authors.length"
                class="mt-4 overflow-x-auto rounded-xl border bg-background"
            >
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="border-b bg-muted/40 text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Name</th>
                            <th class="px-4 py-3 font-medium">Email</th>
                            <th class="px-4 py-3 font-medium">Books</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="author in authors"
                            :key="author.id"
                            class="border-b last:border-0"
                        >
                            <td class="px-4 py-3">{{ author.name }}</td>
                            <td class="px-4 py-3">{{ author.email }}</td>
                            <td class="px-4 py-3">{{ author.books_count }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p v-else class="mt-3 text-sm text-muted-foreground">
                No authors have registered yet.
            </p>
        </section>

        <section class="mt-10">
            <h2 class="text-xl font-semibold">Promotion orders</h2>
            <div
                v-if="orders.length"
                class="mt-4 overflow-x-auto rounded-xl border bg-background"
            >
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-b bg-muted/40 text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Author</th>
                            <th class="px-4 py-3 font-medium">Book</th>
                            <th class="px-4 py-3 font-medium">Plan</th>
                            <th class="px-4 py-3 font-medium">Ordered</th>
                            <th class="px-4 py-3 font-medium">
                                Promotion dates
                            </th>
                            <th class="px-4 py-3 font-medium">Amount</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="order in orders"
                            :key="order.id"
                            class="border-b last:border-0"
                        >
                            <td class="px-4 py-3">
                                {{ order.user.name
                                }}<span
                                    class="block text-xs text-muted-foreground"
                                    >{{ order.user.email }}</span
                                >
                            </td>
                            <td class="px-4 py-3">{{ order.book_title }}</td>
                            <td class="px-4 py-3">{{ order.plan_name }}</td>
                            <td class="px-4 py-3">
                                {{
                                    new Date(
                                        order.created_at,
                                    ).toLocaleDateString('en-IN')
                                }}
                            </td>
                            <td class="px-4 py-3">
                                <span v-if="order.start_date && order.end_date">
                                    {{ order.start_date.slice(0, 10) }} -
                                    {{ order.end_date.slice(0, 10) }}
                                </span>
                                <span v-else>Not scheduled</span>
                            </td>
                            <td class="px-4 py-3">
                                {{ formatCurrency(order.amount) }}
                            </td>
                            <td class="px-4 py-3 capitalize">
                                {{ order.status }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p v-else class="mt-3 text-sm text-muted-foreground">
                No promotion orders yet.
            </p>
        </section>

        <section class="mt-10">
            <h2 class="text-xl font-semibold">Contact inquiries</h2>
            <div v-if="inquiries.length" class="mt-4 grid gap-4">
                <article
                    v-for="inquiry in inquiries"
                    :key="inquiry.id"
                    class="rounded-xl border bg-background p-5"
                >
                    <div
                        class="flex flex-wrap items-start justify-between gap-3"
                    >
                        <div>
                            <h3 class="font-semibold">{{ inquiry.subject }}</h3>
                            <p class="mt-1 text-sm text-muted-foreground">
                                {{ inquiry.name }} · {{ inquiry.email }}
                            </p>
                            <p class="mt-1 text-xs text-muted-foreground">
                                {{
                                    new Date(
                                        inquiry.created_at,
                                    ).toLocaleDateString('en-IN')
                                }}
                            </p>
                        </div>
                        <span
                            class="rounded-full bg-muted px-3 py-1 text-xs capitalize"
                            >{{ inquiry.status }}</span
                        >
                    </div>
                    <p class="mt-4 text-sm leading-6 whitespace-pre-wrap">
                        {{ inquiry.message }}
                    </p>
                    <div
                        v-if="inquiry.status === 'replied'"
                        class="mt-4 rounded-md bg-muted/50 p-4 text-sm"
                    >
                        <p class="font-medium">Reply sent</p>
                        <p class="mt-2 whitespace-pre-wrap">
                            {{ inquiry.reply }}
                        </p>
                    </div>
                    <Form
                        v-else
                        v-bind="replyToInquiry.form(inquiry.id)"
                        v-slot="{ errors, processing }"
                        class="mt-4 grid gap-2"
                    >
                        <label
                            :for="`reply-${inquiry.id}`"
                            class="text-sm font-medium"
                            >Reply</label
                        >
                        <textarea
                            :id="`reply-${inquiry.id}`"
                            name="reply"
                            required
                            rows="3"
                            class="rounded-md border px-3 py-2 text-sm"
                        />
                        <p v-if="errors.reply" class="text-sm text-destructive">
                            {{ errors.reply }}
                        </p>
                        <button
                            type="submit"
                            :disabled="processing"
                            class="w-fit rounded-md bg-primary px-4 py-2 text-sm text-primary-foreground disabled:opacity-50"
                        >
                            {{ processing ? 'Sending...' : 'Send reply' }}
                        </button>
                    </Form>
                </article>
            </div>
            <p v-else class="mt-3 text-sm text-muted-foreground">
                No contact inquiries yet.
            </p>
        </section>

        <section class="mt-10">
            <h2 class="text-xl font-semibold">Newsletter subscribers</h2>
            <div
                v-if="subscribers.length"
                class="mt-4 overflow-x-auto rounded-xl border bg-background"
            >
                <table class="w-full min-w-[480px] text-left text-sm">
                    <thead class="border-b bg-muted/40 text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Email</th>
                            <th class="px-4 py-3 font-medium">Subscribed</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="subscriber in subscribers"
                            :key="subscriber.id"
                            class="border-b last:border-0"
                        >
                            <td class="px-4 py-3">{{ subscriber.email }}</td>
                            <td class="px-4 py-3">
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
            <p v-else class="mt-3 text-sm text-muted-foreground">
                No newsletter subscribers yet.
            </p>
        </section>
    </div>
</template>
