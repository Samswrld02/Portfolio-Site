<script setup>
    import projectCard from '@/components/projectCard.vue';
    import { ref } from 'vue';

    defineProps({
        projects: Object
    })

    
    const name = ref("");
    
</script>

<template>
  <section class=" max-w-5xl mt-10 mx-auto">
    <div class="mx-10 grid grid-cols-1 md:grid-cols-3  md:mx-auto gap-x-2 gap-y-2 w-fit">
            <projectCard  class="w-fit col-span-1 " v-for="project in projects" :key="project.id" :project="project"></projectCard>
    </div>
    
    

     <p>{{ name }}</p>
    <input class="border-orange border" v-model="name"/>
  </section>
    
</template>