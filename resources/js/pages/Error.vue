<script setup>
defineProps({
    status: Object,
});
</script>

<template>
    <section class="mx-auto mt-5 flex max-w-2xl justify-center">
        <h1 class="text-3xl">Oops, an error has occured: {{ status }}</h1>
    </section>
</template>
