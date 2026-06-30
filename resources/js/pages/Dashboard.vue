<script setup>
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <p class="text-center" v-if="page.flash.message">
        {{ page.flash.message }}
    </p>
</template>
