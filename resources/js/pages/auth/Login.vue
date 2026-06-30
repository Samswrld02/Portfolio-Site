<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import Input from '@/components/ui/input/Input.vue';
import Button from '@/components/button.vue';
import { usePage } from '@inertiajs/vue3';
import RegistrationController from '@/actions/App/Http/Controllers/Auth/RegistrationController';
const page = usePage();

const form = useForm({
    email: null,
    password: null,
    remember: true,
});
</script>

<template>
    <div class="mx-auto max-w-3xl py-10">
        <h1 class="bg text-center text-3xl">Login_</h1>
        <div
            class="mx-auto mt-5 max-w-md rounded-md border border-white/20 bg-white/10 py-2"
        >
            <form
                class="mt-10 flex flex-col items-center gap-10"
                @submit.prevent="form.post('login')"
            >
                <div class="mx-auto flex w-full flex-col gap-3 px-10">
                    <Input
                        v-model="form.email"
                        type="email"
                        placeholder="Email"
                    />
                    <Input
                        v-model="form.password"
                        type="password"
                        placeholder="password"
                    />
                </div>

                <div v-if="page.flash.errors">{{ page.flash.errors }}</div>
                <div class="flex w-2/3 gap-3 pb-6">
                    <Button class="flex-1">Login</Button>
                    <Link
                        :href="RegistrationController.create()"
                        class="btn flex-1 border border-white/20 bg-black/80"
                        >Register</Link
                    >
                </div>
            </form>
        </div>
    </div>
</template>
