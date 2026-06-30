<script setup>
    import projectCard from '@/components/projectCard.vue';
    import { ref } from 'vue';
    import { usePage } from '@inertiajs/vue3';
    const page = usePage();

    defineProps({
        projects: Object
    })


    //interval for the succesmessage
    setInterval(() => {
        page.flash.message  = "";
    }, 3000);

    const name = ref("");
    
</script>

<template>
  <section class=" max-w-5xl mt-10 mx-auto">
    <div class="w-2/3 mx-auto mb-10 p-3 border border-white/20" v-if="page.flash.message">{{page.flash.message}}</div>
    <div class="mx-10 grid grid-cols-1 md:grid-cols-3  md:mx-auto gap-x-2 gap-y-2 w-fit">
            <projectCard  class="w-fit col-span-1 " v-for="project in projects" :key="project.id" :project="project"></projectCard>
    </div>
    
     <p>{{ name }}</p>
    <input class="border-orange border" v-model="name"/>
  </section>
    
</template>