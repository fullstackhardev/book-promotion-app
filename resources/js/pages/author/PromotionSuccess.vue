<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { formatCurrency } from '@/lib/formatCurrency';
import { promotions as authorPromotions } from '@/routes/author';

defineProps<{
    promotion: {
        bookTitle: string;
        planName: string;
        amount: number;
        status: string;
        startDate: string | null;
        endDate: string | null;
    };
}>();
</script>

<template>
    <Head title="Promotion checkout" />
    <section class="mx-auto max-w-xl rounded-xl border bg-background p-8">
        <h1 class="text-2xl font-semibold">Checkout returned</h1>
        <p class="mt-3 text-sm leading-6 text-muted-foreground">
            Your promotion for
            <strong class="text-foreground">{{ promotion.bookTitle }}</strong>
            on the {{ promotion.planName }} plan is
            <strong class="text-foreground capitalize">{{
                promotion.status
            }}</strong
            >.
        </p>
        <p class="mt-2 text-sm text-muted-foreground">
            Amount: {{ formatCurrency(promotion.amount) }}
        </p>
        <p
            v-if="promotion.startDate && promotion.endDate"
            class="mt-2 text-sm text-muted-foreground"
        >
            Promotion dates: {{ promotion.startDate }} to
            {{ promotion.endDate }}
        </p>
        <p
            v-if="promotion.status === 'pending'"
            class="mt-4 rounded-md bg-muted px-4 py-3 text-sm"
        >
            Stripe is still confirming the payment. Refresh this page in a
            moment to check the latest status.
        </p>
        <p
            v-else-if="promotion.status === 'paid'"
            class="mt-4 rounded-md bg-green-50 px-4 py-3 text-sm text-green-800 dark:bg-green-950/40 dark:text-green-200"
        >
            Payment confirmed. Your promotion is booked.
        </p>
        <Link
            :href="authorPromotions.url()"
            class="mt-6 inline-flex rounded-md border px-4 py-2 text-sm hover:bg-muted"
        >
            Back to promotions
        </Link>
    </section>
</template>
