<script setup>
import basicCard from '@/components/basicCard.vue';
</script>

<template>
    <section class="mx-10 xl:w-2/3 xl:mx-auto flex flex-col gap-15 items-center md:items-stretch">
        <h1 class="font-bold text-4xl mt-10">Philosophy</h1>
        <div class="flex flex-col items-center md:flex-row md:items-stretch gap-3 ">
            <basicCard class="md:grow-2 md:w-0 w-full" title="Brutal Clarity" subheader="01 / SIMPLICITY"></basicCard>
            <basicCard class="md:grow md:w-0 w-full bg-white text-black" title="Zero Latency" subheader="02 / REACTIVITY"></basicCard>
        </div>
    </section>
</template>
