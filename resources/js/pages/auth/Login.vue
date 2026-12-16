<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TeamInvitationAlert from '@/components/TeamInvitationAlert.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login as authorLogin } from '@/routes/author';
import { login as adminLogin } from '@/routes/admin';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import type { TeamInvitationContext } from '@/types';

const props = withDefaults(
    defineProps<{
        role?: 'admin' | 'author';
        status?: string;
        canResetPassword?: boolean;
        teamInvitation?: TeamInvitationContext | null;
    }>(),
    {
        role: 'author',
        canResetPassword: false,
        teamInvitation: null,
    },
);
</script>

<template>
    <Head :title="props.role === 'admin' ? 'Admin login' : 'Author login'" />

    <main
        class="flex min-h-screen items-center justify-center bg-muted/40 px-4 py-10"
    >
        <section
            class="w-full max-w-md rounded-xl border bg-background p-8 shadow-sm"
        >
            <a href="/" class="text-sm text-muted-foreground">Book Promotion</a>
            <h1 class="mt-6 text-2xl font-semibold">
                {{ props.role === 'admin' ? 'Admin login' : 'Author login' }}
            </h1>
            <p class="mt-2 text-sm text-muted-foreground">
                Sign in to manage your
                {{
                    props.role === 'admin'
                        ? 'platform'
                        : 'books and promotions'
                }}.
            </p>

            <div
                v-if="status"
                class="mt-4 text-center text-sm font-medium text-green-600"
            >
                {{ status }}
            </div>

            <TeamInvitationAlert
                v-if="teamInvitation"
                :invitation="teamInvitation"
                action="Log in"
            />

            <Form
                v-bind="store.form()"
                :reset-on-success="['password']"
                v-slot="{ errors, processing }"
                class="mt-6 flex flex-col gap-6"
            >
                <input type="hidden" name="role" :value="props.role" />
                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        required
                        v-focus
                        autocomplete="email"
                        placeholder="email@example.com"
                    />
                    <InputError :message="errors.email" />
                </div>

                <div class="grid gap-2">
                    <div class="flex items-center justify-between">
                        <Label for="password">Password</Label>
                        <TextLink
                            v-if="props.canResetPassword"
                            :href="request()"
                            class="text-sm"
                        >
                            Forgot password?
                        </TextLink>
                    </div>
                    <PasswordInput
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Password"
                    />
                    <InputError :message="errors.password" />
                </div>

                <Label for="remember" class="flex items-center gap-3">
                    <Checkbox id="remember" name="remember" />
                    <span>Remember me</span>
                </Label>

                <Button
                    type="submit"
                    class="w-full"
                    :disabled="processing"
                    data-test="login-button"
                >
                    <Spinner v-if="processing" />
                    Log in
                </Button>
            </Form>

            <p
                v-if="props.role === 'author'"
                class="mt-6 text-center text-sm text-muted-foreground"
            >
                New author?
                <TextLink href="/register">Create an account</TextLink>
            </p>
            <p class="mt-4 text-center text-sm text-muted-foreground">
                <TextLink
                    :href="
                        props.role === 'admin'
                            ? authorLogin.url()
                            : adminLogin.url()
                    "
                >
                    {{
                        props.role === 'admin' ? 'Author login' : 'Admin login'
                    }}
                </TextLink>
            </p>
        </section>
    </main>
</template>
