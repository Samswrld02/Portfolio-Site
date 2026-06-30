<script setup>
import basicCard from '@/components/basicCard.vue';
</script>

<template>
    <section
        class="mx-10 flex flex-col items-center gap-15 md:items-stretch xl:mx-auto xl:w-2/3"
    >
        <h1 class="mt-10 text-4xl font-bold">Philosophy</h1>
        <div
            class="flex flex-col items-center gap-3 md:flex-row md:items-stretch"
        >
            <basicCard
                class="w-full md:w-0 md:grow-2"
                title="Brutal Clarity"
                subheader="01 / SIMPLICITY"
            ></basicCard>
            <basicCard
                class="w-full bg-white text-black md:w-0 md:grow"
                title="Zero Latency"
                subheader="02 / REACTIVITY"
            ></basicCard>
        </div>
    </section>
</template>
