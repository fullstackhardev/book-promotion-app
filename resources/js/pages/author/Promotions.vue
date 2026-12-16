<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { formatCurrency } from '@/lib/formatCurrency';
import { store as storePromotion } from '@/routes/author/promotions';
import { dashboard as authorDashboard } from '@/routes/author';

type BookOption = { id: number; title: string };
type Plan = { id: string; name: string; amount: number };
type Promotion = {
    id: number;
    book_id: number | null;
    book_title: string;
    plan_name: string;
    amount: number;
    status: string;
    created_at: string;
    start_date: string | null;
    end_date: string | null;
};

defineProps<{
    books: BookOption[];
    plans: Plan[];
    promotions: Promotion[];
    checkoutAvailable: boolean;
    checkoutCancelled: boolean;
}>();

const today = new Date();
const minimumPromotionDate = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;

const form = useForm<{
    book_id: number | '';
    plan_id: string;
    start_date: string;
    end_date: string;
    checkout?: string;
}>({
    book_id: '' as number | '',
    plan_id: '',
    start_date: '',
    end_date: '',
});

function selectPlan(plan: Plan): void {
    form.plan_id = plan.id;
}

function bookPromotion(): void {
    form.post(storePromotion.url());
}
</script>

<template>
    <Head title="Promotions" />
    <div>
        <h1 class="text-3xl font-semibold">Promotions</h1>
        <p class="mt-2 text-sm text-muted-foreground">
            Choose a plan and complete payment through Stripe Checkout.
        </p>

        <p
            v-if="checkoutCancelled"
            class="mt-4 rounded-md border bg-background px-4 py-3 text-sm text-muted-foreground"
        >
            Checkout was cancelled. No payment was made.
        </p>
        <p
            v-if="!checkoutAvailable"
            class="mt-4 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-200"
        >
            Stripe Checkout is not configured. Add STRIPE_SECRET and
            STRIPE_WEBHOOK_SECRET to your environment.
        </p>

        <form class="mt-6" @submit.prevent="bookPromotion">
            <section class="max-w-xl rounded-xl border bg-background p-5">
                <div class="grid gap-2">
                    <label for="book" class="text-sm font-medium"
                        >Book to promote</label
                    >
                    <select
                        id="book"
                        v-model="form.book_id"
                        required
                        class="w-full rounded-md border bg-background px-3 py-2 text-foreground"
                        :disabled="!books.length"
                    >
                        <option value="" disabled>Select a book</option>
                        <option
                            v-for="book in books"
                            :key="book.id"
                            :value="book.id"
                        >
                            {{ book.title }}
                        </option>
                    </select>
                    <p
                        v-if="form.errors.book_id"
                        class="text-sm text-destructive"
                    >
                        {{ form.errors.book_id }}
                    </p>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <label for="start_date" class="text-sm font-medium"
                            >Promotion starts</label
                        >
                        <input
                            id="start_date"
                            v-model="form.start_date"
                            type="date"
                            required
                            :min="minimumPromotionDate"
                            class="rounded-md border bg-background px-3 py-2 text-sm text-foreground"
                        />
                        <p
                            v-if="form.errors.start_date"
                            class="text-sm text-destructive"
                        >
                            {{ form.errors.start_date }}
                        </p>
                    </div>
                    <div class="grid gap-2">
                        <label for="end_date" class="text-sm font-medium"
                            >Promotion ends</label
                        >
                        <input
                            id="end_date"
                            v-model="form.end_date"
                            type="date"
                            required
                            :min="form.start_date || minimumPromotionDate"
                            class="rounded-md border bg-background px-3 py-2 text-sm text-foreground"
                        />
                        <p
                            v-if="form.errors.end_date"
                            class="text-sm text-destructive"
                        >
                            {{ form.errors.end_date }}
                        </p>
                    </div>
                </div>
            </section>
            <p v-if="!books.length" class="mt-3 text-sm text-muted-foreground">
                Add a book before checkout.
                <Link
                    :href="authorDashboard.url()"
                    class="underline underline-offset-4"
                    >Go to my books</Link
                >
            </p>

            <div
                v-if="plans.length"
                class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
            >
                <article
                    v-for="plan in plans"
                    :key="plan.id"
                    class="flex flex-col rounded-xl border bg-background p-5"
                >
                    <h2 class="text-lg font-semibold">{{ plan.name }}</h2>
                    <p class="mt-3 text-2xl font-semibold">
                        {{ formatCurrency(plan.amount) }}
                    </p>
                    <p class="mt-2 flex-1 text-sm text-muted-foreground">
                        One-time promotion for your selected book.
                    </p>
                    <button
                        type="submit"
                        :disabled="
                            form.processing ||
                            !books.length ||
                            !checkoutAvailable
                        "
                        class="mt-5 rounded-md bg-primary px-4 py-2 text-sm text-primary-foreground disabled:opacity-50"
                        @click="selectPlan(plan)"
                    >
                        {{
                            form.processing && form.plan_id === plan.id
                                ? 'Opening checkout...'
                                : 'Continue to checkout'
                        }}
                    </button>
                </article>
            </div>
            <p
                v-else
                class="mt-6 rounded-xl border border-dashed p-6 text-sm text-muted-foreground"
            >
                No promotion plans are available.
            </p>
            <p
                v-if="form.errors.checkout"
                class="mt-4 text-sm text-destructive"
            >
                {{ form.errors.checkout }}
            </p>
            <p v-if="form.errors.plan_id" class="mt-2 text-sm text-destructive">
                {{ form.errors.plan_id }}
            </p>
        </form>

        <section class="mt-12">
            <h2 class="text-xl font-semibold">My promotions</h2>
            <div
                v-if="promotions.length"
                class="mt-4 overflow-x-auto rounded-xl border bg-background"
            >
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="border-b bg-muted/40 text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Book</th>
                            <th class="px-4 py-3 font-medium">Plan</th>
                            <th class="px-4 py-3 font-medium">Booked</th>
                            <th class="px-4 py-3 font-medium">
                                Promotion dates
                            </th>
                            <th class="px-4 py-3 font-medium">Amount</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="promotion in promotions"
                            :key="promotion.id"
                            class="border-b last:border-0"
                        >
                            <td class="px-4 py-3">
                                {{ promotion.book_title }}
                            </td>
                            <td class="px-4 py-3">{{ promotion.plan_name }}</td>
                            <td class="px-4 py-3">
                                {{
                                    new Date(
                                        promotion.created_at,
                                    ).toLocaleDateString('en-IN')
                                }}
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    v-if="
                                        promotion.start_date &&
                                        promotion.end_date
                                    "
                                >
                                    {{ promotion.start_date.slice(0, 10) }} -
                                    {{ promotion.end_date.slice(0, 10) }}
                                </span>
                                <span v-else>Not scheduled</span>
                            </td>
                            <td class="px-4 py-3">
                                {{ formatCurrency(promotion.amount) }}
                            </td>
                            <td class="px-4 py-3 capitalize">
                                {{ promotion.status }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p
                v-else
                class="mt-4 rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground"
            >
                You haven't booked a promotion yet.
            </p>
        </section>
    </div>
</template>
