<script setup>
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';

defineProps({
    url: String,
});
</script>

<template>
    <Avatar>
        <AvatarImage :src="url" />
        <AvatarFallback>CN</AvatarFallback>
    </Avatar>
</template>
