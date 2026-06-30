<script setup>
//menu icon
import { Menu } from '@lucide/vue';
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import HomeController from '@/actions/App/Http/Controllers/HomeController';
import { index } from '@/actions/App/Http/Controllers/ProjectController';
import SkillsController from '@/actions/App/Http/Controllers/SkillsController';

//get current url
const page = computed(() => {
    // console.log(usePage().url)
    // console.log(SkillsController.index())
    return usePage().url;
});

defineProps({
    auth: Object,
});
</script>

<template>
    <div class="">
        <input id="my-drawer-1" type="checkbox" class="drawer-toggle" />
        <div class="drawer-content">
            <!-- Page content here -->
            <label
                for="my-drawer-1"
                class="drawer-button btn rounded-none bg-black px-4 text-white"
            >
                <Menu />
            </label>
        </div>
        <div class="drawer-side">
            <label
                for="my-drawer-1"
                aria-label="close sidebar"
                class="drawer-overlay"
            ></label>
            <ul class="menu min-h-full w-fit bg-black/50 px-4 pr-6 text-[1rem]">
                <!-- Sidebar content here -->
                <li class="">
                    <Link
                        prefetch
                        :href="HomeController.index()"
                        :class="[
                            'rounded-none hover:scale-110 hover:text-green-400',
                            page == '/'
                                ? 'border-b border-white'
                                : 'border-b-0',
                        ]"
                        >HOME</Link
                    >
                </li>
                <li>
                    <Link
                        prefetch
                        :href="index.url()"
                        :class="[
                            'rounded-none hover:scale-110 hover:text-green-400',
                            page == index.url()
                                ? 'border-b border-white'
                                : 'border-b-0',
                        ]"
                        >PROJECTS</Link
                    >
                </li>
                <li>
                    <Link
                        prefetch
                        :href="SkillsController.index()"
                        :class="[
                            'rounded-none hover:scale-110 hover:text-green-400',
                            page == SkillsController.index().url
                                ? 'border-b border-white'
                                : 'border-b-0',
                        ]"
                        >STACK</Link
                    >
                </li>
                <li>
                    <Link
                        href="/contact"
                        :class="[
                            'rounded-none hover:scale-110 hover:text-green-400',
                            page == '/contact'
                                ? 'border-b border-white'
                                : 'border-b-0',
                        ]"
                        >CONTACTS</Link
                    >
                </li>
                <li>
                    <Link
                        v-if="auth"
                        href="/Dashboard"
                        :class="[
                            'hover:scale-110 hover:text-green-400',
                            page == '/Dashboard'
                                ? 'border-b border-white'
                                : 'border-b-0',
                        ]"
                        >DASHBOARD</Link
                    >
                </li>
            </ul>
        </div>
    </div>
</template>
