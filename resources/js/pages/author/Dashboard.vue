<script setup lang="ts">
import { Form, Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { formatCurrency } from '@/lib/formatCurrency';
import {
    store as storeBook,
    update as updateBook,
    destroy as destroyBook,
} from '@/routes/author/books';
import { promotions as authorPromotions } from '@/routes/author';

type Book = {
    id: number;
    title: string;
    description: string;
    price: number | string;
    coverImageUrl: string | null;
};

defineProps<{
    books: Book[];
}>();

const editingBookId = ref<number | null>(null);
const form = useForm({
    title: '',
    description: '',
    price: '',
    cover_image: null as File | null,
});

function chooseBook(book: Book): void {
    editingBookId.value = book.id;
    form.title = book.title;
    form.description = book.description;
    form.price = String(book.price);
    form.clearErrors();
}

function cancelEdit(): void {
    editingBookId.value = null;
    form.reset();
    form.clearErrors();
}

function setCoverImage(event: Event): void {
    const input = event.target as HTMLInputElement;
    form.cover_image = input.files?.[0] ?? null;
}

function submitBook(): void {
    const options = {
        forceFormData: true,
        onSuccess: () => cancelEdit(),
    };

    if (editingBookId.value) {
        form.patch(updateBook.url(editingBookId.value), options);
        return;
    }

    form.post(storeBook.url(), options);
}
</script>

<template>
    <Head title="My books" />
    <div>
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold">My books</h1>
                <p class="mt-2 text-sm text-muted-foreground">
                    Add and manage the books shown on the public website.
                </p>
            </div>
            <Link
                :href="authorPromotions.url()"
                class="rounded-md border bg-background px-4 py-2 text-sm hover:bg-muted"
            >
                View promotions
            </Link>
        </div>

        <section class="mt-8 rounded-xl border bg-background p-6">
            <h2 class="text-lg font-semibold">
                {{ editingBookId ? 'Edit book' : 'Add a book' }}
            </h2>
            <form class="mt-5 grid gap-4" @submit.prevent="submitBook">
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="grid gap-2 text-sm">
                        Title
                        <input
                            v-model="form.title"
                            required
                            maxlength="255"
                            class="rounded-md border bg-background px-3 py-2 text-foreground placeholder:text-muted-foreground"
                        />
                        <span
                            v-if="form.errors.title"
                            class="text-destructive"
                            >{{ form.errors.title }}</span
                        >
                    </label>
                    <label class="grid gap-2 text-sm">
                        Price (INR)
                        <input
                            v-model="form.price"
                            type="number"
                            min="0"
                            step="0.01"
                            required
                            class="rounded-md border bg-background px-3 py-2 text-foreground placeholder:text-muted-foreground"
                        />
                        <span
                            v-if="form.errors.price"
                            class="text-destructive"
                            >{{ form.errors.price }}</span
                        >
                    </label>
                </div>
                <label class="grid gap-2 text-sm">
                    Description
                    <textarea
                        v-model="form.description"
                        required
                        rows="4"
                        class="rounded-md border bg-background px-3 py-2 text-foreground placeholder:text-muted-foreground"
                    />
                    <span
                        v-if="form.errors.description"
                        class="text-destructive"
                        >{{ form.errors.description }}</span
                    >
                </label>
                <label class="grid gap-2 text-sm">
                    Cover image (JPG, PNG or WebP; up to 2 MB)
                    <input
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="rounded-md border bg-background px-3 py-2 text-foreground file:mr-3 file:rounded-md file:border-0 file:bg-muted file:px-3 file:py-1 file:text-foreground"
                        @change="setCoverImage"
                    />
                    <span
                        v-if="form.errors.cover_image"
                        class="text-destructive"
                        >{{ form.errors.cover_image }}</span
                    >
                </label>
                <div class="flex flex-wrap gap-3">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-md bg-primary px-4 py-2 text-sm text-primary-foreground disabled:opacity-50"
                    >
                        {{
                            form.processing
                                ? 'Saving...'
                                : editingBookId
                                  ? 'Save changes'
                                  : 'Add book'
                        }}
                    </button>
                    <button
                        v-if="editingBookId"
                        type="button"
                        class="rounded-md border bg-background px-4 py-2 text-sm hover:bg-muted"
                        @click="cancelEdit"
                    >
                        Cancel
                    </button>
                </div>
            </form>
        </section>

        <section class="mt-10">
            <h2 class="text-xl font-semibold">
                Your books
                <span class="text-muted-foreground">({{ books.length }})</span>
            </h2>
            <div v-if="books.length" class="mt-4 grid gap-4 md:grid-cols-2">
                <article
                    v-for="book in books"
                    :key="book.id"
                    class="flex gap-4 rounded-xl border bg-background p-4"
                >
                    <img
                        v-if="book.coverImageUrl"
                        :src="book.coverImageUrl"
                        :alt="`${book.title} cover`"
                        class="h-28 w-20 rounded object-cover"
                    />
                    <div
                        v-else
                        class="flex h-28 w-20 shrink-0 items-center justify-center rounded bg-muted text-center text-xs text-muted-foreground"
                    >
                        No cover
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="font-semibold">{{ book.title }}</h3>
                        <p class="mt-1 text-sm font-medium">
                            {{ formatCurrency(book.price) }}
                        </p>
                        <p
                            class="mt-2 line-clamp-2 text-sm text-muted-foreground"
                        >
                            {{ book.description }}
                        </p>
                        <div class="mt-3 flex gap-3 text-sm">
                            <button
                                type="button"
                                class="underline underline-offset-4"
                                @click="chooseBook(book)"
                            >
                                Edit
                            </button>
                            <Form
                                v-bind="destroyBook.form(book.id)"
                                v-slot="{ processing }"
                            >
                                <button
                                    type="submit"
                                    :disabled="processing"
                                    class="text-destructive underline underline-offset-4"
                                >
                                    Delete
                                </button>
                            </Form>
                        </div>
                    </div>
                </article>
            </div>
            <p
                v-else
                class="mt-4 rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground"
            >
                You haven't added any books yet.
            </p>
        </section>
    </div>
</template>
