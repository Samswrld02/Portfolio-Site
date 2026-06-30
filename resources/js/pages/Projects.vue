<script setup>
import projectCard from '@/components/projectCard.vue';
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
const page = usePage();

defineProps({
    projects: Object,
});

//interval for the succesmessage
setInterval(() => {
    page.flash.message = '';
}, 3000);

const name = ref('');
</script>

<template>
    <section class="mx-auto mt-10 max-w-5xl">
        <div
            class="mx-auto mb-10 w-2/3 border border-white/20 p-3"
            v-if="page.flash.message"
        >
            {{ page.flash.message }}
        </div>
        <div
            class="mx-10 grid w-fit grid-cols-1 gap-x-2 gap-y-2 md:mx-auto md:grid-cols-3"
        >
            <projectCard
                class="col-span-1 w-fit"
                v-for="project in projects"
                :key="project.id"
                :project="project"
            ></projectCard>
        </div>

        <p>{{ name }}</p>
        <input class="border-orange border" v-model="name" />
    </section>
</template>
