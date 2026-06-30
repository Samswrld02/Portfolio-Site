<script setup>
import { Link } from '@inertiajs/vue3';
import HomeController from '@/actions/App/Http/Controllers/HomeController';
import ProjectController from '@/actions/App/Http/Controllers/ProjectController';
import SkillsController from '@/actions/App/Http/Controllers/SkillsController';
</script>

<template>
    <ul
        @mouseleave="$emit('closeMenu')"
        class="menu w-50 border border-white/30 menu-active bg-black/50"
    >
        <li class="hover:text-green-400">
            <Link prefetch :href="HomeController.index()">Home</Link>
        </li>
        <li class="hover:text-green-400">
            <Link prefetch :href="ProjectController.index()">Projects</Link>
        </li>
        <li class="hover:text-green-400">
            <Link prefetch :href="SkillsController.index()">Stack</Link>
        </li>
    </ul>
</template>
