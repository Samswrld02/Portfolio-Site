<script setup>
import { ref } from 'vue';

const activity = ref(false);

const handleChange = () => {
    return (activity.value = !activity.value);
};
</script>

<template>
    <div
        class="card w-full rounded-none border border-white/20 bg-black/10 shadow-sm card-xs"
    >
        <div class="card-body">
            <div class="card-actions justify-end">
                <button
                    @mouseover="handleChange"
                    @mouseout="handleChange"
                    :class="[
                        'btn rounded-none border-2 border-white/20 bg-white/5 btn-xs',
                        activity ? 'bg-white/100 text-black' : '',
                    ]"
                >
                    {{ activity ? 'ACTIVE' : 'STABLE' }}
                </button>
            </div>
            <slot />
        </div>
    </div>
</template>
