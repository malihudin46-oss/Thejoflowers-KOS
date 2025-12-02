<template>
    <div v-if="show"
         class="fixed top-20 right-4 z-50 max-w-sm w-full"
         x-data="{ show: true }"
         x-init="setTimeout(() => show = false, 5000)">

        <div :class="toastClasses"
             class="rounded-lg shadow-lg p-4 mb-2 transform transition-all duration-300 ease-in-out"
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-x-full"
         x-transition:enter-end="opacity-100 transform translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-x-0"
         x-transition:leave-end="opacity-0 transform translate-x-full">

            <div class="flex items-center">
                <!-- Icon -->
                <div class="flex-shrink-0 mr-3">
                    <!-- Success Icon -->
                    <svg v-if="type === 'success'" class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>

                    <!-- Error Icon -->
                    <svg v-else-if="type === 'error'" class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>

                    <!-- Warning Icon -->
                    <svg v-else-if="type === 'warning'" class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>

                    <!-- Info Icon -->
                    <svg v-else class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>

                <!-- Message -->
                <div class="flex-1">
                    <p class="text-sm font-medium" :class="textClasses">
                        {{ message }}
                    </p>
                    <p v-if="description" class="text-sm mt-1" :class="textClasses">
                        {{ description }}
                    </p>
                </div>

                <!-- Close Button -->
                <button @click="close" class="flex-shrink-0 ml-3">
                    <svg class="w-4 h-4" :class="textClasses" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    message: {
        type: String,
        required: true,
    },
    type: {
        type: String,
        default: 'info', // success, error, warning, info
        validator: (value) => ['success', 'error', 'warning', 'info'].includes(value),
    },
    description: {
        type: String,
        default: '',
    },
    duration: {
        type: Number,
        default: 5000, // Auto-dismiss after 5 seconds
    },
});

const show = ref(true);

const toastClasses = computed(() => {
    const baseClasses = 'rounded-lg shadow-lg p-4 mb-2';

    switch (props.type) {
        case 'success':
            return `${baseClasses} bg-green-50 border border-green-200`;
        case 'error':
            return `${baseClasses} bg-red-50 border border-red-200`;
        case 'warning':
            return `${baseClasses} bg-yellow-50 border border-yellow-200`;
        default:
            return `${baseClasses} bg-blue-50 border border-blue-200`;
    }
});

const textClasses = computed(() => {
    switch (props.type) {
        case 'success':
            return 'text-green-800';
        case 'error':
            return 'text-red-800';
        case 'warning':
            return 'text-yellow-800';
        default:
            return 'text-blue-800';
    }
});

const close = () => {
    show.value = false;
};

// Auto-dismiss
if (props.duration > 0) {
    setTimeout(() => {
        close();
    }, props.duration);
}
</script>