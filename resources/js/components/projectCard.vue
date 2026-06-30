<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    project: Object,
});
</script>

<template>
    <div
        class="bg-base-20 card w-96 rounded-none border-[0.5px] border-white/20 shadow-sm"
    >
        <div class="card-body">
            <h2 class="card-title">{{ project.title }}</h2>
            <p>{{ project.description }}</p>
            <div class="card-actions justify-end">
                <Link :href="project.url">Check out project</Link>
            </div>
        </div>
    </div>
</template>
