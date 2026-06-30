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
        remember: true
    });
    
</script>

<template>
    <div class="max-w-3xl  mx-auto py-10 ">
        <h1 class="text-center text-3xl bg">Login_</h1>
        <div class="mx-auto mt-5 max-w-md bg-white/10 py-2 rounded-md border border-white/20">
            <form class="flex flex-col gap-10 mt-10 items-center" @submit.prevent="form.post('login')">
                <div class="flex w-full px-10  mx-auto flex-col gap-3">
                    <Input v-model="form.email" type="email" placeholder="Email"/>
                    <Input v-model="form.password" type="password" placeholder="password"/>
                </div>

                <div v-if="page.flash.errors">{{ page.flash.errors }}</div>
                <div class="flex w-2/3 gap-3 pb-6">
                    <Button class="flex-1">Login</Button>
                    <Link :href="RegistrationController.create()" class="btn border bg-black/80 border-white/20 flex-1">Register</Link>
                </div>
            </form>
        </div>
   </div>
    
</template>