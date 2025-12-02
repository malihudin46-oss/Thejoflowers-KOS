<template>
    <div class="flex items-center justify-center" :class="containerClass">
        <div class="relative">
            <!-- Outer ring -->
            <div class="w-12 h-12 border-4 border-sky-blue-light border-t-sky-blue rounded-full animate-spin"></div>

            <!-- Inner ring (if double ring) -->
            <div v-if="doubleRing" class="absolute top-0 left-0 w-12 h-12 border-4 border-transparent border-b-coral-peach rounded-full animate-spin animation-delay-150"></div>

            <!-- Center dot (if with center) -->
            <div v-if="withCenter" class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                <div class="w-2 h-2 bg-soft-brown rounded-full"></div>
            </div>
        </div>

        <!-- Optional text -->
        <p v-if="text" class="ml-3 text-sm text-gray-600">{{ text }}</p>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    size: {
        type: String,
        default: 'medium', // small, medium, large
    },
    text: {
        type: String,
        default: '',
    },
    doubleRing: {
        type: Boolean,
        default: false,
    },
    withCenter: {
        type: Boolean,
        default: false,
    },
    containerClass: {
        type: String,
        default: 'py-8',
    },
});

const sizeClasses = computed(() => {
    switch (props.size) {
        case 'small':
            return 'w-6 h-6';
        case 'large':
            return 'w-16 h-16';
        default:
            return 'w-12 h-12';
    }
});
</script>

<style scoped>
.animation-delay-150 {
    animation-delay: 150ms;
}
</style>