<script setup>
import { ref } from 'vue';

const activity = ref(false);

const handleChange = () => {
    return activity.value = !activity.value;
    
}

</script>


<template>
<div class="card w-full bg-black/10 rounded-none border border-white/20 card-xs shadow-sm">
  <div class="card-body">
    <div class="justify-end card-actions">
      <button @mouseover="handleChange" @mouseout="handleChange" :class="['btn btn-xs bg-white/5 border-2 border-white/20 rounded-none', activity ? 'bg-white/100 text-black' : '']">{{ activity ? "ACTIVE" : 'STABLE'  }}</button>
    </div>
    <slot/>
  </div>
</div>
</template>
