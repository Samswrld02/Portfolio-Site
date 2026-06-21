<script setup>

</script>

<template>
<ul @mouseleave="$emit('closeMenu')" class="menu menu-active  bg-black/50 border border-white/30 w-50">
    <li class="hover:text-green-400" ><a>Home</a></li>
    <li class="hover:text-green-400"><a>Projects</a></li>
    <li class="hover:text-green-400"><a>Contact</a></li>
</ul>
</template>
