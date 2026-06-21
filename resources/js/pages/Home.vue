<script setup >
import {Link,Head } from '@inertiajs/vue3';
import Philosophy from './Philosophy.vue';
import { index } from '@/actions/App/Http/Controllers/ProjectController.js';

</script>

<template>


    <!-- hero section -->
    <section>
        <div class="relative h-150 group">
            <!-- hero image -->
            <img src="/images/pages/home/hero.png" class="w-full hover:opacity-50  absolute object-cover h-150 opacity-30 group-hover:opacity-50 transition ease-in-out duration-200" alt="hero image of building">

            <div class="mx-5 flex flex-col absolute gap-4  justify-center h-full">
                <!-- textarea -->
                <div class=" flex  flex-col gap-4 ">
                    <p class="py-1 px-2 w-fit border border-white/40 text-white/40 text-[13px] font-bold">ARCHITECT OF PERFORMANCE</p>
                    <h1 class="text-white font-extrabold text-5xl">Specializing in <span class="italic">monolithic efficiency</span> and modern <span class="border-b border-white">reactivity.</span></h1>
                    <p>I build systems where precision meets scale. Stripping away the redundant to reveal the essential core of high-performance digital products.</p>
                </div>

                <!-- buttons -->
                <div class="text-[10px] font-bold flex gap-4 mt-10">
                    <Link :href="index.url()" class="btn-wide w-fit transition delay-100 duration-200 ease-in-out hover:-translate-y-1 hover:scale-110 bg-white px-15 py-6 text-black text-[1.2em] font-bold">VIEW PROJECTS</Link>
                    <Link href="" class="btn-wide bg-transparent transition delay-100 duration-200 ease-in-out hover:-translate-y-1 hover:scale-110 border border-white w-fit text-[1.2em]  px-15 py-6">START A PROJECT</Link>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-5 mb-5">
        <!-- philosophy subpage -->
        <Philosophy></Philosophy>
    </section>

</template>
