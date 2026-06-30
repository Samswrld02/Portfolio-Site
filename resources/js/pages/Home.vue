<script setup>
import { Link, Head } from '@inertiajs/vue3';
import Philosophy from './Philosophy.vue';
import { index } from '@/actions/App/Http/Controllers/ProjectController.js';
</script>

<template>
    <!-- hero section -->
    <section>
        <div class="group relative h-150">
            <!-- hero image -->
            <img
                src="/images/pages/home/hero.png"
                class="absolute h-150 w-full object-cover opacity-30 transition duration-200 ease-in-out group-hover:opacity-50 hover:opacity-50"
                alt="hero image of building"
            />

            <div
                class="absolute mx-5 flex h-full flex-col justify-center gap-4"
            >
                <!-- textarea -->
                <div class="flex flex-col gap-4">
                    <p
                        class="w-fit border border-white/40 px-2 py-1 text-[13px] font-bold text-white/40"
                    >
                        ARCHITECT OF PERFORMANCE
                    </p>
                    <h1 class="text-5xl font-extrabold text-white">
                        Specializing in
                        <span class="italic">monolithic efficiency</span> and
                        modern
                        <span class="border-b border-white">reactivity.</span>
                    </h1>
                    <p>
                        I build systems where precision meets scale. Stripping
                        away the redundant to reveal the essential core of
                        high-performance digital products.
                    </p>
                </div>

                <!-- buttons -->
                <div class="mt-10 flex gap-4 text-[10px] font-bold">
                    <Link
                        :href="index.url()"
                        class="btn-wide w-fit bg-white px-15 py-6 text-[1.2em] font-bold text-black transition delay-100 duration-200 ease-in-out hover:-translate-y-1 hover:scale-110"
                        >VIEW PROJECTS</Link
                    >
                    <Link
                        href=""
                        class="btn-wide w-fit border border-white bg-transparent px-15 py-6 text-[1.2em] transition delay-100 duration-200 ease-in-out hover:-translate-y-1 hover:scale-110"
                        >START A PROJECT</Link
                    >
                </div>
            </div>
        </div>
    </section>

    <section class="mt-5 mb-5">
        <!-- philosophy subpage -->
        <Philosophy></Philosophy>
    </section>
</template>
