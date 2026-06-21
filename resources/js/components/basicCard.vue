<script setup>

    defineProps({
        subheader: String,
        title: String
    });

</script>

<template>
<div class="card card-border rounded-none bg-gray-400/10 border-white/20 p-5 border-[0.1px]  w-96">
  <div class="card-body">
    <p>{{ subheader }}</p>
    <h2 class="card-title mr-auto text-3xl py-20">{{title}}</h2>
    <p>The most complex systems must feel effortless to the user. I prioritize structural integrity over visual noise, ensuring that every interaction has purpose</p>
  </div>
</div>
   

</template>
