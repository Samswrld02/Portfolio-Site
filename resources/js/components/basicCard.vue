<script setup>
defineProps({
    subheader: String,
    title: String,
});
</script>

<template>
    <div
        class="card w-96 rounded-none border-[0.1px] border-white/20 bg-gray-400/10 p-5 card-border"
    >
        <div class="card-body">
            <p>{{ subheader }}</p>
            <h2 class="mr-auto card-title py-20 text-3xl">{{ title }}</h2>
            <p>
                The most complex systems must feel effortless to the user. I
                prioritize structural integrity over visual noise, ensuring that
                every interaction has purpose
            </p>
        </div>
    </div>
</template>
