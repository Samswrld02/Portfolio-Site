<script setup>
import SkillCard from '@/components/skillCard.vue';
import { ref, onMounted, onUnmounted, computed } from 'vue';
const phrases = [
    'initialising Docker setup',
    'Check environment',
    'setting up vue components',
];

const currentIndex = ref(0);
const currentText = ref(phrases[0]);
let intervalId = null;
let intervalId2 = null;

//for the spacebar
const space = ref(true);

onMounted(() => {
    //cycle through array of text every 2000 ms
    intervalId = setInterval(() => {
        //reset index, create pattern 0, 1, 2,0,1,2
        currentIndex.value = (currentIndex.value + 1) % phrases.length;
        console.log(currentIndex.value);
        currentText.value = phrases[currentIndex.value];
    }, 4000);

    //interval for the spacebar after text
    intervalId2 = setInterval(() => {
        space.value = !space.value;
    }, 600);
});

onUnmounted(() => {
    clearInterval(intervalId);
    clearInterval(intervalId2);
});
</script>

<template>
    <section class="mb-20 md:mx-20">
        <!-- heading -->
        <div
            class="flex justify-center px-3 py-10 md:flex-none md:justify-normal"
        >
            <div class="border-l-3 px-4">
                <h1 class="text-3xl font-bold text-white">TECH_STACK</h1>
                <p class="text-xs">
                    ARCHITECHTURE & INFRASTRUCTURE PROTOCOL V4.0
                </p>
            </div>
        </div>

        <!-- cards section-->
        <div
            class="mx-auto flex w-fit flex-col border border-white/30 border-x-transparent md:w-full md:flex-row md:justify-center"
        >
            <!-- group 1 -->
            <div class="border-r-white/20 px-3 py-3 md:border-r">
                <h1 class="mt-4">01. CORE FRAMEWORKS</h1>
                <div class="my-10 flex flex-col gap-10">
                    <SkillCard class="">
                        <h1 class="text-sm">LARAVEL</h1>
                        <p class="text-sm">
                            The PHP Framework for Web Artisans. Handling backend
                            logic, security and API layers.
                        </p>
                    </SkillCard>
                    <SkillCard class="">
                        <h1 class="text-sm">VUE.JS</h1>
                        <p class="text-sm">
                            The Progressive Javascript Framework. Architechting
                            reactive UIs with Composition API
                        </p>
                    </SkillCard>
                    <SkillCard class="">
                        <h1 class="text-sm">INERTIA.JS</h1>
                        <p class="text-sm">
                            The Modern Monolith bridge. Routing and state
                            management between server and client.
                        </p>
                    </SkillCard>
                </div>
            </div>

            <!-- group 2 -->
            <div class="border-r-white/20 px-3 py-3 md:border-r">
                <h1 class="mt-4">02. DESIGN & STYLING</h1>
                <div class="my-10 flex flex-col gap-10">
                    <SkillCard class="grow">
                        <h1 class="text-sm">TAILWIND CSS</h1>
                        <p class="text-sm">
                            The PHP Framework for Web Artisans. Handling backend
                            logic, security and API layers.
                        </p>
                    </SkillCard>
                    <SkillCard class="grow-2">
                        <h1 class="text-sm">LARAVEL</h1>
                        <p class="text-sm">
                            The PHP Framework for Web Artisans. Handling backend
                            logic, security and API layers.
                        </p>
                    </SkillCard>

                    <div class="grow"></div>
                </div>
            </div>

            <!-- group-3 -->
            <div class="px-3 py-3">
                <h1 class="mt-4">03. INFRA & CI/CD</h1>
                <div class="my-10 flex flex-col gap-10">
                    <SkillCard class="">
                        <h1 class="text-sm">DOCKER</h1>
                        <p class="text-sm">
                            The PHP Framework for Web Artisans. Handling backend
                            logic, security and API layers.
                        </p>
                    </SkillCard>
                    <SkillCard class="">
                        <h1 class="text-sm">GITHUB ACTIONS</h1>
                        <p class="text-sm">
                            The PHP Framework for Web Artisans. Handling backend
                            logic, security and API layers.
                        </p>
                    </SkillCard>
                    <SkillCard class="w-full">
                        <h1 class="text-xs">SYSTEM_LOG</h1>
                        <p class="text-sm text-green-600">
                            {{ currentText }}{{ space ? ' _' : '' }}
                        </p>
                    </SkillCard>
                </div>
            </div>
        </div>
    </section>
</template>
