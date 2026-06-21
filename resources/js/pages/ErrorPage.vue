<script setup>
 defineProps({
    status: Object
 })

</script>

<template>
    <section class="flex max-w-2xl mx-auto justify-center mt-5">
        <h1 class="text-3xl">Oops, an error has occured: {{ status }}</h1>
    </section>
</template>