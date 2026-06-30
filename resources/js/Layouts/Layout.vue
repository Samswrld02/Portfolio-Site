<script setup >
import { Link, Head } from '@inertiajs/vue3';
import HomeController from '@/actions/App/Http/Controllers/HomeController';
import { index } from '@/actions/App/Http/Controllers/ProjectController';
import { computed } from 'vue';
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import SkillsController from '@/actions/App/Http/Controllers/SkillsController';
import Menu from '@/components/menu.vue';
import lightMode from '@/components/lightMode.vue';
import avatar from '@/components/avatar.vue';
import MobileNav from '@/components/mobileNav.vue';

//get current url 
const page = computed(() => {
    // console.log(usePage().url)
    // console.log(SkillsController.index())
    return usePage().url
});

const user = computed(() => {return usePage().props.auth?.user?.name});

//handle dashboard
const auth = computed(() => {
    if (usePage().props.auth?.user) {
        return usePage().props.auth.user;
    }
    else {
        return false
    };
})


const activeMenu = ref(false);
//toggle menu
const handleMenu = () => {
    activeMenu.value = !activeMenu.value
};

//handle light mode
const light = ref(false);

const toggeLight = () => {
    
    console.log(light.value);

    if (!light.value) {
        document.documentElement.setAttribute('data-theme', 'silk')
    }  else {
        document.documentElement.setAttribute('data-theme', 'black');
        // document.documentElement.classList.add('bg-black');
    }
    //reverse
    light.value = !light.value;
}

</script>

<template>
<Head :title="$page.component"></Head>
<div class="flex flex-col min-h-screen">
    <header>
        <nav class="bg-black/10 text-white py-5  border-b border-white/40"">
            <div class="flex items-center justify-between md:px-10 px-3 w-full">
                <MobileNav :auth="auth" class=" md:flex ml-3 md:hidden "></MobileNav>
                <div class=" justify-center md:justify-none  flex items-center gap-2">
                    <img src="/images/svg/terminal.svg">
                    <p class="font-extrabold font-mono  text-xl">SAM AL JABOURY</p>
                </div>
                <div class="hidden md:visbile md:flex  md:gap-4 font-mono font-bold text-white text-[0.9em]">
                    <Link prefetch :href="HomeController.index()" :class="[ 'hover:text-green-400 hover:scale-110',page == '/'  ? 'border-b border-white': 'border-b-0']" >HOME</Link>
                    <Link prefetch :href="index.url()" :class="['hover:text-green-400 hover:scale-110', page == index.url()  ? 'border-b border-white': 'border-b-0']">PROJECTS</Link>
                    <Link prefetch :href="SkillsController.index()" :class="['hover:text-green-400 hover:scale-110', page == SkillsController.index().url  ? 'border-b border-white': 'border-b-0']">STACK</Link>
                    <Link href="/contact" :class="['hover:text-green-400 hover:scale-110' ,page == '/contact'  ? 'border-b border-white': 'border-b-0']">CONTACTS</Link>
                    <Link v-if="auth"  href="/Dashboard" :class="['hover:text-green-400 hover:scale-110' ,page == '/Dashboard'  ? 'border-b border-white': 'border-b-0']">DASHBOARD</Link>
                </div>
                <div class=" md:flex flex gap-4 justify-center items-center md:justify-none">
                    <!-- display name of logged in user -->
                     <div>
                        <p v-if="user">Welcome: {{ user }}</p>
                     </div>
                    <div  class="mr-5 relative hidden md:visible ">
                        <a  @mouseover="handleMenu" class="btn border border-white/30 h-6 text-[0.8em] rounded-none bg-black/10 ">Menu</a>
                        <Menu v-on:closeMenu="handleMenu" :class="['z-3 absolute top-[100%]', !activeMenu ? 'hidden' : 'visible']"></Menu>
                    </div>
                    <lightMode v-on:toggleLight="toggeLight" ></lightMode>
                    <avatar url="https://github.com/shadcn.png"></avatar>
                </div>
            </div>
        </nav>
    </header>

    <main class="grow">
        
        <slot />
    </main>

    <footer class="">

        <div class="flex md:justify-between md:flex-row flex-col gap-3 md:gap-0 items-center  bg-white/5 p-10 py-15 ">
            <!-- info -->
            <div>
                <p class="text-white font-bold text-xl">SAM AL JABOURY</p>
                <p class="text-[12px]">@ 2026 SAM AL JABOURY</p>
            </div>

            <!-- links -->
            <div class="flex gap-6">
                <a href="https://github.com/Samswrld02">GITHUB</a>
                <a href="">LINKEDIN</a>
                <a href="">EMAIL</a>
            </div>
        </div>

    </footer>
    </div>


</template>
