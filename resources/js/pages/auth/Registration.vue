<script setup>
    import { useForm, Link } from '@inertiajs/vue3';
    import Input from '@/components/ui/input/Input.vue';
    import Button from '@/components/button.vue';
    import { usePage } from '@inertiajs/vue3';
    import LoginController from '@/actions/App/Http/Controllers/Auth/LoginController';
    const page = usePage();

     const form = useForm({
        name: null,
        email: null,
        password: null,
        passwordConfirm: null,
        remember: true
    });
    
</script>

<template>
    <div class="max-w-3xl  mx-auto py-10 ">
        <h1 class="text-center text-3xl bg">Register_</h1>
        <div class="mx-auto mt-5 max-w-md bg-white/10 py-2 rounded-md border border-white/20">
            <form class="flex flex-col gap-10 mt-10 items-center" @submit.prevent="form.post('register')">
                <div class="flex w-full px-10  mx-auto flex-col gap-3">
                    <Input v-model="form.name"  placeholder="Name"/>
                    <div v-if="form.errors.email">{{ form.errors.email }}</div>
                    <Input v-model="form.email" type="email" placeholder="Email"/>
                    <div v-if="form.errors.email">{{ form.errors.email }}</div>
                    <Input v-model="form.password" type="password" placeholder="Password"/>
                    <div v-if="form.errors.password">{{ form.errors.password }}</div>
                    <Input v-model="form.passwordConfirm" type="password" placeholder="Repeat password"/>
                    <div v-if="form.errors.passwordConfirm">{{ form.errors.passwordConfirm }}</div>
                </div>

                <div v-if="page.flash.errors">{{ page.flash.errors }}</div>
                <div class="flex w-2/3 gap-3 pb-6">
                    <Link :href="LoginController.create()" class="btn border bg-black/80 border-white/20 flex-1">Login</Link>
                    <Button type="submit"  class="flex-1">Register</Button>
                </div>
            </form>
        </div>
   </div>

   {{ form.passwordConfirm }}
   {{ form.password }}
    
</template>